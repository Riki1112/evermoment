<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\MidtransPaymentService;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Services\BookingReservationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;


class PaymentController extends Controller
{

    public function downloadInvoice($bookingCode)
    {
        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        
        $currentUserEmail = request()->user()->email;
        if ($booking->email !== $currentUserEmail) {
            abort(403, 'Unauthorized');
        }
        
        $pdf = Pdf::loadView('invoices.booking', compact('booking'))
                ->setPaper('a4')
                ->setOption('margin-top', 10)
                ->setOption('margin-right', 10)
                ->setOption('margin-bottom', 10)
                ->setOption('margin-left', 10);
        
        return $pdf->download('Invoice-' . $booking->booking_code . '.pdf');  // ← DOWNLOAD LANGSUNG
    }

    public function show(Booking $booking, MidtransPaymentService $midtrans)
    {
        $booking->load(['package', 'payments']);
        $payment = $booking->payments->firstWhere('payment_type', 'dp_50');
        abort_unless($payment, 404);

        $snapToken = null;
        $paymentError = null;

        if ($booking->status === 'pending_payment'
            && $booking->slot_reserved
            && $booking->reservation_expires_at
            && $booking->reservation_expires_at->isFuture()) {
            try {
                $snapToken = $midtrans->createSnapToken($booking, $payment);
            } catch (Throwable $exception) {
                report($exception);
                Log::error('Midtrans Snap token gagal dibuat.', [
                    'booking_code' => $booking->booking_code,
                    'message' => $exception->getMessage(),
                ]);
                $paymentError = 'Layanan pembayaran belum dapat dihubungi. Periksa konfigurasi Midtrans, lalu muat ulang halaman ini.';
            }
        }

        $clientKey = config('services.midtrans.client_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);

        return view('client.bookings.payment', compact(
            'booking',
            'payment',
            'snapToken',
            'clientKey',
            'isProduction',
            'paymentError'
        ));
    }


public function status(
    Booking $booking,
    MidtransPaymentService $midtrans,
    BookingReservationService $reservations
) {
    $booking->load(['package', 'payments']);

    $payment = $booking->payments
        ->firstWhere('payment_type', 'dp_50');

    if (
        $payment
        && $payment->snap_token
        && $booking->status === 'pending_payment'
    ) {
        try {
            // Ambil status transaksi langsung dari Midtrans.
            $remote = $midtrans->getTransactionStatus(
                $payment->order_id
            );

            $payload = json_decode(
                json_encode($remote),
                true
            ) ?: [];

            // Pastikan order ID sesuai.
            if (
                (string) ($payload['order_id'] ?? '')
                !== $payment->order_id
            ) {
                Log::warning('Order ID Midtrans tidak cocok.', [
                    'booking_code' => $booking->booking_code,
                ]);
            } else {
                $grossAmount = (string) (
                    $payload['gross_amount'] ?? ''
                );

                if (
                    preg_match(
                        '/^\d+(?:\.\d{1,2})?$/D',
                        $grossAmount
                    )
                    && isset(
                        $payload['transaction_status'],
                        $payload['status_code']
                    )
                ) {
                    $parts = explode('.', $grossAmount, 2);

                    $whole = ltrim($parts[0], '0');
                    $whole = $whole === '' ? '0' : $whole;

                    $decimal = str_pad(
                        $parts[1] ?? '',
                        2,
                        '0'
                    );

                    $receivedAmount = $whole . '.' . $decimal;

                    $expectedAmount =
                        (string) $payment->amount . '.00';

                    // Pastikan nominal sesuai database.
                    if (hash_equals(
                        $expectedAmount,
                        $receivedAmount
                    )) {
                        $reservations->applyMidtransStatus(
                            $payment,
                            $payload
                        );
                    } else {
                        Log::warning(
                            'Nominal Get Status Midtrans tidak cocok.',
                            [
                                'booking_code' => $booking->booking_code,
                            ]
                        );
                    }
                }
            }

        } catch (Throwable $exception) {
            Log::warning(
                'Gagal mengambil status transaksi Midtrans.',
                [
                    'booking_code' => $booking->booking_code,
                    'message' => $exception->getMessage(),
                ]
            );
        }
    }

    // Ambil ulang data terbaru dari database.
    $booking->refresh()->load(['package', 'payments']);

    return view('client.bookings.status', compact('booking'));
}

}