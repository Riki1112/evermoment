
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan | EVERMOMENT</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #FAF9F6;
            color: #111;
            font-family: 'Poppins', sans-serif;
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
            font-size: 24px;
            letter-spacing: 2px;
        }

        main {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1, h2 {
            font-family: 'Playfair Display', serif;
        }

        h1 { font-size: 30px; }

        .muted {
            color: #777;
            font-size: 12px;
        }

        .card {
            background: white;
            border: 1px solid #E3E2E0;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .gold-card {
            border-top: 3px solid #C5A059;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .field-label {
            color: #888;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .field-value {
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 4px;
            font-size: 11px;
            background: #FFEEDB;
            color: #624000;
        }

        .success {
            background: #C0FFD7;
            color: #003921;
        }

        .button {
            display: inline-block;
            padding: 13px 20px;
            background: #111;
            color: white;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
        }

        .button-gold {
            background: #C5A059;
            color: #111;
            font-weight: 600;
        }

        .button-secondary {
            background: white;
            color: #111;
            border: 1px solid #DDD;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #E4F3E8;
            color: #23643B;
        }

        .alert-error {
            background: #FFEDEA;
            color: #910809;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .total {
            border-top: 1px solid #C5A059;
            padding-top: 18px;
            font-weight: 700;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
        }

        @media(max-width: 600px) {
            main { margin: 25px auto; padding: 0 15px; }
            .grid { grid-template-columns: 1fr; gap: 16px; }
            .card { padding: 18px; }
            h1 { font-size: 26px; }
            .brand { font-size: 19px; }
            .price-row { font-size: 12px; }
            .actions .button { width: 100%; text-align: center; }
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

    <h1>Detail Pemesanan</h1>

    <p class="muted">
        Periksa informasi pelanggan dan pembayaran sebelum mengonfirmasi jadwal.
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('booking'))
        <div class="alert alert-error">
            {{ $errors->first('booking') }}
        </div>
    @endif

    <section class="card gold-card">

        <div class="grid">

            <div>
                <div class="field-label">KODE PEMESANAN</div>
                <div class="field-value">
                    {{ $booking->booking_code }}
                </div>
            </div>

            <div>
                <div class="field-label">STATUS BOOKING</div>

                <span class="status {{ $booking->status === 'confirmed' ? 'success' : '' }}">
                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                </span>
            </div>

        </div>

    </section>

    <section class="card">

        <h2>Informasi Pelanggan</h2>

        <div class="grid">

            <div>
                <div class="field-label">Nama Pelanggan</div>
                <div class="field-value">{{ $booking->client_name }}</div>
            </div>

            <div>
                <div class="field-label">WhatsApp</div>
                <div class="field-value">{{ $booking->whatsapp }}</div>
            </div>

            <div>
                <div class="field-label">Email</div>
                <div class="field-value">{{ $booking->email }}</div>
            </div>

            <div>
                <div class="field-label">Tanggal Acara</div>
                <div class="field-value">
                    {{ $booking->event_date->translatedFormat('d F Y') }}
                </div>
            </div>

            <div>
                <div class="field-label">Lokasi Acara</div>
                <div class="field-value">{{ $booking->event_location }}</div>
            </div>

            <div>
                <div class="field-label">Paket Fotografi</div>
                <div class="field-value">
                    {{ $booking->package->name ?? '-' }}
                </div>
            </div>

        </div>

        <hr style="border:0;border-top:1px solid #eee;margin:22px 0">

        <div class="field-label">CATATAN KONSEP</div>

        <p style="font-size:13px;line-height:1.8">
            {{ $booking->concept_notes ?: 'Tidak ada catatan konsep.' }}
        </p>

    </section>

    <section class="card">

        <h2>Rincian Pembayaran</h2>

        <div class="price-row">
            <span class="muted">Total harga paket</span>
            <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
        </div>

        <div class="price-row">
            <span class="muted">DP 50%</span>
            <strong>Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</strong>
        </div>

        <div class="price-row">
            <span class="muted">Sisa pelunasan 50%</span>
            <strong>Rp {{ number_format($booking->balance_amount, 0, ',', '.') }}</strong>
        </div>

        <div class="price-row">
            <span class="muted">Status transaksi Midtrans</span>

            <strong>
                {{ $payment ? ucfirst($payment->transaction_status) : 'Belum tersedia' }}
            </strong>
        </div>

        <div class="price-row">
            <span class="muted">Metode pembayaran</span>
            <strong>{{ $payment?->payment_method ?: '-' }}</strong>
        </div>

        <div class="price-row total">
            <span>DP yang harus dibayar</span>
            <strong>
                Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}
            </strong>
        </div>

    </section>

    <section class="card">

        <h2>Status Reservasi</h2>

        <div class="grid">

            <div>
                <div class="field-label">Status Slot</div>

                <div class="field-value">
                    {{ $booking->slot_reserved ? 'Slot sedang direservasi' : 'Slot tidak direservasi' }}
                </div>
            </div>

            <div>
                <div class="field-label">Batas Reservasi</div>

                <div class="field-value">
                    {{ $booking->reservation_expires_at?->format('d/m/Y H:i') ?? '-' }}
                </div>
            </div>

        </div>

        @if($booking->status === 'dp_paid' && $payment?->isSuccessful() && $booking->slot_reserved)

            <div class="alert alert-success" style="margin-top:22px">
                Pembayaran DP berhasil. Pesanan siap dikonfirmasi.
            </div>

            <form method="POST"
                  action="{{ route('owner.bookings.confirm', $booking->id) }}"
                  onsubmit="return confirm('Apakah Anda yakin ingin mengonfirmasi pesanan ini?')">

                @csrf

                <button type="submit" class="button button-gold">
                    Konfirmasi Pesanan
                </button>

            </form>

        @elseif($booking->status === 'confirmed')

            <div class="alert alert-success" style="margin-top:22px">
                Pesanan sudah dikonfirmasi sebelumnya.
            </div>

        @elseif($booking->status === 'pending_payment')

            <div class="alert alert-error" style="margin-top:22px">
                Pelanggan belum menyelesaikan pembayaran DP. Konfirmasi belum dapat dilakukan.
            </div>

        @else

            <div class="alert alert-error" style="margin-top:22px">
                Pesanan belum memenuhi persyaratan untuk dikonfirmasi.
            </div>

        @endif

        <div class="actions">
            <a href="{{ route('owner.dashboard') }}" class="button button-secondary">
                Kembali ke Dashboard
            </a>
        </div>

    </section>

</main>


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
