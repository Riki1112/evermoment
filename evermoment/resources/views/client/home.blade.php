@auth
    <!-- NAVBAR untuk User yang Sudah Login - SIMPLIFIED -->
    <nav class="sticky top-0 z-50 border-b border-outline bg-white shadow-sm">
        <div class="flex items-center justify-between px-5 py-3 sm:px-8 lg:px-12">
            <!-- Logo -->
            <a href="/" class="font-display text-lg font-bold sm:text-xl">
                EVERMOMENT
            </a>

            <!-- User Profile Button (kanan) -->
            <button 
                id="user-profile-btn"
                class="flex items-center gap-2 px-4 py-2 rounded-lg border border-outline hover:border-champagne-gold transition"
                aria-label="Lihat profil pengguna"
            >
                <span class="material-symbols-outlined text-lg">account_circle</span>
                <span class="text-xs font-medium hidden sm:inline">{{ Auth::user()->name }}</span>
            </button>
        </div>
    </nav>

    <!-- USER PROFILE MODAL -->
    <div id="user-profile-modal" class="fixed inset-0 z-40 hidden bg-black/40" aria-hidden="true">
        <div class="fixed right-0 top-14 w-72 max-w-[90vw] bg-white rounded-lg shadow-xl border border-outline">
            <!-- Modal Header -->
            <div class="border-b border-outline px-5 py-4">
                <h3 class="font-semibold text-gray-900">Profil Anda</h3>
            </div>

            <!-- Modal Content -->
            <div class="px-5 py-5 flex flex-col gap-4">
                <!-- User Info -->
                <div class="rounded-lg bg-gold-tint p-4 border border-outline-gold">
                    <p class="text-xs text-on-surface-muted font-medium">Nama</p>
                    <p class="text-sm font-semibold text-gray-900 mt-1">{{ Auth::user()->name }}</p>

                    <p class="text-xs text-on-surface-muted font-medium mt-3">Email</p>
                    <p class="text-sm text-gray-700 mt-1 break-all">{{ Auth::user()->email }}</p>

                    <p class="text-xs text-on-surface-muted font-medium mt-3">Status</p>
                    <p class="text-sm text-champagne-gold font-medium mt-1">
                        <span class="inline-flex items-center gap-1">
                            <span class="inline-block w-2 h-2 rounded-full bg-champagne-gold"></span>
                            Logged In
                        </span>
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col gap-2">
                    <a href="{{ route('bookings.index') }}" class="text-sm font-medium text-gray-900 hover:text-champagne-gold transition flex items-center gap-2 px-4 py-2 rounded border border-outline hover:border-champagne-gold">
                        <span class="material-symbols-outlined text-base">calendar_today</span>
                        Lihat Booking
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-sm font-medium text-gray-900 hover:text-red-600 transition flex items-center justify-center gap-2 px-4 py-2 rounded border border-outline hover:border-red-300">
                            <span class="material-symbols-outlined text-base">logout</span>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="border-t border-outline px-5 py-3 text-center">
                <button 
                    id="user-profile-close"
                    class="text-xs text-on-surface-muted hover:text-gray-900 transition"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL TOGGLE SCRIPT -->
    <script>
        (() => {
            const btn = document.getElementById('user-profile-btn');
            const modal = document.getElementById('user-profile-modal');
            const closeBtn = document.getElementById('user-profile-close');

            btn?.addEventListener('click', (e) => {
                e.stopPropagation();
                modal?.classList.toggle('hidden');
            });

            closeBtn?.addEventListener('click', () => {
                modal?.classList.add('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!modal?.contains(e.target) && e.target !== btn) {
                    modal?.classList.add('hidden');
                }
            });
        })();
    </script>
@endauth


@extends('layouts.client')

@section('title', 'EVERMOMENT | Editorial Photography Studio')

@section('content')

