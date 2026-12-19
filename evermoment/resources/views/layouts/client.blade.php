<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EVERMOMENT | Photography Studio')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    primary: '#111111', 'on-primary': '#FFFFFF', 'primary-soft': '#181818',
                    'champagne-gold': '#C5A059', 'gold-deep': '#B08D44',
                    'gold-tint': '#FFEFD7', 'on-gold-tint': '#412D00',
                    surface: '#FAF9F6', 'on-surface': '#111111',
                    'surface-pure': '#FFFFFF', 'on-surface-pure': '#111111',
                    'surface-container': '#F4F3EF', 'surface-container-high': '#E5E2E1',
                    'on-surface-muted': '#666666', outline: '#E3E2E0', 'outline-gold': '#C5A059',
                    'status-pending-bg': '#FFEEDB', 'status-pending-text': '#624000',
                    'status-reupload-bg': '#FFEDEA', 'status-reupload-text': '#910809',
                    'status-confirmed-bg': '#C0FFD7', 'status-confirmed-text': '#003921'
                },
                borderRadius: { sm: '4px', DEFAULT: '8px', md: '12px', lg: '16px' },
                spacing: { 'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px', 'gutter-lg': '24px', 'gutter-xl': '32px', section: '40px', 'page-margin': '20px' },
                fontFamily: {
                    display: ['Playfair', 'serif'], headline: ['Playfair', 'serif'],
                    title: ['Poppins', 'sans-serif'], body: ['Poppins', 'sans-serif'],
                    label: ['Poppins', 'sans-serif'], mono: ['Spline Sans Mono', 'monospace']
                },
                fontSize: {
                    'display-lg-mobile': ['30px', {lineHeight:'36px', letterSpacing:'-.25px', fontWeight:'600'}],
                    'headline-lg-mobile': ['24px', {lineHeight:'30px', letterSpacing:'-.2px', fontWeight:'600'}],
                    'headline-sm': ['20px', {lineHeight:'26px', fontWeight:'500'}],
                    'title-md': ['16px', {lineHeight:'22px', fontWeight:'600'}],
                    'body-md': ['14px', {lineHeight:'22px'}], 'body-sm': ['12px', {lineHeight:'18px'}],
                    'label-lg': ['14px', {lineHeight:'20px', fontWeight:'500'}],
                    'label-sm': ['11px', {lineHeight:'16px', letterSpacing:'.8px', fontWeight:'600'}],
                    'mono-md': ['13px', {lineHeight:'18px'}]
                }
            }}
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,400..700;1,5..1200,400..700&family=Poppins:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        body { background:#FAF9F6; }
        .em-shell {
            width: min(100%, 1440px);
            min-height: 100vh;
            margin-inline: auto;
            background: #FAF9F6;
        }
        .em-field { width:100%; min-height:48px; padding:10px 14px; background:#fff; color:#111; border:1px solid #E3E2E0; border-radius:4px; font:400 14px/22px Poppins,sans-serif; }
        .em-field:focus { outline:1px solid #C5A059; border-color:#C5A059; box-shadow:0 0 0 2px rgba(197,160,89,.14); }
        .em-btn { min-height:48px; display:inline-flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:10px 18px; background:#111; color:#fff; border:1px solid #111; border-radius:4px; font:500 14px/20px Poppins,sans-serif; transition:background .15s ease,border-color .15s ease; }
        .em-btn:hover { background:#181818; }
        .em-btn-secondary { background:#fff; color:#111; border-color:#C5A059; }
        .em-btn-secondary:hover { background:#F4F3EF; }
        .em-badge { display:inline-flex; align-items:center; width:max-content; padding:4px 8px; background:#FFEFD7; color:#412D00; border-radius:4px; font:600 11px/16px Poppins,sans-serif; letter-spacing:.7px; text-transform:uppercase; }
        .em-card { background:#fff; border:1px solid #E3E2E0; border-radius:12px; }
        .em-card-gold { border-color:#C5A059; }
        .em-muted { color:#666; }
        .material-symbols-outlined { vertical-align:middle; }
    </style>
    @stack('head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
<div class="em-shell relative flex flex-col">
    <header class="sticky top-0 z-30 h-14 px-5 bg-white border-b border-outline flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="EVERMOMENT Beranda">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-sm bg-gold-tint text-on-gold-tint"><span class="material-symbols-outlined">photo_camera</span></span>
            <span class="font-headline text-headline-sm uppercase tracking-wider">EVERMOMENT</span>
        </a>
        <button id="menu-open-btn" type="button" aria-label="Buka menu" aria-expanded="false" class="h-11 w-11 rounded border border-outline bg-white hover:border-outline-gold">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </header>

    <div id="mobile-drawer" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi">
        <button id="drawer-backdrop" class="absolute inset-0 bg-black/40" aria-label="Tutup menu"></button>
        <nav class="relative ml-auto flex h-full w-[300px] max-w-[85vw] flex-col justify-between border-l border-outline-gold bg-white p-5 shadow-xl">
            <div class="flex flex-col gap-7">
                <div class="flex items-center justify-between border-b border-outline pb-4">
                    <span class="font-headline text-headline-sm">Menu</span>
                    <button id="menu-close-btn" type="button" aria-label="Tutup menu" class="h-11 w-11 rounded border border-outline"><span class="material-symbols-outlined">close</span></button>
                </div>
                <ul class="flex flex-col gap-2 font-label text-label-lg">
                    <li><a class="flex min-h-12 items-center justify-between rounded border border-outline px-4 hover:border-outline-gold" href="{{ route('home') }}">Beranda / Portofolio <span class="material-symbols-outlined">chevron_right</span></a></li>
                    <li><a class="flex min-h-12 items-center justify-between rounded border border-outline px-4 hover:border-outline-gold" href="{{ route('packages.index') }}">Paket &amp; Harga <span class="material-symbols-outlined">chevron_right</span></a></li>
                    <li><a class="flex min-h-12 items-center justify-between rounded border border-outline px-4 hover:border-outline-gold" href="{{ route('bookings.create') }}">Pemesanan Sesi <span class="material-symbols-outlined">chevron_right</span></a></li>

                    @auth
                        <li><a class="flex min-h-12 items-center justify-between rounded border border-outline px-4 hover:border-outline-gold" href="{{ route('bookings.index') }}">Booking Saya <span class="material-symbols-outlined">chevron_right</span></a></li>
                    @endauth
                </ul>
            </div>

            <div class="mt-auto border-t border-outline pt-4">
                @auth
                    <div class="mb-4 rounded border border-outline-gold bg-gold-tint p-3">
                        <p class="text-xs text-on-surface-muted">Logged in as:</p>
                        <p class="mt-1 font-label text-label-lg text-on-surface">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-on-surface-muted">{{ Auth::user()->email }}</p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mb-3">
                        @csrf
                        <button type="submit" class="flex min-h-12 w-full items-center justify-between rounded border border-outline px-4 text-sm text-on-surface-muted transition-colors hover:border-outline-gold hover:text-on-surface">
                            <span>Logout</span>
                            <span class="material-symbols-outlined">logout</span>
                        </button>
                    </form>
                @else
                    <a
                        class="flex min-h-12 w-full items-center justify-between rounded border border-outline px-4 text-sm text-on-surface-muted transition-colors hover:border-outline-gold hover:text-on-surface mb-3"
                        href="{{ route('login') }}"
                    >
                        <span>Login</span>
                        <span class="material-symbols-outlined">login</span>
                    </a>
                @endauth

                <a
                    class="flex min-h-12 w-full items-center justify-between rounded border border-outline px-4 text-sm text-on-surface-muted transition-colors hover:border-outline-gold hover:text-on-surface"
                    href="{{ route('owner.login') }}"
                >
                    <span>Admin / Owner</span>
                    <span class="material-symbols-outlined">chevron_right</span>
                </a>

                <p class="mt-4 text-xs text-on-surface-muted">
                    Fotografi yang menjaga cerita tetap abadi.
                </p>
            </div>
        </nav>
    </div>

    @if (session('success'))
        <div class="mx-5 mt-4 rounded border border-outline-gold bg-gold-tint px-4 py-3 text-sm text-on-gold-tint" role="status">{{ session('success') }}</div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-outline bg-white px-5 py-6 text-center">
        <div class="font-headline text-lg tracking-widest">EVERMOMENT</div>
        <p class="mt-1 text-xs text-on-surface-muted">Editorial Photography · Jakarta · Indonesia</p>
    </footer>
</div>
<script>
(() => {
    const drawer = document.getElementById('mobile-drawer');
    const open = document.getElementById('menu-open-btn');
    const close = document.getElementById('menu-close-btn');
    const backdrop = document.getElementById('drawer-backdrop');
    const hide = () => { drawer?.classList.add('hidden'); open?.setAttribute('aria-expanded', 'false'); };
    open?.addEventListener('click', () => { drawer?.classList.remove('hidden'); open.setAttribute('aria-expanded', 'true'); });
    close?.addEventListener('click', hide);
    backdrop?.addEventListener('click', hide);
})();
</script>
@stack('scripts')
</body>
</html>