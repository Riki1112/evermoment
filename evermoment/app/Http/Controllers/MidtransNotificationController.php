<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\BookingReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransNotificationController extends Controller
{
    public function __invoke(
        Request $request,
        BookingReservationService $reservations
    ): JsonResponse {

        $payload = $request->all();

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature = (string) ($payload['signature_key'] ?? '');

        $signatureSecret = (string) config(
            'services.midtrans.signature_secret_key'
        );

        // 1. Validasi kelengkapan notifikasi.
        if (
            $signatureSecret === ''
            || $orderId === ''
            || $statusCode === ''
            || $grossAmount === ''
            || $signature === ''
        ) {
            return response()->json([
                'message' => 'Payload notifikasi tidak lengkap.'
            ], 422);
        }

        // 2. Validasi format nominal.
        if (! preg_match('/^\d+(?:\.\d{1,2})?$/D', $grossAmount)) {
            return response()->json([
                'message' => 'Format nominal pembayaran tidak valid.'
            ], 422);
        }

        // 3. Verifikasi signature Midtrans.
        $expectedSignature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . $signatureSecret
        );

        if (! hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'message' => 'Signature notifikasi tidak valid.'
            ], 403);
        }

        // 4. Cari pembayaran berdasarkan order ID.
        $payment = Payment::query()
            ->where('order_id', $orderId)
            ->first();

        if (! $payment) {
            return response()->json([
                'message' => 'Order pembayaran tidak ditemukan.'
            ], 404);
        }

        // 5. Normalisasi nominal notifikasi.
        $parts = explode('.', $grossAmount, 2);

        $receivedWhole = ltrim($parts[0], '0');
        $receivedWhole = $receivedWhole === '' ? '0' : $receivedWhole;

        $receivedDecimal = str_pad(
            $parts[1] ?? '',
            2,
            '0'
        );

        $receivedAmount = $receivedWhole . '.' . $receivedDecimal;

        // 6. Bandingkan dengan nominal database.
        $expectedWhole = ltrim((string) $payment->amount, '0');
        $expectedWhole = $expectedWhole === '' ? '0' : $expectedWhole;

        $expectedAmount = $expectedWhole . '.00';

        if (! hash_equals($expectedAmount, $receivedAmount)) {
            return response()->json([
                'message' => 'Nominal pembayaran tidak sesuai.'
            ], 422);
        }

        // 7. Proses status pembayaran dan booking.
        $reservations->applyMidtransStatus(
            $payment,
            $payload
        );

        return response()->json([
            'message' => 'Notifikasi pembayaran berhasil diproses.'
        ]);
    }
}
