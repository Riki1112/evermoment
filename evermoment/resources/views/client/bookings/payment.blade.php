@extends('layouts.client')
@section('title', 'Pembayaran DP 50% | EVERMOMENT')
@section('content')
@php($statusLabel = ['pending_payment' => 'Menunggu Pembayaran', 'dp_paid' => 'DP Terbayar', 'confirmed' => 'Terkonfirmasi', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'][$booking->status] ?? ucfirst($booking->status))
<div class="flex flex-col gap-6 px-5 py-6 pb-10">
    <header class="flex items-center justify-between gap-3">
        <a href="{{ route('bookings.create', ['package_id' => $booking->package_id]) }}" class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline bg-white" aria-label="Kembali"><span class="material-symbols-outlined">arrow_back</span></a>
        <span class="em-badge">Langkah 2 / 2</span>
    </header>

    <article class="em-card em-card-gold flex flex-col gap-4 bg-surface-container p-5">
        <div class="flex items-start justify-between gap-3">
            <div><div class="font-headline text-headline-sm tracking-widest">EVERMOMENT</div><span class="mt-3 block text-label-sm uppercase tracking-widest em-muted">Kode Pemesanan</span><strong class="font-mono text-mono-md">{{ $booking->booking_code }}</strong></div>
            <span class="em-badge">{{ $statusLabel }}</span>
        </div>
        <div class="border-t border-outline pt-4">
            <div class="flex justify-between gap-3 text-body-sm"><span class="em-muted">{{ $booking->package->name }}</span><strong class="font-mono">Rp {{ number_format($booking->total_price,0,',','.') }}</strong></div>
            <div class="mt-2 flex justify-between gap-3 text-body-sm"><span class="em-muted">Sisa pelunasan</span><strong class="font-mono">Rp {{ number_format($booking->balance_amount,0,',','.') }}</strong></div>
        </div>
        <div class="flex items-center justify-between gap-3 border-t border-outline-gold pt-4"><span class="text-title-md">Nominal DP wajib dibayar (50%)</span><strong class="font-mono text-xl">Rp {{ number_format($booking->dp_amount,0,',','.') }}</strong></div>
    </article>

    @if ($booking->status === 'pending_payment' && $snapToken && $clientKey)
        <section class="flex flex-col gap-3">
            <h2 class="font-headline text-headline-sm">Metode Pembayaran Fleksibel (Midtrans)</h2>
            <div class="em-card flex items-start gap-3 p-4"><span class="inline-flex h-10 w-10 items-center justify-center rounded-sm bg-gold-tint text-on-gold-tint"><span class="material-symbols-outlined">qr_code_2</span></span><div><strong class="text-label-lg">QRIS &amp; E-Wallet</strong><p class="text-body-sm em-muted">QRIS, GoPay, ShopeePay, dan kanal yang tersedia pada akun Midtrans.</p></div></div>
            <div class="em-card flex items-start gap-3 p-4"><span class="inline-flex h-10 w-10 items-center justify-center rounded-sm bg-surface-container"><span class="material-symbols-outlined">account_balance</span></span><div><strong class="text-label-lg">Virtual Account</strong><p class="text-body-sm em-muted">BCA, Mandiri, BNI, BRI, Permata, dan kanal bank yang aktif.</p></div></div>
            <div class="em-card flex items-start gap-3 p-4"><span class="inline-flex h-10 w-10 items-center justify-center rounded-sm bg-surface-container"><span class="material-symbols-outlined">credit_card</span></span><div><strong class="text-label-lg">Kartu</strong><p class="text-body-sm em-muted">Kartu kredit/debit jika tersedia pada konfigurasi merchant.</p></div></div>
        </section>
        <article class="em-card em-card-gold flex items-start gap-3 bg-surface-container p-4"><span class="material-symbols-outlined text-gold-deep">verified_user</span><p class="text-body-sm em-muted">Jadwal ditahan selama 15 menit. Status pembayaran dan penguncian jadwal ditentukan oleh notifikasi server Midtrans, bukan hanya hasil tampilan browser.</p></article>
        @if ($paymentError)<div class="rounded border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $paymentError }}</div>@endif
        <button
    id="pay-button"
    type="button"
    class="em-btn"
    data-snap-token="{{ $snapToken }}"
    data-status-url="{{ route('bookings.status', $booking->booking_code) }}"
>
    Bayar DP Sekarang via Midtrans
    <span class="material-symbols-outlined">lock</span>
</button>
        <p id="payment-message" class="text-center text-xs em-muted" role="status"></p>
    @elseif ($booking->status === 'pending_payment')
        <div class="rounded border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">{{ $paymentError ?: 'Konfigurasi pembayaran belum lengkap atau token pembayaran belum tersedia. Periksa MIDTRANS_CLIENT_KEY dan konfigurasi server, lalu muat ulang halaman.' }}</div>
    @elseif ($booking->status === 'dp_paid' || $booking->status === 'confirmed')
        <div class="rounded border border-green-200 bg-green-50 p-4 text-sm text-green-900">Pembayaran DP telah terkonfirmasi. Studio akan menghubungi Anda untuk konfirmasi jadwal dan konsep.</div>
    @else
        <div class="rounded border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Masa reservasi atau pembayaran sudah berakhir. Silakan buat pemesanan baru untuk memilih tanggal yang masih tersedia.</div>
        <a href="{{ route('bookings.create', ['package_id' => $booking->package_id]) }}" class="em-btn">Buat Pemesanan Baru</a>
    @endif
</div>
@endsection

@if ($snapToken && $clientKey && $booking->status === 'pending_payment')
    @push('scripts')
        <script src="{{ $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ $clientKey }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payButton = document.getElementById('pay-button');

    if (!payButton) return;

    payButton.addEventListener('click', function () {
        const message = document.getElementById('payment-message');

        const snapToken = payButton.dataset.snapToken;
        const statusUrl = payButton.dataset.statusUrl;

        if (!window.snap) {
            message.textContent =
                'Layanan pembayaran belum tersedia. Silakan muat ulang halaman.';
            return;
        }

        if (!snapToken || !statusUrl) {
            message.textContent =
                'Data pembayaran tidak lengkap. Silakan muat ulang halaman.';
            return;
        }

        message.textContent =
            'Menghubungkan ke halaman pembayaran Midtrans...';

        window.snap.pay(snapToken, {
            onSuccess: function () {
                window.location.href = statusUrl;
            },

            onPending: function () {
                window.location.href = statusUrl;
            },

            onError: function () {
                message.textContent =
                    'Pembayaran belum berhasil. Silakan periksa metode pembayaran atau coba kembali.';
            },

            onClose: function () {
                message.textContent =
                    'Halaman pembayaran ditutup. Anda dapat melanjutkan selama masa reservasi masih berlaku.';
            }
        });
    });
});
</script>
    @endpush
@endif
