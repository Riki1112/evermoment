
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Paket | EVERMOMENT</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #FAF9F6;
            color: #171717;
            font-family: 'Poppins', sans-serif;
        }

        header {
            background: white;
            border-bottom: 1px solid #E3E2E0;
            padding: 17px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            letter-spacing: 2px;
        }

        .back {
            color: #555;
            text-decoration: none;
            font-size: 12px;
        }

        main {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 22px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin: 0 0 7px;
        }

        .muted {
            color: #888;
            font-size: 12px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 17px;
            border: 1px solid #E3E2E0;
            border-radius: 5px;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            cursor: pointer;
        }

        .button-dark {
            background: #111;
            color: white;
            border-color: #111;
        }

        .button-dark:hover {
            background: #C5A059;
            color: #111;
            border-color: #C5A059;
        }

        .button-light {
            background: white;
            color: #444;
        }

        .button-danger {
            background: white;
            color: #A32222;
            border-color: #E4C5C5;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid #E3E2E0;
            border-left: 3px solid #C5A059;
            border-radius: 7px;
            padding: 20px;
        }

        .stat-card strong {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin-top: 8px;
        }

        .panel {
            background: white;
            border: 1px solid #E3E2E0;
            border-radius: 8px;
            padding: 22px;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        input, select {
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #DDD;
            border-radius: 5px;
            font-family: inherit;
            font-size: 11px;
            background: white;
        }

        .search {
            flex: 1;
            min-width: 180px;
        }

        .package-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .package-card {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: center;
            padding: 19px;
            border: 1px solid #EAE8E4;
            border-radius: 7px;
        }

        .package-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 500;
            margin: 8px 0;
        }

        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            background: #F8F2E4;
            color: #856A31;
            border-radius: 4px;
            font-size: 9px;
        }

        .badge-active {
            background: #E5F4E9;
            color: #267340;
        }

        .badge-inactive {
            background: #F0EFEC;
            color: #777;
        }

        .price {
            font-size: 16px;
            font-weight: 600;
            margin: 10px 0 5px;
        }

        .package-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 12px;
            color: #888;
            font-size: 10px;
        }

        .package-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
        }

        .package-actions .button {
            padding: 10px 13px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 5px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .success {
            background: #E5F4E9;
            color: #267340;
        }

        .error-alert {
            background: #FCEAEA;
            color: #A32222;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #888;
            font-size: 13px;
        }

        .pagination {
            margin-top: 22px;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #999;
            font-size: 10px;
        }

        @media(max-width:700px) {
            header { padding: 15px 18px; }

            main {
                padding: 0 15px;
                margin: 25px auto;
            }

            h1 { font-size: 26px; }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .package-card {
                grid-template-columns: 1fr;
            }

            .package-actions {
                justify-content: flex-start;
            }

            .package-info h3 { font-size: 19px; }

            .panel { padding: 15px; }
        }


/* =================================
   EVERMOMENT OWNER NAVIGATION
================================= */

.header-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.menu-toggle {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    padding: 0;
    background: #FFFFFF;
    color: #171717;
    border: 1px solid #E3E2E0;
    border-radius: 9px;
    font-size: 23px;
    cursor: pointer;
    transition: .25s ease;
}

.menu-toggle:hover {
    background: #FAF9F6;
    border-color: #C5A059;
    color: #B08D44;
}

.drawer-backdrop {
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(0, 0, 0, .38);
    opacity: 0;
    visibility: hidden;
    transition: .3s ease;
}

.drawer-backdrop.is-open {
    opacity: 1;
    visibility: visible;
}

.owner-drawer {
    position: fixed;
    top: 0;
    right: 0;
    z-index: 1001;
    width: min(390px, 92vw);
    height: 100vh;
    height: 100dvh;
    padding: 26px;
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    box-shadow: -12px 0 35px rgba(0,0,0,.08);
    transform: translateX(105%);
    visibility: hidden;
    transition: transform .3s ease, visibility .3s ease;
}

.owner-drawer.is-open {
    transform: translateX(0);
    visibility: visible;
}

body.menu-open {
    overflow: hidden;
}

.drawer-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 20px;
    border-bottom: 1px solid #E3E2E0;
    margin-bottom: 28px;
}

.drawer-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 23px;
    font-weight: 500;
    margin: 0;
}

.drawer-close {
    width: 44px;
    height: 44px;
    background: white;
    color: #171717;
    border: 1px solid #E3E2E0;
    border-radius: 9px;
    font-size: 27px;
    cursor: pointer;
}

.drawer-close:hover {
    background: #FAF9F6;
    border-color: #C5A059;
}

.owner-nav {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.owner-nav-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    min-height: 60px;
    padding: 13px 16px;
    border: 1px solid #E3E2E0;
    border-radius: 9px;
    text-decoration: none;
    color: #252525;
    font-size: 13px;
    transition: .2s ease;
}

