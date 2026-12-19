@extends('layouts.client')
@section('title', 'Paket & Harga | EVERMOMENT')
@section('content')
<div class="flex flex-col gap-6 px-5 py-7 pb-10">
    <header class="flex flex-col gap-2">
        <span class="em-badge">Investasi Momen</span>
        <h1 class="font-display text-display-lg-mobile">Paket &amp; Harga</h1>
        <p class="text-body-md em-muted">Pilih paket fotografi sesuai kebutuhan sesi Anda dengan rincian fasilitas yang transparan.</p>
    </header>

    <article class="em-card em-card-gold flex items-start gap-3 bg-surface-container p-4">
        <span class="material-symbols-outlined text-gold-deep">info</span>
        <p class="text-body-sm em-muted">Pembayaran uang muka (DP) sebesar 50% dari harga paket dilakukan melalui Midtrans untuk mengunci tanggal acara.</p>
    </article>

    <div class="flex flex-col gap-4">
        @forelse ($packages as $package)
            @php($dp = intdiv((int) $package->total_price, 2))
            <article class="em-card {{ $package->badge ? 'em-card-gold' : '' }} flex flex-col gap-4 p-5">
                <header class="flex flex-col gap-2 border-b border-outline pb-3">
                    @if ($package->badge)<span class="em-badge">{{ $package->badge }}</span>@else<span class="text-label-sm uppercase tracking-widest em-muted">{{ ucfirst($package->category) }}</span>@endif
                    <h2 class="font-headline text-headline-sm">{{ $package->name }}</h2>
                    <div class="flex items-baseline justify-between gap-2"><span class="font-mono text-mono-md">Rp {{ number_format($package->total_price, 0, ',', '.') }}</span><span class="text-body-sm em-muted">DP 50%: Rp {{ number_format($dp, 0, ',', '.') }}</span></div>
                </header>
                <div class="grid grid-cols-3 gap-2 rounded-sm bg-surface-container p-3">
                    <div><span class="block text-label-sm em-muted">Durasi</span><span class="text-body-sm">{{ intdiv((int) $package->duration_minutes, 60) }} jam{{ $package->duration_minutes % 60 ? ' ' . ($package->duration_minutes % 60) . ' mnt' : '' }}</span></div>
                    <div><span class="block text-label-sm em-muted">Tim</span><span class="text-body-sm">{{ $package->crew_count }} kru</span></div>
                    <div><span class="block text-label-sm em-muted">Estimasi</span><span class="text-body-sm">{{ $package->turnaround_days }} hari</span></div>
                </div>
                <ul class="flex flex-col gap-2">
                    @foreach (array_slice($package->inclusions ?? [], 0, 4) as $inclusion)
                        <li class="flex items-start gap-2 text-body-sm em-muted"><span class="material-symbols-outlined text-[17px] text-gold-deep">check</span><span>{{ $inclusion }}</span></li>
                    @endforeach
                </ul>
                <a href="{{ route('packages.show', $package) }}" class="em-btn">Lihat Detail Paket</a>
            </article>
        @empty
            <div class="em-card p-5 text-center text-body-sm em-muted">Belum ada paket yang aktif.</div>
        @endforelse
    </div>
</div>
@endsection
