<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class BookingReservationService
{
    public function __construct(private readonly MidtransPaymentService $midtrans)
    {
    }

    public function create(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $package = Package::query()
                ->whereKey($data['package_id'])
                ->where('status', 'active')
                ->first();

            if (! $package) {
                throw ValidationException::withMessages([
                    'package_id' => 'Paket sudah tidak tersedia. Silakan pilih paket lain.',
                ]);
            }

            // Baris slot harus disiapkan studio terlebih dahulu. Baris yang tidak ada dianggap ditutup.
            $slot = BookingSlot::query()
                ->where('event_date', $data['event_date'])
                ->lockForUpdate()
                ->first();

            if (! $slot || $slot->status === 'closed') {
                throw ValidationException::withMessages([
                    'event_date' => 'Tanggal tersebut belum dibuka untuk pemesanan.',
                ]);
            }

            $capacity = (int) $slot->total_slots;
            $booked = (int) $slot->booked_slots;

            if ($slot->status === 'full' || $capacity < 1 || $booked >= $capacity) {
                throw ValidationException::withMessages([
                    'event_date' => 'Maaf, seluruh slot pada tanggal tersebut sudah penuh. Silakan pilih tanggal lain.',
                ]);
            }

            $totalPrice = (int) $package->total_price;
            $dpAmount = intdiv($totalPrice, 2);
            $balanceAmount = $totalPrice - $dpAmount;

            $booking = Booking::create([
                'booking_code' => $this->generateBookingCode(),
                'package_id' => $package->id,
                'client_name' => $data['client_name'],
                'whatsapp' => $data['whatsapp'],
                'email' => $data['email'],
                'event_date' => $data['event_date'],
                'event_location' => $data['event_location'],
                'concept_notes' => $data['concept_notes'] ?? null,
                'total_price' => $totalPrice,
                'dp_amount' => $dpAmount,
                'balance_amount' => $balanceAmount,
                'status' => 'pending_payment',
                'slot_reserved' => true,
                'reservation_expires_at' => now()->addMinutes(15),
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'order_id' => $booking->booking_code . '-DP50',
                'snap_token' => null,
                'payment_method' => null,
                'payment_type' => 'dp_50',
                'amount' => $dpAmount,
                'transaction_status' => 'pending',
                'paid_at' => null,
                'midtrans_response' => null,
            ]);

            $slot->booked_slots = $booked + 1;
            $slot->status = ($slot->booked_slots >= $capacity) ? 'full' : 'available';
            $slot->save();

            return $booking->load(['package', 'payments']);
        }, attempts: 3);
    }

    