.owner-nav-link:hover {
    border-color: #C5A059;
    background: #FAF9F6;
}

.owner-nav-link.active {
    background: #F8F5ED;
    border-color: #C5A059;
}

.nav-arrow {
    font-size: 21px;
}

.drawer-footer {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid #E3E2E0;
}

.drawer-logout-button {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 13px 15px;
    background: white;
    color: #555;
    border: 1px solid #E3E2E0;
    border-radius: 8px;
    font-size: 12px;
    cursor: pointer;
}

.drawer-logout-button:hover {
    border-color: #C5A059;
    color: #B08D44;
}

.drawer-footer p {
    margin: 14px 0 0;
    color: #999;
    font-size: 10px;
}

@media(max-width:600px) {
    .header-actions {
        gap: 9px;
    }

    .menu-toggle {
        width: 40px;
        height: 40px;
    }

    .owner-drawer {
        padding: 22px;
    }
}

    </style>
</head>

<body>


@php
    $backUrl = route('owner.dashboard');
    $backLabel = 'Kembali ke Dashboard';

    if (request()->routeIs('owner.packages.create', 'owner.packages.edit')) {
        $backUrl = route('owner.packages.index');
        $backLabel = 'Kelola Paket';
    }

    if (request()->routeIs('owner.portfolios.create', 'owner.portfolios.edit')) {
        $backUrl = route('owner.portfolios.index');
        $backLabel = 'Kelola Portofolio';
    }

    if (request()->routeIs('owner.bookings.show')) {
        $backLabel = 'Kembali';
    }
@endphp

<header>
    <div class="brand">EVERMOMENT</div>

    <div class="header-actions">

        <a href="{{ $backUrl }}" class="back">
            ← {{ $backLabel }}
        </a>

        <button
            type="button"
            id="ownerMenuToggle"
            class="menu-toggle"
            aria-label="Buka menu navigasi"
            aria-controls="ownerDrawer"
            aria-expanded="false"
        >
            ☰
        </button>

    </div>
</header>


<!-- BACKDROP -->
<div
    class="drawer-backdrop"
    id="ownerDrawerBackdrop">
</div>

<!-- OWNER NAVIGATION -->
<aside
    class="owner-drawer"
    id="ownerDrawer"
    aria-hidden="true"
    aria-labelledby="ownerDrawerTitle">

    <div class="drawer-header">

        <h2 id="ownerDrawerTitle">Menu</h2>

        <button
            type="button"
            class="drawer-close"
            id="ownerDrawerClose"
            aria-label="Tutup menu">
            ×
        </button>

    </div>

    <nav class="owner-nav" aria-label="Navigasi pemilik">

        <!-- DASHBOARD -->
        <a
            href="{{ route('owner.dashboard') }}"
            class="owner-nav-link {{ request()->routeIs('owner.dashboard', 'owner.bookings.*') ? 'active' : '' }}">

            <span>Dasbor Manajemen</span>
            <span class="nav-arrow">›</span>

        </a>

        <!-- PAKET FOTOGRAFI -->
        <a
            href="{{ route('owner.packages.index') }}"
            class="owner-nav-link {{ request()->routeIs('owner.packages.*') ? 'active' : '' }}">

            <span>Kelola Paket Fotografi</span>
            <span class="nav-arrow">›</span>

        </a>

        <!-- PORTOFOLIO -->
        <a
            href="{{ route('owner.portfolios.index') }}"
            class="owner-nav-link {{ request()->routeIs('owner.portfolios.*') ? 'active' : '' }}">

            <span>Kelola Portofolio</span>
            <span class="nav-arrow">›</span>

        </a>

    </nav>

    <!-- LOGOUT -->
    <div class="drawer-footer">

        <form
            method="POST"
            action="{{ route('owner.logout') }}">

            @csrf

            <button
                type="submit"
                class="drawer-logout-button">

                <span>Logout</span>
                <span>›</span>

            </button>

        </form>

        <p>EVERMOMENT Photography Studio</p>

    </div>

</aside>