<div class="flex flex-col gap-12 pb-12 sm:gap-16 sm:pb-16 lg:gap-24 lg:pb-24">

    {{-- HERO SECTION --}}
    <section class="grid items-center gap-8 px-5 pt-6 sm:gap-12 sm:px-8 sm:pt-10 lg:grid-cols-2 lg:gap-16 lg:px-12 lg:pt-16">

        <div class="flex flex-col items-start gap-4 lg:py-8">

            <span class="em-badge">
                Editorial Photography Studio
            </span>

            <h1 class="font-display text-2xl leading-tight sm:text-3xl lg:text-5xl">
                Abadikan Momen Paling Bermakna.
            </h1>

            <p class="max-w-lg text-sm leading-relaxed text-on-surface-muted sm:text-base lg:text-base">
                Setiap cerita memiliki keindahannya sendiri.
                Kami mengabadikan momen pernikahan, prewedding,
                dan potret personal melalui sentuhan fotografi
                editorial yang elegan dan abadi.
            </p>

            <div class="flex w-full flex-col gap-2 sm:gap-3 sm:flex-row pt-2">

                <a href="{{ route('packages.index') }}"
                   class="em-btn sm:!w-auto text-sm h-11 sm:h-12">
                    Lihat Paket
                    <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>

                <a href="#portofolio"
                   class="em-btn em-btn-secondary sm:!w-auto text-sm h-11 sm:h-12">
                    Jelajahi Portofolio
                </a>

            </div>

            <div class="mt-3 sm:mt-4 border-t border-outline-gold/50 pt-4">
                <p class="font-display text-base sm:text-lg italic">
                    Stories worth remembering.
                </p>
                <p class="mt-1 text-xs uppercase tracking-widest text-on-surface-muted">
                    EVERMOMENT Photography
                </p>
            </div>

        </div>

        {{-- FEATURED IMAGE --}}
        <div class="relative">

            @if ($featuredPortfolio?->cover_url)

                <div class="group relative overflow-hidden rounded-md border border-outline-gold bg-surface-container">

                    <img
                        src="{{ $featuredPortfolio->cover_url }}"
                        alt="{{ $featuredPortfolio->title }}"
                        fetchpriority="high"
                        class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-[1.03] lg:aspect-[5/6]"
                    >

                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent p-4 sm:p-6 pt-12 sm:pt-20 text-white">

                        <span class="text-xs uppercase tracking-[.2em]">
                            Featured Collection
                        </span>

                        <h2 class="mt-2 font-display text-lg sm:text-2xl">
                            {{ $featuredPortfolio->title }}
                        </h2>

                    </div>

                </div>

            @else

                <div class="flex aspect-[4/5] items-end rounded-md border border-outline-gold bg-gradient-to-br from-[#e9e2d5] via-[#c9b99d] to-[#76634c] p-6 sm:p-8 text-white">
                    <div>
                        <span class="text-xs uppercase tracking-[.25em]">
                            Evermoment Studio
                        </span>
                        <p class="mt-2 sm:mt-3 font-display text-2xl sm:text-3xl">
                            Stories in every frame.
                        </p>
                    </div>
                </div>

            @endif

            <div class="absolute -bottom-4 -left-3 -z-10 hidden h-full w-full rounded-md border border-outline-gold lg:block"></div>

        </div>

    </section>


    {{-- PORTFOLIO SECTION --}}
    <section id="portofolio" class="flex flex-col gap-5 sm:gap-6 px-5 sm:px-8 lg:px-12">

        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">

            <div class="flex flex-col gap-2">

                <span class="text-label-sm uppercase tracking-[.2em] text-on-surface-muted">
                    Selected Works
                </span>

                <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl">
                    Portofolio Kami
                </h2>

                <p class="max-w-xl text-xs sm:text-sm text-on-surface-muted">
                    Kumpulan cerita dan momen istimewa yang kami abadikan
                    melalui perspektif fotografi editorial.
                </p>

            </div>

            <span class="text-xs uppercase tracking-widest text-on-surface-muted hidden sm:inline">
                COLLECTION
            </span>

        </div>


        {{-- CATEGORY FILTER --}}
        <nav class="flex flex-wrap gap-2 border-b border-outline pb-4"
             aria-label="Filter kategori portofolio">

            @foreach ([
                'semua' => 'Semua Karya',
                'prewedding' => 'Prewedding',
                'wedding' => 'Wedding',
                'portrait' => 'Portrait'
            ] as $key => $label)

                <a
                    href="{{ route('home', ['kategori' => $key]) }}#portofolio"

                    @if ($category === $key)
                        aria-current="page"
                    @endif

                    class="rounded-full border px-4 py-2 text-xs sm:px-5 sm:py-2.5 text-label-sm transition duration-200
                    {{ $category === $key
                        ? 'border-primary bg-primary text-white'
                        : 'border-outline bg-white text-on-surface hover:border-outline-gold hover:bg-gold-tint'
                    }}"
                >
                    {{ $label }}
                </a>

            @endforeach

        </nav>


        {{-- PORTFOLIO GRID --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3 lg:gap-6">

            @forelse ($portfolios as $portfolio)

                <a
                    href="{{ route('portfolios.show', $portfolio->slug) }}"
                    class="em-card group overflow-hidden transition duration-300 hover:-translate-y-1 hover:border-outline-gold hover:shadow-lg"
                >

                    <div class="relative overflow-hidden bg-surface-container">

                        @if ($portfolio->cover_url)

                            <img
                                src="{{ $portfolio->cover_url }}"
                                alt="{{ $portfolio->title }}"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-105"
                            >

                        @else

                            <div class="flex aspect-[4/3] items-center justify-center bg-surface-container">
                                <span class="material-symbols-outlined text-3xl sm:text-4xl text-on-surface-muted">
                                    photo_camera
                                </span>
                            </div>

                        @endif

                        <span class="absolute left-3 top-3 em-badge text-xs">
                            {{ ucfirst($portfolio->category) }}
                        </span>

                    </div>


                    <div class="flex flex-col gap-2 p-4 sm:gap-3 sm:p-5">

                        <div class="flex items-start justify-between gap-2">

                            <div class="flex flex-col gap-1">

                                <h3 class="font-display text-lg sm:text-xl transition group-hover:text-gold-deep">
                                    {{ $portfolio->title }}
                                </h3>

                                <p class="text-xs text-on-surface-muted">
                                    {{ collect([
                                        $portfolio->location,
                                        $portfolio->client_name
                                    ])->filter()->join(' · ') }}
                                </p>

                            </div>

                            <span class="material-symbols-outlined text-gold-deep text-sm flex-shrink-0">
                                arrow_outward
                            </span>

                        </div>

                        <div class="border-t border-outline pt-2">

                            <span class="text-xs uppercase tracking-widest text-on-surface-muted">
                                View Collection
                            </span>

                        </div>

                    </div>

                </a>

            @empty

                <div class="col-span-full rounded-md border border-outline bg-white p-8 sm:p-10 text-center">

                    <span class="material-symbols-outlined text-3xl sm:text-4xl text-on-surface-muted">
                        photo_library
                    </span>

                    <h3 class="mt-2 sm:mt-3 font-display text-lg sm:text-xl">
                        Belum Ada Portofolio
                    </h3>

                    <p class="mt-1 sm:mt-2 text-xs sm:text-sm text-on-surface-muted">
                        Belum ada karya yang tayang pada kategori ini.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}
        @if ($portfolios->hasPages())

            <div class="pt-3 sm:pt-4">
                {{ $portfolios->links() }}
            </div>

        @endif

    </section>


    {{-- EDITORIAL CTA --}}
    <section class="px-5 sm:px-8 lg:px-12">

        <div class="relative overflow-hidden rounded-md border border-outline-gold bg-[#F0E9DD] px-5 py-10 sm:px-10 sm:py-12 lg:px-16 lg:py-16">

            <div class="relative z-10 flex flex-col gap-4 lg:max-w-2xl">

                <span class="em-badge text-xs">
                    Your Story, Our Perspective
                </span>

                <h2 class="font-display text-xl leading-tight sm:text-2xl lg:text-4xl">
                    Setiap cerita layak untuk dikenang selamanya.
                </h2>

                <p class="max-w-lg text-xs sm:text-sm leading-relaxed text-on-surface-muted">
                    Temukan pengalaman fotografi yang sesuai dengan
                    cerita, kebutuhan, dan momen istimewa Anda.
                    Mari ciptakan kenangan bersama EVERMOMENT.
                </p>

                <a href="{{ route('packages.index') }}"
                   class="em-btn sm:!w-auto text-sm h-11 sm:h-12 w-fit">
                    Temukan Paket Anda
                    <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>

            </div>

            <div class="pointer-events-none absolute -right-12 -top-16 hidden h-80 w-80 rounded-full border border-[#C5A059]/30 lg:block"></div>

            <div class="pointer-events-none absolute -right-4 -top-8 hidden h-64 w-64 rounded-full border border-[#C5A059]/30 lg:block"></div>

        </div>

    </section>

</div>

@endsection