
@extends('layouts.client')

@section('title', 'Detail Paket | EVERMOMENT')

@section('content')

@php
    $duration = $package->duration_minutes;

    $durationLabel = $duration
        ? ($duration >= 60 && $duration % 60 === 0
            ? intdiv($duration, 60) . ' Jam'
            : $duration . ' Menit')
        : '-';
@endphp

<div class="flex flex-col gap-6 px-5 py-6 pb-10">

    {{-- Header Detail --}}
    <header class="sticky top-14 z-20 -mx-5 px-5 py-2 bg-surface border-b border-outline flex items-center justify-between gap-3">

        <div class="flex items-center gap-2">
            <a href="{{ route('packages.index') }}"
               aria-label="Kembali ke daftar paket"
               class="inline-flex items-center justify-center w-10 h-10 bg-white rounded border border-outline hover:border-outline-gold">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>

            <h1 class="font-headline text-headline-sm">
                Detail Paket
            </h1>
        </div>

        <span class="em-badge">
            {{ ucfirst($package->category) }}
        </span>

    </header>

    {{-- Ringkasan Paket --}}
    <article class="em-card em-card-gold p-5 flex flex-col gap-4">

        <header class="flex flex-col gap-2 pb-4 border-b border-outline">

            @if ($package->badge)
                <span class="em-badge">
                    {{ $package->badge }}
                </span>
            @endif

            <h2 class="font-display text-display-lg-mobile">
                {{ $package->name }}
            </h2>

            <div class="flex flex-wrap items-baseline justify-between gap-2 pt-2">

                <span class="font-mono text-mono-md font-semibold">
                    Rp {{ number_format($package->total_price, 0, ',', '.') }}
                </span>

                <span class="text-body-sm em-muted">
                    DP 50%:
                    Rp {{ number_format($package->dp_amount, 0, ',', '.') }}
                </span>

            </div>
        </header>

        {{-- Informasi Layanan --}}
        <div class="grid grid-cols-3 gap-2 bg-surface-container rounded-sm p-3">

            <div class="flex flex-col gap-1">
                <span class="text-label-sm em-muted">Durasi</span>
                <span class="text-body-sm font-medium">
                    {{ $durationLabel }}
                </span>
            </div>

            <div class="flex flex-col gap-1">
                <span class="text-label-sm em-muted">Tim Kru</span>
                <span class="text-body-sm font-medium">
                    {{ $package->crew_count }} Orang
                </span>
            </div>

            <div class="flex flex-col gap-1">
                <span class="text-label-sm em-muted">Estimasi</span>
                <span class="text-body-sm font-medium">
                    {{ $package->turnaround_days }} Hari
                </span>
            </div>

        </div>

        <p class="text-body-md em-muted">
            Pilihan layanan fotografi {{ strtolower($package->category) }}
            dengan fasilitas dan cakupan layanan yang dirancang
            untuk mengabadikan momen berharga Anda.
        </p>

    </article>

    {{-- Fasilitas dan Cakupan Layanan --}}
    <section class="em-card p-5 flex flex-col gap-4">

        <h3 class="font-headline text-headline-sm">
            Fasilitas & Cakupan Layanan
        </h3>

        <ul class="flex flex-col gap-3">

            @forelse ($package->inclusions ?? [] as $inclusion)

                <li class="flex items-start gap-3">

                    <span class="material-symbols-outlined text-gold-deep text-lg shrink-0">
                        check
                    </span>

                    <span class="text-body-md">
                        {{ $inclusion }}
                    </span>

                </li>

            @empty

                <li class="text-body-sm em-muted">
                    Informasi fasilitas belum tersedia.
                </li>

            @endforelse

        </ul>

    </section>

    {{-- Rincian Pelaksanaan Layanan --}}
    <section class="em-card p-5 flex flex-col gap-4">

        <h3 class="font-headline text-headline-sm">
            Rincian Pelaksanaan Layanan
        </h3>

        <div class="flex flex-col gap-4">

            <div class="flex flex-col gap-2 pb-3 border-b border-outline">

                <span class="text-label-sm uppercase text-gold-deep">
                    1. Persiapan & Penjadwalan
                </span>

                <p class="text-body-sm em-muted">
                    Setelah pemesanan dilakukan, klien dapat berkoordinasi
                    dengan tim EVERMOMENT untuk menentukan jadwal,
                    lokasi, dan kebutuhan konsep fotografi.
                </p>

            </div>

            <div class="flex flex-col gap-2">

                <span class="text-label-sm uppercase text-gold-deep">
                    2. Pengiriman Hasil
                </span>

                <p class="text-body-sm em-muted">
                    Tim studio memproses hasil pemotretan sesuai
                    estimasi pengerjaan paket selama
                    {{ $package->turnaround_days }} hari kerja.
                </p>

            </div>

        </div>

    </section>

    {{-- Ketentuan Pembayaran --}}
    <article class="em-card em-card-gold bg-surface-container p-4 flex flex-col gap-3">

        <div class="flex items-center gap-2">

            <span class="material-symbols-outlined text-gold-deep">
                account_balance
            </span>

            <span class="text-label-sm uppercase">
                Ketentuan Pembayaran DP 50%
            </span>

        </div>

        <p class="text-body-sm">
            Untuk mengunci tanggal acara, klien melakukan pembayaran
            uang muka (DP) sebesar 50% dari total harga paket.
            Sistem menghitung nilai DP dan sisa pembayaran secara otomatis.
        </p>

        <div class="flex justify-between items-center pt-3 border-t border-outline">

            <span class="text-body-sm em-muted">
                Sisa Pembayaran
            </span>

            <span class="font-mono text-mono-md font-semibold">
                Rp {{ number_format($package->remaining_amount, 0, ',', '.') }}
            </span>

        </div>

    </article>

    {{-- Tombol Pemesanan --}}
    <div class="flex flex-col gap-3 pt-2">

        <a href="{{ route('bookings.create', ['package_id' => $package->id]) }}"
           class="em-btn">

            Pesan Paket Ini

            <span class="material-symbols-outlined">
                arrow_forward
            </span>

        </a>

        <a href="{{ route('packages.index') }}"
           class="em-btn em-btn-secondary">

            Lihat Paket Lainnya

        </a>

    </div>

</div>

@endsection
