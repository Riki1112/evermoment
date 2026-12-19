<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Expense;
use App\Models\Payment;
use App\Services\BookingReservationService;
use App\Services\MidtransPaymentService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class OwnerFinanceController extends Controller
{
    public function index(Request $request)
    {
        $monthInput = $request->query('month', now()->format('Y-m'));

        try {
            $start = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        } catch (Throwable) {
            $start = now()->startOfMonth();
            $monthInput = $start->format('Y-m');
        }

        $end = $start->copy()->endOfMonth();

        // Pendapatan masuk dari Midtrans yang sudah terverifikasi
        $totalIncome = (int) Payment::query()
            ->whereIn('transaction_status', ['settlement', 'capture'])
            ->whereBetween('paid_at', [$start, $end])
            ->sum('amount');

        // Pengeluaran operasional pada bulan terpilih
        $totalExpenses = (int) Expense::query()
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->sum('amount');

        // Laba bersih
        $netProfit = $totalIncome - $totalExpenses;

        // Piutang / sisa tagihan dari booking aktif (tidak cancelled / expired)
        $dpPaidBalance = (int) Booking::query()
            ->whereIn('status', ['dp_paid', 'confirmed'])
            ->sum('balance_amount');

        $pendingPaymentTotal = (int) Booking::query()
            ->where('status', 'pending_payment')
            ->sum('total_price');

        $totalReceivables = $dpPaidBalance + $pendingPaymentTotal;

        // Riwayat pembayaran Midtrans pada periode terpilih
        $payments = Payment::query()
            ->with(['booking.package'])
            ->whereBetween('created_at', [$start, $end])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('transaction_status', $request->query('status'));
            })
            ->latest()
            ->paginate(10, ['*'], 'payments_page')
            ->withQueryString();

        // Daftar pengeluaran pada periode terpilih
        $expenses = Expense::query()
            ->with('booking')
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->latest('expense_date')
            ->latest('id')
            ->paginate(10, ['*'], 'expenses_page')
            ->withQueryString();

        // Opsi booking untuk dikaitkan dengan pengeluaran
        $activeBookings = Booking::query()
            ->select('id', 'booking_code', 'client_name', 'event_date')
            ->whereNotIn('status', ['cancelled', 'expired'])
            ->latest('event_date')
            ->limit(50)
            ->get();

        return view('owner.finance.index', compact(
            'monthInput',
            'totalIncome',
            'totalExpenses',
            'netProfit',
            'totalReceivables',
            'payments',
            'expenses',
            'activeBookings'
        ));
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:crew,transport,printing,gear,other'],
            'amount' => ['required', 'integer', 'min:1'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Expense::create($validated);

        return back()->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function destroyExpense(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return back()->with('success', 'Pengeluaran berhasil dihapus.');
    }

    public function syncMidtrans(
        Booking $booking,
        MidtransPaymentService $midtrans,
        BookingReservationService $reservations
    ): RedirectResponse {
        $booking->load('payments');
        $payment = $booking->payments->firstWhere('payment_type', 'dp_50');

        if (! $payment || ! $payment->order_id) {
            return back()->with('error', 'Data pembayaran DP Midtrans tidak ditemukan untuk booking ini.');
        }

        try {
            $remote = $midtrans->getTransactionStatus($payment->order_id);
            $payload = json_decode(json_encode($remote), true) ?: [];

            if ((string) ($payload['order_id'] ?? '') !== $payment->order_id) {
                return back()->with('error', 'Order ID Midtrans tidak cocok.');
            }

            $grossAmount = (string) ($payload['gross_amount'] ?? '');

            if (
                ! preg_match('/^\d+(?:\.\d{1,2})?$/D', $grossAmount)
                || ! isset($payload['transaction_status'], $payload['status_code'])
            ) {
                return back()->with('error', 'Format respons status dari Midtrans tidak valid.');
            }

            $parts = explode('.', $grossAmount, 2);
            $whole = ltrim($parts[0], '0');
            $whole = $whole === '' ? '0' : $whole;
            $decimal = str_pad($parts[1] ?? '', 2, '0');
            $receivedAmount = $whole . '.' . $decimal;
            $expectedAmount = (string) $payment->amount . '.00';

            if (! hash_equals($expectedAmount, $receivedAmount)) {
                Log::warning('Nominal sync Midtrans owner tidak cocok.', [
                    'booking_code' => $booking->booking_code,
                    'expected' => $expectedAmount,
                    'received' => $receivedAmount,
                ]);
                return back()->with('error', 'Nominal dari Midtrans tidak sesuai dengan data tagihan.');
            }

            $reservations->applyMidtransStatus($payment, $payload);

            return back()->with('success', 'Status pembayaran Midtrans untuk ' . $booking->booking_code . ' berhasil disinkronkan.');
        } catch (Throwable $exception) {
            Log::warning('Owner gagal sinkronisasi Midtrans.', [
                'booking_code' => $booking->booking_code,
                'message' => $exception->getMessage(),
            ]);

            return back()->with('error', 'Gagal terhubung ke Midtrans: ' . $exception->getMessage());
        }
    }

    public function export(Request $request): StreamedResponse
    {
        $monthInput = $request->query('month', now()->format('Y-m'));

        try {
            $start = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        } catch (Throwable) {
            $start = now()->startOfMonth();
            $monthInput = $start->format('Y-m');
        }

        $end = $start->copy()->endOfMonth();

        $payments = Payment::query()
            ->with('booking')
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $expenses = Expense::query()
            ->with('booking')
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $filename = "keuangan-evermoment-{$monthInput}.csv";

        return response()->streamDownload(function () use ($payments, $expenses) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Tipe', 'Tanggal', 'Kode Booking / Order ID', 'Keterangan / Metode', 'Status', 'Nominal (Rp)']);

            foreach ($payments as $p) {
                fputcsv($handle, [
                    'PEMASUKAN',
                    optional($p->paid_at ?? $p->created_at)->format('Y-m-d H:i'),
                    ($p->booking->booking_code ?? '-') . ' / ' . $p->order_id,
                    $p->payment_method ?? $p->payment_type,
                    $p->transaction_status,
                    $p->amount,
                ]);
            }

            foreach ($expenses as $e) {
                fputcsv($handle, [
                    'PENGELUARAN',
                    optional($e->expense_date)->format('Y-m-d'),
                    $e->booking->booking_code ?? '-',
                    $e->title . ' (' . $e->category . ')',
                    'paid',
                    '-' . $e->amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
