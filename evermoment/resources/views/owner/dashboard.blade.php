
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard | EVERMOMENT</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #FAF9F6;
            font-family: 'Poppins', sans-serif;
            color: #111;
        }

        header {
            background: white;
            padding: 18px 5%;
            border-bottom: 1px solid #E3E2E0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            letter-spacing: 2px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            font-size: 12px;
            color: #777;
            text-align: right;
        }

        button, .btn {
            background: #111;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            text-decoration: none;
        }

        main {
            max-width: 1200px;
            margin: 45px auto;
            padding: 0 24px;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        h1 {
            font-size: 34px;
            margin: 0;
        }

        .welcome {
            color: #777;
            font-size: 13px;
            margin-top: 10px;
        }

        .section-title {
            margin-top: 38px;
            margin-bottom: 18px;
            font-size: 22px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid #E3E2E0;
            border-left: 3px solid #C5A059;
            padding: 24px;
            border-radius: 7px;
        }

        .stat-label {
            font-size: 12px;
            color: #777;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin-top: 10px;
        }

        .stat-description {
            color: #999;
            font-size: 11px;
            margin-top: 5px;
        }

        .dashboard-card {
            background: white;
            border: 1px solid #E3E2E0;
            border-radius: 8px;
            padding: 25px;
            margin-top: 25px;
        }

        .filter-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter {
            display: inline-block;
            padding: 9px 16px;
            border: 1px solid #E3E2E0;
            background: white;
            color: #555;
            border-radius: 4px;
            text-decoration: none;
            font-size: 11px;
        }

        .filter.active {
            background: #111;
            border-color: #111;
            color: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            padding: 15px 12px;
            font-size: 11px;
            color: #777;
            font-weight: 500;
            border-bottom: 1px solid #E3E2E0;
            white-space: nowrap;
        }

        td {
            padding: 17px 12px;
            border-bottom: 1px solid #F0EFEC;
            font-size: 12px;
            vertical-align: middle;
        }

        .customer-name {
            font-weight: 600;
        }

        .muted {
            color: #888;
            font-size: 11px;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 10px;
            white-space: nowrap;
        }

        .pending {
            background: #FFEEDB;
            color: #624000;
        }

        .paid {
            background: #E4F3E8;
            color: #23643B;
        }

        .confirmed {
            background: #C0FFD7;
            color: #003921;
        }

        .cancelled, .expired {
            background: #FFEDEA;
            color: #910809;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #888;
            font-size: 13px;
        }

        .pagination {
            margin-top: 25px;
        }

        .footer {
            text-align: center;
            color: #999;
            font-size: 11px;
            margin: 50px 0 20px;
        }


            /* =================================
            OWNER NAVIGATION DRAWER
            ================================= */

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
                box-shadow: -12px 0 35px rgba(0, 0, 0, .08);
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
                width: 48px;
                height: 48px;
                padding: 0;
                background: #FFFFFF;
                color: #171717;
                border: 1px solid #E3E2E0;
                border-radius: 9px;
                font-size: 27px;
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

            .owner-nav-link .nav-arrow {
                font-size: 21px;
            }

            .owner-nav-link.disabled {
                background: #FAF9F6;
                color: #999;
                cursor: not-allowed;
            }

            .nav-item-content {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .nav-caption {
                font-size: 9px;
                letter-spacing: 1px;
                color: #B08D44;
                text-transform: uppercase;
            }

            .nav-status {
                font-size: 9px;
                color: #B08D44;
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
                background: #FFFFFF;
                color: #555;
                border: 1px solid #E3E2E0;
                border-radius: 8px;
                font-size: 12px;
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

            @media (max-width: 700px) {
                .owner-drawer {
                    padding: 22px;
                }

                .menu-toggle {
                    width: 42px;
                    height: 42px;
                }
            }


        @media (max-width: 700px) {
            header { padding: 15px 5%; }
            .brand { font-size: 19px; }
            .header-right { gap: 10px; }
            .user-info { display: none; }

            main {
                margin: 30px auto;
                padding: 0 16px;
            }

            h1 { font-size: 28px; }

            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card { padding: 20px; }

            .dashboard-card { padding: 16px; }
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-buttons form {
            margin: 0;
        }

        .btn-danger {
            background: #A32222;
            color: white;
            border: none;
        }

        .btn-danger:hover {
            background: #7F1D1D;
        }
    </style>
</head>

<body>


<header>
    <div class="brand">EVERMOMENT</div>

    <div class="header-right">

        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong><br>
            {{ auth()->user()->isOwner() ? 'Owner' : 'Admin' }}
        </div>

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
    id="ownerDrawerBackdrop"
></div>

<!-- OWNER NAVIGATION -->
<aside
    class="owner-drawer"
    id="ownerDrawer"
    aria-hidden="true"
    aria-labelledby="ownerDrawerTitle"
>

    <div class="drawer-header">

        <h2 id="ownerDrawerTitle">Menu</h2>

        <button
            type="button"
            class="drawer-close"
            id="ownerDrawerClose"
            aria-label="Tutup menu"
        >
            ×
        </button>

    </div>

    <nav class="owner-nav" aria-label="Navigasi pemilik">

                <!-- FINANCE -->
        <a
            href="{{ route('owner.finance.index') }}"
            class="owner-nav-link {{ request()->routeIs('owner.finance.*') ? 'active' : '' }}"
        >
            <span>Kelola Keuangan</span>
            <span class="nav-arrow">›</span>
        </a>

        <!-- DASHBOARD -->
        <a
            href="{{ route('owner.dashboard') }}"
            class="owner-nav-link active"
        >
            <span class="nav-item-content">
                <span class="nav-caption">
                    Portal Pemilik / Admin
                </span>
                <span>Dasbor Manajemen (Pesanan Masuk)</span>
            </span>

            <span class="nav-arrow">›</span>
        </a>

        <!-- CALENDAR -->
        <a
            href="{{ route('owner.calendar.index') }}"
            class="owner-nav-link"
        >
            <span>Manajemen Kalender</span>
            <span class="nav-arrow">›</span>
        </a>

        <!-- PACKAGE -->

        <a
            href="{{ route('owner.packages.index') }}"
            class="owner-nav-link"
        >
            <span>Kelola Paket Fotografi</span>
            <span class="nav-arrow">›</span>
        </a>


        <!-- PORTFOLIO -->
    <a
        href="{{ route('owner.portfolios.index') }}"
        class="owner-nav-link"
    >
        <span>Kelola Portofolio</span>
        <span class="nav-arrow">›</span>
    </a>

    </nav>

    <!-- FOOTER MENU -->
    <div class="drawer-footer">

        <form
            method="POST"
            action="{{ route('owner.logout') }}"
        >
            @csrf

            <button
                type="submit"
                class="drawer-logout-button"
            >
                <span>Logout</span>
                <span>›</span>
            </button>

        </form>

        <p>EVERMOMENT Photography Studio</p>

    </div>

</aside>


<main>

            @if (session('success'))
            <div style="background:#E4F3E8;color:#23643B;padding:14px;margin-bottom:20px;border-radius:5px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="background:#FFEDEA;color:#910809;padding:14px;margin-bottom:20px;border-radius:5px;">
                {{ session('error') }}
            </div>
        @endif

    @php
        $statusLabels = [
            'pending_payment' => 'Menunggu Pembayaran',
            'dp_paid' => 'Menunggu Konfirmasi',
            'confirmed' => 'Terkonfirmasi',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
        ];

        $statusClasses = [
            'pending_payment' => 'pending',
            'dp_paid' => 'paid',
            'confirmed' => 'confirmed',
            'cancelled' => 'cancelled',
            'expired' => 'expired',
        ];
    @endphp

    <section>
        <h1>Dashboard Manajemen</h1>

        <p class="welcome">
            Selamat datang, {{ auth()->user()->name }}.
            Kelola aktivitas pemesanan dan operasional
            EVERMOMENT melalui halaman ini.
        </p>
    </section>

    <!-- STATISTIK DASHBOARD -->

    <section class="stats">

        <div class="stat-card">
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-number">{{ $bookings->total() }}</div>
            <div class="stat-description">
                Pesanan sesuai filter yang dipilih
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Menunggu Konfirmasi</div>
            <div class="stat-number">{{ $needsConfirmation }}</div>
            <div class="stat-description">
                Pelanggan sudah membayar DP 50%
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Pesanan Terkonfirmasi</div>
            <div class="stat-number">{{ $confirmed }}</div>
            <div class="stat-description">
                Pesanan yang sudah dikonfirmasi owner
            </div>
        </div>

    </section>

    <!-- DAFTAR PEMESANAN -->

    <section>

        <h2 class="section-title">Manajemen Pemesanan</h2>

        <div class="dashboard-card">

            <div class="filter-list">

                <a href="{{ route('owner.dashboard', ['filter' => 'all']) }}"
                   class="filter {{ $filter === 'all' ? 'active' : '' }}">
                    Semua Pesanan
                </a>

                <a href="{{ route('owner.dashboard', ['filter' => 'needs_confirmation']) }}"
                   class="filter {{ $filter === 'needs_confirmation' ? 'active' : '' }}">
                    Perlu Konfirmasi
                </a>

                <a href="{{ route('owner.dashboard', ['filter' => 'confirmed']) }}"
                   class="filter {{ $filter === 'confirmed' ? 'active' : '' }}">
                    Terkonfirmasi
                </a>

            </div>

            <div class="table-wrapper">

                <table>
                    
                <thead>
                    <tr>
                        <th>KODE PESANAN</th>
                        <th>PELANGGAN</th>
                        <th>PAKET</th>
                        <th>TANGGAL ACARA</th>
                        <th>TOTAL HARGA</th>
                        <th>PEMBAYARAN</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bookings as $booking)

                        @php
                            $latestPayment = $booking->payments
                                ->sortByDesc('created_at')
                                ->first();
                        @endphp

                        <tr>
                            <td>
                                <strong>{{ $booking->booking_code }}</strong>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $booking->client_name }}
                                </div>
                                <div class="muted">
                                    {{ $booking->whatsapp }}
                                </div>
                            </td>

                            <td>
                                {{ $booking->package->name ?? '-' }}
                            </td>

                            <td>
                                {{ $booking->event_date->format('d/m/Y') }}
                                <div class="muted">
                                    {{ $booking->event_location }}
                                </div>
                            </td>

                            <td>
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                <div class="muted">
                                    DP: Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                @if ($latestPayment)
                                    <strong>
                                        {{ ucfirst($latestPayment->transaction_status) }}
                                    </strong>
                                    <div class="muted">
                                        {{ $latestPayment->payment_method ?: 'Metode belum tersedia' }}
                                    </div>
                                @else
                                    <span class="muted">Belum ada pembayaran</span>
                                @endif
                            </td>

                            <td>
                                <span class="status {{ $statusClasses[$booking->status] ?? 'pending' }}">
                                    {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('owner.bookings.show', $booking->id) }}"
                                    class="btn">
                                        Detail
                                    </a>

                                    @if (
                                        $booking->status === 'pending_payment' &&
                                        (!$latestPayment || !$latestPayment->isSuccessful())
                                    )

                                        <form
                                            method="POST"
                                            action="{{ route('owner.bookings.destroy', $booking->id) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus pesanan ini? Transaksi pembayaran yang masih pending akan dibatalkan terlebih dahulu.')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada data pemesanan pada kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                </table>

            </div>

            <div class="pagination">
                {{ $bookings->links() }}
            </div>

        </div>

    </section>

    <div class="footer">
        EVERMOMENT Photography Studio · Management Portal
    </div>

</main>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const openButton = document.getElementById('ownerMenuToggle');
    const closeButton = document.getElementById('ownerDrawerClose');
    const drawer = document.getElementById('ownerDrawer');
    const backdrop = document.getElementById('ownerDrawerBackdrop');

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
