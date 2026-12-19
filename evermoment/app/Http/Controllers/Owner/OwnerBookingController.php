<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\BookingSlot;
use App\Services\MidtransPaymentService;
use App\Services\BookingReservationService;
use Throwable;

class OwnerBookingController extends Controller
{
    // Menampilkan detail pesanan
    public function show(Booking $booking): View
    {
        $booking->load([
            'package',
            'payments',
            'slot',
        ]);

        $payment = $booking->payments
            ->sortByDesc('created_at')
            ->first();

        return view('owner.bookings.show', compact(
            'booking',
            'payment'
        ));
    }

    // Mengonfirmasi pesanan setelah DP berhasil
    public function confirm(Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking) {

            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status === 'confirmed') {
                throw ValidationException::withMessages([
                    'booking' => 'Pesanan ini sudah dikonfirmasi.',
                ]);
            }

            if ($lockedBooking->status !== 'dp_paid') {
                throw ValidationException::withMessages([
                    'booking' => 'Pesanan belum memenuhi syarat konfirmasi DP.',
                ]);
            }

            if (!$lockedBooking->slot_reserved) {
                throw ValidationException::withMessages([
                    'booking' => 'Slot tanggal acara tidak lagi direservasi.',
                ]);
            }

            $payment = $lockedBooking->payments()
                ->where('payment_type', 'dp_50')
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if (!$payment || !$payment->isSuccessful()) {
                throw ValidationException::withMessages([
                    'booking' => 'Pembayaran DP belum berhasil diverifikasi.',
                ]);
            }

            $lockedBooking->status = 'confirmed';
            $lockedBooking->save();
        });

        return redirect()
            ->route('owner.bookings.show', $booking->id)
            ->with('success', 'Pesanan berhasil dikonfirmasi.');
    }

    // Menghapus pesanan yang belum menyelesaikan pembayaran
    public function destroy(
        Booking $booking,
        MidtransPaymentService $midtrans,
        BookingReservationService $reservations
    ): RedirectResponse {

        if ($booking->status !== 'pending_payment') {
            return back()->with(
                'error',
                'Hanya pesanan yang belum membayar DP yang dapat dihapus.'
            );
        }

        $booking->load('payments');

        $payment = $booking->payments
            ->firstWhere('payment_type', 'dp_50');

        if ($payment && $payment->isSuccessful()) {
            return back()->with(
                'error',
                'Pesanan sudah dibayar dan tidak dapat dihapus.'
            );
        }

        // Periksa dan batalkan transaksi Midtrans jika sudah dibuat.
        if ($payment && $payment->snap_token) {
            try {
                $remote = $midtrans->getTransactionStatus(
                    $payment->order_id
                );

                $payload = json_decode(
                    json_encode($remote),
                    true
                ) ?: [];

                if (
                    (string) ($payload['order_id'] ?? '')
                    !== (string) $payment->order_id
                ) {
                    return back()->with(
                        'error',
                        'Order ID Midtrans tidak cocok. Pesanan tidak dihapus.'
                    );
                }

                $remoteStatus = strtolower(
                    (string) ($payload['transaction_status'] ?? '')
                );

                // Jika ternyata sudah dibayar, jangan hapus.
                if (in_array(
                    $remoteStatus,
                    ['settlement', 'capture'],
                    true
                )) {
                    $reservations->applyMidtransStatus(
                        $payment,
                        $payload
                    );

                    return back()->with(
                        'error',
                        'Pembayaran sudah berhasil. Status pesanan telah diperiksa ulang.'
                    );
                }

                // Batalkan transaksi yang masih menunggu pembayaran.
                if ($remoteStatus === 'pending') {
                $cancelResponse = $midtrans->cancelTransaction(
                    $payment->order_id
                );

                $cancelPayload = json_decode(
                    json_encode($cancelResponse),
                    true
                ) ?: [];

                if (
                    (string) ($cancelPayload['status_code'] ?? '') !== '200'
                ) {
                    return back()->with(
                        'error',
                        'Midtrans belum mengonfirmasi pembatalan transaksi. '
                        . ($cancelPayload['status_message'] ?? 'Pesanan tidak dihapus.')
                    );
                }
                } elseif (!in_array(
                    $remoteStatus,
                    ['cancel', 'expire', 'deny', 'failure'],
                    true
                )) {
                    return back()->with(
                        'error',
                        'Status transaksi belum aman untuk dihapus.'
                    );
                }

            } 
            catch (Throwable $exception) {
            report($exception);

            \Illuminate\Support\Facades\Log::error(
                'Gagal menghapus booking.',
                [
                    'booking_id' => $booking->id,
                    'message' => $exception->getMessage(),
                ]
            );

            return back()->with(
                'error',
                'Verifikasi pembayaran gagal. Periksa laravel.log.'
            );
        }
        }

        $eventDate = $booking->event_date;

        $deleted = DB::transaction(function () use (
            $booking,
            $eventDate
        ) {

            // Kunci slot terlebih dahulu.
            $slot = BookingSlot::query()
                ->where('event_date', $eventDate)
                ->lockForUpdate()
                ->first();

            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->first();

            if (
                !$lockedBooking ||
                !in_array(
                    $lockedBooking->status,
                    ['pending_payment', 'cancelled', 'expired'],
                    true
                )
            ) {
                return false;
            }

            $payments = $lockedBooking->payments()
                ->lockForUpdate()
                ->get();

            // Pengamanan tambahan agar pembayaran sukses tidak terhapus.
            if ($payments->contains(
                fn ($item) => $item->isSuccessful()
            )) {
                return false;
            }

            // Kembalikan slot yang sebelumnya ditahan.
            if ($lockedBooking->slot_reserved) {

                if (!$slot) {
                    return false;
                }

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

            // Hapus pembayaran dahulu karena foreign key restrict.
            $lockedBooking->payments()->delete();

            // Kemudian hapus booking.
            $lockedBooking->delete();

            return true;
        });

        if (!$deleted) {
            return back()->with(
                'error',
                'Pesanan berubah status atau sudah dibayar. Silakan refresh dashboard.'
            );
        }

        return redirect()
            ->route('owner.dashboard')
            ->with('success', 'Pesanan yang belum dibayar berhasil dihapus.');
    }
}
