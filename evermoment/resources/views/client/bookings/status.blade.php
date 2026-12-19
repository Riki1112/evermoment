@extends('layouts.client')
@section('title', 'Status Pesanan | EVERMOMENT')
@section('content')
@php($labels = ['pending_payment' => 'Menunggu Pembayaran', 'dp_paid' => 'DP Terbayar', 'confirmed' => 'Terkonfirmasi', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'])
<div class="flex flex-col gap-5 px-5 py-8 pb-10">
    <span class="em-badge">Status Pemesanan</span>
    <h1 class="font-display text-display-lg-mobile">Terima kasih telah memilih Evermoment.</h1>
    <article class="em-card em-card-gold flex flex-col gap-4 p-5">
        <div class="flex items-center justify-between"><span class="text-label-sm uppercase tracking-widest em-muted">Kode Pesanan</span><strong class="font-mono text-mono-md">{{ $booking->booking_code }}</strong></div>
        <div class="border-t border-outline pt-4"><span class="text-label-sm em-muted">Status</span><p class="mt-1 font-headline text-headline-sm">{{ $labels[$booking->status] ?? ucfirst($booking->status) }}</p></div>
        <div class="border-t border-outline pt-4 text-body-sm"><p>{{ $booking->package->name }}</p><p class="mt-1 em-muted">{{ \Illuminate\Support\Carbon::parse($booking->event_date)->translatedFormat('d F Y') }} · {{ $booking->event_location }}</p><p class="mt-2 font-mono">DP: Rp {{ number_format($booking->dp_amount,0,',','.') }}</p></div>
    </article>

    @if ($booking->status === 'pending_payment')
        <p class="text-body-sm em-muted">
            Pembayaran sedang diperiksa oleh sistem Midtrans.
            Jika pembayaran sudah diselesaikan, tekan tombol
            Periksa Status Pembayaran.
        </p>

        <a href="{{ route('bookings.status', $booking->booking_code) }}" class="em-btn">
            Periksa Status Pembayaran
        </a>

        <a href="{{ route('bookings.index') }}" class="em-btn em-btn-secondary">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali ke Beranda
        </a>

    @elseif (in_array($booking->status, ['dp_paid', 'confirmed'], true))

        <div class="rounded border border-green-200 bg-green-50 p-4 text-sm text-green-900">
            DP sudah terkonfirmasi. Tim Evermoment akan menghubungi Anda
            untuk koordinasi selanjutnya.
        </div>

    @else

        <div class="rounded border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            Pemesanan ini tidak lagi menahan slot tanggal.
            Silakan lakukan pemesanan baru.
        </div>

        <a href="{{ route('bookings.create', ['package_id' => $booking->package_id]) }}" class="em-btn">
            Pesan Kembali
        </a>

    @endif

    <!-- BUTTON DOWNLOAD (MUNCUL UNTUK SEMUA STATUS) -->
    <a href="{{ route('invoices.download', $booking->booking_code) }}" class="em-btn">
        <span class="material-symbols-outlined">download</span>
        Download Invoice PDF
    </a>

    <a href="{{ route('home') }}" class="em-btn em-btn-secondary">Kembali ke Beranda</a>
</div>
@endsection