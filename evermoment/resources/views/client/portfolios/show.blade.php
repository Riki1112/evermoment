
@extends('layouts.client')

@section('title', $portfolio->title . ' | EVERMOMENT')

@section('content')
@php
    $heroImage = $portfolio->cover_url
        ?: $portfolio->images->first()?->image_url;

    $recommendedPackage = $relatedPackages->first();
@endphp

<div class="flex flex-col gap-6 pb-10">

    {{-- Header Detail Portofolio --}}
    <header class="flex items-center justify-between gap-3 px-5 pt-5">
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}#portofolio"
               aria-label="Kembali ke portofolio"
               class="inline-flex items-center justify-center w-10 h-10 bg-white rounded border border-outline hover:border-outline-gold">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>

            <h1 class="font-headline text-headline-sm">
                Detail Portofolio
            </h1>
        </div>

        <span class="em-badge">
            {{ ucfirst($portfolio->category) }}
        </span>
    </header>

    {{-- Foto Utama --}}
    <section class="flex flex-col gap-3">

        @if ($heroImage)
            <div class="w-full overflow-hidden bg-surface-container border-y border-outline-gold">
                <img
                    src="{{ $heroImage }}"
                    alt="{{ $portfolio->title }}"
                    class="w-full aspect-[4/3] object-cover"
                >
            </div>
        @else
            <div class="flex aspect-[4/3] items-center justify-center bg-surface-container text-sm em-muted">
                Foto belum tersedia.
            </div>
        @endif

        {{-- Informasi Portofolio --}}
        <div class="px-5 pt-2 flex flex-col gap-3">

            <h2 class="font-display text-display-lg-mobile">
                {{ $portfolio->title }}
            </h2>

            <div class="flex flex-col gap-2 bg-white rounded-md border border-outline p-4">

                @if ($portfolio->location)
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg text-gold-deep">
                            location_on
                        </span>
                        <span class="text-body-sm">
                            {{ $portfolio->location }}
                        </span>
                    </div>
                @endif

                @if ($portfolio->client_name)
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg text-gold-deep">
                            person
                        </span>
                        <span class="text-body-sm">
                            {{ $portfolio->client_name }}
                        </span>
                    </div>
                @endif

                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg text-gold-deep">
                        photo_camera
                    </span>
                    <span class="text-body-sm em-muted">
                        {{ ucfirst($portfolio->category) }}
                    </span>
                </div>

            </div>
        </div>
    </section>

    {{-- Catatan Konsep --}}
    @if ($portfolio->concept)
        <section class="px-5 flex flex-col gap-2">
            <span class="text-label-sm uppercase em-muted">
                Catatan Konsep
            </span>

            <p class="text-body-md">
                {{ $portfolio->concept }}
            </p>
        </section>
    @endif

    {{-- Galeri Foto --}}
    <section class="px-5 flex flex-col gap-4">

        <div class="flex items-center justify-between">
            <h3 class="font-headline text-headline-sm">
                Galeri Pilihan Sesi
            </h3>

            <span class="text-body-sm em-muted">
                {{ $portfolio->images->count() }} Foto
            </span>
        </div>

        @forelse ($portfolio->images as $image)
            <figure class="rounded-md overflow-hidden border border-outline bg-white">

                <img
                    src="{{ $image->image_url }}"
                    alt="{{ $image->alt_text ?: $portfolio->title . ' | Foto ' . $loop->iteration }}"
                    loading="lazy"
                    class="w-full {{ $loop->first ? 'aspect-[3/4]' : 'aspect-[4/3]' }} object-cover"
                >

                @if ($image->alt_text)
                    <figcaption class="px-4 py-2 text-body-sm em-muted">
                        {{ $image->alt_text }}
                    </figcaption>
                @endif

            </figure>
        @empty
            <div class="em-card p-5 text-center text-sm em-muted">
                Belum ada foto tambahan untuk galeri ini.
            </div>
        @endforelse

    </section>

    {{-- Divider Emas --}}
    <div class="px-5">
        <div class="border-t border-outline-gold opacity-40"></div>
    </div>

    {{-- Paket Terkait --}}
    <section class="px-5 flex flex-col gap-4">

        @if ($recommendedPackage)

            <article class="em-card em-card-gold bg-surface-container p-5 flex flex-col gap-3">

                <div class="flex items-center justify-between gap-2">
                    <span class="em-badge">
                        {{ $recommendedPackage->badge ?: 'Paket Terkait' }}
                    </span>

                    <span class="font-mono text-mono-md">
                        Rp {{ number_format($recommendedPackage->total_price, 0, ',', '.') }}
                    </span>
                </div>

                <h3 class="font-headline text-headline-sm">
                    {{ $recommendedPackage->name }}
                </h3>

                <div class="flex flex-wrap gap-3 text-body-sm em-muted">

                    @if ($recommendedPackage->duration_minutes)
                        <span>
                            {{ $recommendedPackage->duration_minutes }} Menit
                        </span>
                    @endif

                    @if ($recommendedPackage->crew_count)
                        <span>
                            {{ $recommendedPackage->crew_count }} Kru
                        </span>
                    @endif

                    @if ($recommendedPackage->turnaround_days)
                        <span>
                            {{ $recommendedPackage->turnaround_days }} Hari Pengerjaan
                        </span>
                    @endif

                </div>

                @if ($recommendedPackage->inclusions)
                    <ul class="flex flex-col gap-2 text-body-sm">
                        @foreach ($recommendedPackage->inclusions as $inclusion)
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-gold-deep text-base">
                                    check_circle
                                </span>
                                <span>{{ $inclusion }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

            </article>

            <a href="{{ route('packages.show', $recommendedPackage) }}"
               class="em-btn">
                Pilih Paket / Pesan Sekarang
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>

        @else

            <div class="em-card p-4 text-center text-sm em-muted">
                Belum ada paket yang tersedia untuk kategori ini.
            </div>

            <a href="{{ route('packages.index') }}" class="em-btn">
                Lihat Semua Paket Fotografi
            </a>

        @endif

        <a href="{{ route('bookings.create') }}"
           class="em-btn em-btn-secondary">
            Langsung ke Form Pemesanan
        </a>

    </section>

</div>
@endsection
