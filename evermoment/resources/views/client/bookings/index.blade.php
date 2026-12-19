@extends('layouts.client')

@section('title', 'Booking Saya | EVERMOMENT')

@section('content')

<div class="flex flex-col gap-6 px-5 py-6 pb-10">

    {{-- Header --}}
    <header class="sticky top-14 z-20 -mx-5 px-5 py-2 bg-surface border-b border-outline flex items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" aria-label="Kembali ke beranda"
               class="inline-flex items-center justify-center w-10 h-10 bg-white rounded border border-outline hover:border-outline-gold">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h1 class="font-headline text-headline-sm">Booking Saya</h1>
        </div>
        <span class="em-badge">{{ $bookings->count() }} Pesanan</span>
    </header>

    {{-- Info Box --}}
    <article class="em-card em-card-gold flex items-start gap-3 bg-surface-container p-4">
        <span class="material-symbols-outlined text-gold-deep">info</span>
        <div class="flex flex-col gap-1">
            <p class="text-body-sm font-semibold">Kelola semua pesanan Anda</p>
            <p class="text-body-sm em-muted">Lihat status pembayaran, detail acara, dan invoice</p>
        </div>
    </article>

    {{-- Bookings List --}}
    <div class="flex flex-col gap-4">

        @forelse ($bookings as $booking)
            @php
                $statusConfig = [
                    'pending_payment' => ['bg' => 'bg-status-pending-bg', 'text' => 'text-status-pending-text', 'label' => 'Menunggu Pembayaran'],
                    'dp_paid' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'label' => 'DP Dibayar'],
                    'confirmed' => ['bg' => 'bg-status-confirmed-bg', 'text' => 'text-status-confirmed-text', 'label' => 'Dikonfirmasi'],
                    'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'label' => 'Dibatalkan'],
                    'expired' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'label' => 'Kadaluarsa'],
                ];
                $config = $statusConfig[$booking->status] ?? $statusConfig['pending_payment'];
            @endphp

            <article class="em-card p-5 flex flex-col gap-4 hover:shadow-md transition-shadow">

                {{-- Header: Booking Code + Status --}}
                <header class="flex items-start justify-between gap-3 pb-4 border-b border-outline">
                    <div class="flex flex-col gap-2">
                        <h3 class="font-headline text-headline-sm">{{ $booking->package->name }}</h3>
                        <p class="text-body-sm em-muted">
                            Kode Booking: <span class="font-mono font-semibold text-on-surface">{{ $booking->booking_code }}</span>
                        </p>
                    </div>
                    <span class="em-badge {{ $config['bg'] }} {{ $config['text'] }}">{{ $config['label'] }}</span>
                </header>

                {{-- Event Details --}}
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    <div class="flex flex-col gap-1">
                        <span class="text-label-sm em-muted">Tanggal Acara</span>
                        <span class="text-body-sm font-medium">{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-label-sm em-muted">Lokasi</span>
                        <span class="text-body-sm font-medium truncate" title="{{ $booking->event_location }}">{{ $booking->event_location }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-label-sm em-muted">DP Dibayar</span>
                        <span class="text-body-sm font-mono font-semibold text-gold-deep">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-label-sm em-muted">Sisa Pembayaran</span>
                        <span class="text-body-sm font-mono font-semibold">Rp {{ number_format($booking->balance_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Package Info --}}
                <div class="bg-surface-container rounded-sm p-3 flex flex-col gap-2">
                    <p class="text-label-sm uppercase em-muted">Detail Paket</p>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-gold-deep text-base">schedule</span>
                            <div class="flex flex-col">
                                <span class="text-label-sm em-muted">Durasi</span>
                                <span class="text-body-sm">{{ intdiv($booking->package->duration_minutes, 60) }}j{{ $booking->package->duration_minutes % 60 ? ' ' . ($booking->package->duration_minutes % 60) . 'm' : '' }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-gold-deep text-base">groups</span>
                            <div class="flex flex-col">
                                <span class="text-label-sm em-muted">Tim</span>
                                <span class="text-body-sm">{{ $booking->package->crew_count }} kru</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-gold-deep text-base">calendar_month</span>
                            <div class="flex flex-col">
                                <span class="text-label-sm em-muted">Estimasi</span>
                                <span class="text-body-sm">{{ $booking->package->turnaround_days }} hari</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Concept Notes --}}
                @if ($booking->concept_notes)
                    <div class="bg-gold-tint rounded-sm p-3">
                        <p class="text-label-sm uppercase text-on-gold-tint mb-1">Catatan Konsep</p>
                        <p class="text-body-sm text-on-surface">{{ $booking->concept_notes }}</p>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="flex flex-col gap-2 pt-2 border-t border-outline">
                    @if ($booking->status === 'pending_payment')
                        <a href="{{ route('payments.show', $booking->booking_code) }}" class="em-btn">
                            <span class="material-symbols-outlined">payment</span>
                            Lanjutkan Pembayaran
                        </a>
                    @endif
                    
                    <a href="{{ route('bookings.status', $booking->booking_code) }}" class="em-btn em-btn-secondary">
                        <span class="material-symbols-outlined">visibility</span>
                        Lihat Detail & Invoice
                    </a>
                </div>

            </article>

        @empty

            <div class="em-card p-8 text-center flex flex-col gap-3">
                <div class="flex justify-center">
                    <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-surface-container">
                        <span class="material-symbols-outlined text-3xl em-muted">bookmark</span>
                    </span>
                </div>
                <h3 class="font-headline text-headline-sm">Belum Ada Pesanan</h3>
                <p class="text-body-md em-muted">Anda belum memiliki pesanan fotografi. Mulai dengan memilih paket kami sekarang!</p>
                <a href="{{ route('packages.index') }}" class="em-btn mt-3">
                    <span class="material-symbols-outlined">arrow_forward</span>
                    Lihat Paket
                </a>
            </div>

        @endforelse

    </div>

</div>

@endsection