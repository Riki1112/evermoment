<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use LogicException;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransPaymentService
{
    private function configure(): void
    {
        $serverKey = (string) config('services.midtrans.server_key');

        if ($serverKey === '') {
            throw new LogicException('MIDTRANS_SERVER_KEY belum diatur pada file .env.');
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$overrideNotifUrl = null;    }

    public function createSnapToken(Booking $booking, Payment $payment): string
    {
        $this->configure();

        if ($payment->snap_token) {
            return $payment->snap_token;
        }

        $booking->loadMissing('package');
        $createdAt = $booking->created_at
            ? Carbon::parse($booking->created_at)
            : now();

        $params = [
            'transaction_details' => [
                'order_id' => $payment->order_id,
                'gross_amount' => (int) $payment->amount,
            ],
            'item_details' => [[
                'id' => (string) $booking->booking_code,
                'price' => (int) $payment->amount,
                'quantity' => 1,
                'name' => 'DP 50% - ' . ($booking->package?->name ?? 'Paket Fotografi'),
            ]],
            'customer_details' => [
                'first_name' => $booking->client_name,
                'email' => $booking->email,
                'phone' => $booking->whatsapp,
            ],
            'expiry' => [
                'start_time' => $createdAt->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => 15,
            ],
            'callbacks' => [
                'finish' => route('bookings.status', $booking->booking_code),
                'error' => route('bookings.status', $booking->booking_code),
            ],
        ];

        $token = Snap::getSnapToken($params);

        $payment->forceFill(['snap_token' => $token])->save();

        return $token;
    }

    public function getTransactionStatus(string $orderId): mixed
    {
        $this->configure();

        return Transaction::status($orderId);
    }

    public function cancelTransaction(string $orderId): mixed
    {
        $this->configure();

        return Transaction::cancel($orderId);
    }
    
}