public function applyMidtransStatus(Payment $payment, array $payload): void
{
    $eventDate = Booking::query()
        ->whereKey($payment->booking_id)
        ->value('event_date');

    DB::transaction(function () use ($payment, $payload, $eventDate) {

        // Urutan penguncian: slot, booking, payment.
        $slot = $eventDate
            ? BookingSlot::query()
                ->where('event_date', $eventDate)
                ->lockForUpdate()
                ->first()
            : null;

        $booking = Booking::query()
            ->whereKey($payment->booking_id)
            ->lockForUpdate()
            ->first();

        $lockedPayment = Payment::query()
            ->whereKey($payment->id)
            ->lockForUpdate()
            ->first();

        if (! $booking || ! $lockedPayment) {
            return;
        }

        $remoteStatus = strtolower(
            (string) ($payload['transaction_status'] ?? 'pending')
        );

        $fraudStatus = strtolower(
            (string) ($payload['fraud_status'] ?? '')
        );

        $statusCode = (string) ($payload['status_code'] ?? '');

        $allowedPaymentStatuses = [
            'pending',
            'settlement',
            'capture',
            'expire',
            'cancel',
            'deny',
            'failure',
        ];

        if (! in_array($remoteStatus, $allowedPaymentStatuses, true)) {
            $remoteStatus = 'pending';
        }

        $effectiveStatus = $remoteStatus;

        // Settlement atau capture hanya berhasil
        // jika status code Midtrans adalah 200.
        if (
            $statusCode !== '200'
            && in_array($remoteStatus, ['settlement', 'capture'], true)
        ) {
            $effectiveStatus = 'pending';
        }

        // Capture hanya berhasil jika fraud_status = accept.
        if (
            $remoteStatus === 'capture'
            && $fraudStatus !== 'accept'
        ) {
            $effectiveStatus = 'pending';
        }

        // Pembayaran sukses tidak boleh turun kembali
        // menjadi pending atau gagal akibat notifikasi lama.
        $alreadySuccessful = in_array(
            $lockedPayment->transaction_status,
            ['settlement', 'capture'],
            true
        );

        if (
            $alreadySuccessful
            && ! in_array(
                $effectiveStatus,
                ['settlement', 'capture'],
                true
            )
        ) {
            $lockedPayment->midtrans_response = $payload;
            $lockedPayment->save();

            return;
        }

        $lockedPayment->transaction_status = $effectiveStatus;

        $lockedPayment->payment_method =
            $payload['payment_type']
            ?? $lockedPayment->payment_method;

        $lockedPayment->midtrans_response = $payload;

        $isSuccessful = $statusCode === '200'
            && in_array(
                $effectiveStatus,
                ['settlement', 'capture'],
                true
            );

        if ($isSuccessful) {

            $lockedPayment->paid_at =
                $lockedPayment->paid_at ?: now();

            // Jangan menurunkan status booking confirmed.
            // Booking cancelled atau expired juga tidak
            // otomatis diaktifkan kembali.
            if (! in_array(
                $booking->status,
                ['cancelled', 'expired', 'confirmed'],
                true
            )) {
                $booking->status = 'dp_paid';

                $booking->reservation_expires_at = null;

                $booking->slot_reserved = true;
            }

        } elseif (
            in_array(
                $effectiveStatus,
                ['expire', 'cancel', 'deny', 'failure'],
                true
            )
            && $booking->status === 'pending_payment'
            && $booking->slot_reserved
        ) {

            if ($slot) {

                $slot->booked_slots = max(
                    0,
                    (int) $slot->booked_slots - 1
                );

                if ($slot->status !== 'closed') {

                    $slot->status =
                        $slot->booked_slots >= (int) $slot->total_slots
                            ? 'full'
                            : 'available';
                }

                $slot->save();
            }

            $booking->status = $effectiveStatus === 'expire'
                ? 'expired'
                : 'cancelled';

            $booking->slot_reserved = false;

            $booking->reservation_expires_at = null;
        }

        $lockedPayment->save();

        $booking->save();

    }, attempts: 3);
}


    public function releaseExpiredWithoutSnapToken(int $bookingId): void
    {
        $eventDate = Booking::query()->whereKey($bookingId)->value('event_date');

        DB::transaction(function () use ($bookingId, $eventDate) {
            $slot = $eventDate
                ? BookingSlot::query()->where('event_date', $eventDate)->lockForUpdate()->first()
                : null;

            $booking = Booking::query()->whereKey($bookingId)->lockForUpdate()->first();

            if (! $booking
                || $booking->status !== 'pending_payment'
                || ! $booking->slot_reserved
                || ! $booking->reservation_expires_at
                || $booking->reservation_expires_at->isFuture()) {
                return;
            }

            if ($slot) {
                $slot->booked_slots = max(0, (int) $slot->booked_slots - 1);
                if ($slot->status !== 'closed') {
                    $slot->status = $slot->booked_slots >= (int) $slot->total_slots
                        ? 'full'
                        : 'available';
                }
                $slot->save();
            }

            $booking->status = 'expired';
            $booking->slot_reserved = false;
            $booking->reservation_expires_at = null;
            $booking->save();
        }, attempts: 3);
    }

    public function reconcileExpiredReservations(): int
    {
        $ids = Booking::query()
            ->where('status', 'pending_payment')
            ->where('slot_reserved', true)
            ->whereNotNull('reservation_expires_at')
            ->where('reservation_expires_at', '<=', now())
            ->pluck('id');

        $processed = 0;

        foreach ($ids as $id) {
            $booking = Booking::with('payments')->find($id);
            if (! $booking) {
                continue;
            }

            $payment = $booking->payments->firstWhere('payment_type', 'dp_50');

            if (! $payment || ! $payment->snap_token) {
                $this->releaseExpiredWithoutSnapToken((int) $id);
                $processed++;
                continue;
            }

            try {
                $remote = $this->midtrans->getTransactionStatus($payment->order_id);
                $payload = json_decode(json_encode($remote), true) ?: [];
                $remoteStatus = $payload['transaction_status'] ?? null;

                if (in_array($remoteStatus, ['settlement', 'capture', 'expire', 'cancel', 'deny', 'failure'], true)) {
                    $this->applyMidtransStatus($payment, $payload);
                    $processed++;
                }
                // Status pending atau kegagalan API tidak melepas slot. Ini mencegah double booking.
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return $processed;
    }

    private function generateBookingCode(): string
    {
        return 'EVR-' . now()->format('ymd') . '-' . Str::upper(Str::random(7));
    }
}