<main>

    <div class="page-heading">
        <div>
            <h1>Kelola Paket Fotografi</h1>
            <p class="muted">
                Atur layanan, harga, dan fasilitas paket EVERMOMENT.
            </p>
        </div>

        <a href="{{ route('owner.packages.create') }}"
           class="button button-dark">
            + Tambah Paket
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error-alert">
            {{ session('error') }}
        </div>
    @endif

    <section class="stats">

        <div class="stat-card">
            <span class="muted">Total Paket</span>
            <strong>{{ $totalCount }}</strong>
        </div>

        <div class="stat-card">
            <span class="muted">Paket Aktif</span>
            <strong>{{ $activeCount }}</strong>
        </div>

        <div class="stat-card">
            <span class="muted">Paket Nonaktif</span>
            <strong>{{ $inactiveCount }}</strong>
        </div>

    </section>

    <section class="panel">

        <form
            method="GET"
            action="{{ route('owner.packages.index') }}"
            class="filters"
        >

            <input
                type="text"
                name="q"
                class="search"
                placeholder="Cari nama paket..."
                value="{{ request('q') }}"
            >

            <select name="category">
                <option value="">Semua Kategori</option>

                <option value="prewedding"
                    {{ request('category') === 'prewedding' ? 'selected' : '' }}>
                    Prewedding
                </option>

                <option value="wedding"
                    {{ request('category') === 'wedding' ? 'selected' : '' }}>
                    Wedding
                </option>

                <option value="portrait"
                    {{ request('category') === 'portrait' ? 'selected' : '' }}>
                    Portrait
                </option>
            </select>

            <select name="status">
                <option value="">Semua Status</option>

                <option value="active"
                    {{ request('status') === 'active' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="inactive"
                    {{ request('status') === 'inactive' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>

            <button type="submit" class="button button-dark">
                Filter
            </button>

            <a href="{{ route('owner.packages.index') }}"
               class="button button-light">
                Reset
            </a>

        </form>

        <div class="package-list">

            @forelse($packages as $package)

                @php
                    $hours = intdiv((int) $package->duration_minutes, 60);
                    $minutes = $package->duration_minutes % 60;

                    $durationLabel = $hours
                        ? $hours . ' jam'
                        : '';

                    if ($minutes) {
                        $durationLabel .= ($durationLabel ? ' ' : '') . $minutes . ' menit';
                    }
                @endphp

                <article class="package-card">

                    <div class="package-info">

                        <div class="badges">

                            <span class="badge">
                                {{ ucfirst($package->category) }}
                            </span>

                            @if($package->badge)
                                <span class="badge">
                                    {{ $package->badge }}
                                </span>
                            @endif

                            <span class="badge {{ $package->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                {{ $package->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>

                        </div>

                        <h3>{{ $package->name }}</h3>

                        <div class="price">
                            Rp {{ number_format($package->total_price, 0, ',', '.') }}
                        </div>

                        <div class="muted">
                            DP 50%:
                            Rp {{ number_format($package->dp_amount, 0, ',', '.') }}
                        </div>

                        <div class="package-meta">
                            <span>◷ {{ $durationLabel }}</span>
                            <span>♙ {{ $package->crew_count }} kru</span>
                            <span>▣ {{ $package->turnaround_days }} hari pengerjaan</span>
                            <span>✓ {{ count($package->inclusions ?? []) }} fasilitas</span>
                        </div>

                    </div>

                    <div class="package-actions">

                        <a
                            href="{{ route('owner.packages.edit', $package) }}"
                            class="button button-light"
                        >
                            Edit Paket
                        </a>

                        <form
                            method="POST"
                            action="{{ route('owner.packages.destroy', $package) }}"
                            onsubmit="return confirm('Yakin ingin menghapus paket ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="button button-danger"
                            >
                                Hapus
                            </button>
                        </form>

                    </div>

                </article>

            @empty

                <div class="empty">
                    Belum ada paket fotografi.<br><br>
                    Klik Tambah Paket untuk membuat paket pertama.
                </div>

            @endforelse

        </div>

        <div class="pagination">
            {{ $packages->links() }}
        </div>

    </section>

</main>

<footer>
    © {{ date('Y') }} EVERMOMENT Photography Studio
</footer>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const openButton = document.getElementById('ownerMenuToggle');
    const closeButton = document.getElementById('ownerDrawerClose');
    const drawer = document.getElementById('ownerDrawer');
    const backdrop = document.getElementById('ownerDrawerBackdrop');

    if (!openButton || !closeButton || !drawer || !backdrop) {
        return;
    }

    function openMenu() {
        drawer.classList.add('is-open');
        backdrop.classList.add('is-open');

        drawer.setAttribute('aria-hidden', 'false');
        openButton.setAttribute('aria-expanded', 'true');

        document.body.classList.add('menu-open');
        closeButton.focus();
    }

    function closeMenu() {
        drawer.classList.remove('is-open');
        backdrop.classList.remove('is-open');

        drawer.setAttribute('aria-hidden', 'true');
        openButton.setAttribute('aria-expanded', 'false');

        document.body.classList.remove('menu-open');
        openButton.focus();
    }

    openButton.addEventListener('click', openMenu);
    closeButton.addEventListener('click', closeMenu);
    backdrop.addEventListener('click', closeMenu);

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            drawer.classList.contains('is-open')
        ) {
            closeMenu();
        }
    });

});
</script>
</body>
</html>


</body>

</html>
