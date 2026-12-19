
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $package->exists ? 'Edit' : 'Tambah' }} Paket | EVERMOMENT</title>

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
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            letter-spacing: 2px;
        }

        .back {
            color: #555;
            font-size: 12px;
            text-decoration: none;
        }

        main {
            max-width: 760px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border: 1px solid #E3E2E0;
            border-radius: 9px;
            padding: 28px;
            box-shadow: 0 8px 25px rgba(0,0,0,.03);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin: 0 0 8px;
        }

        .description {
            font-size: 12px;
            color: #888;
            margin-bottom: 27px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .required { color: #A32222; }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #DDD;
            border-radius: 5px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #C5A059;
            box-shadow: 0 0 0 2px rgba(197,160,89,.10);
        }

        textarea {
            min-height: 145px;
            resize: vertical;
        }

        .hint {
            display: block;
            margin-top: 8px;
            color: #888;
            font-size: 10px;
            line-height: 1.6;
        }

        .price-preview {
            background: #FAF9F6;
            border: 1px solid #E3E2E0;
            border-left: 3px solid #C5A059;
            border-radius: 6px;
            padding: 15px;
            margin-top: 12px;
        }

        .price-preview p {
            font-size: 11px;
            color: #777;
            margin: 0 0 5px;
        }

        .price-preview strong {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .status-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .status-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px;
            border: 1px solid #DDD;
            border-radius: 5px;
            cursor: pointer;
        }

        .status-option input {
            width: 16px;
            height: 16px;
            accent-color: #C5A059;
        }

        .error {
            color: #A32222;
            font-size: 11px;
            margin-top: 6px;
        }

        .error-box {
            background: #FCEAEA;
            color: #A32222;
            padding: 13px;
            border-radius: 5px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 28px;
        }

        .button {
            flex: 1;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 14px;
            border: 1px solid #DDD;
            border-radius: 5px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            text-decoration: none;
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
            color: #555;
        }

        @media(max-width:600px) {
            .card { padding: 20px; }
            h1 { font-size: 25px; }
            .buttons { flex-direction: column; }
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

    @php
        $isEditing = $package->exists;

        $currentStatus = old(
            'status',
            $package->status ?: 'active'
        );

        $inclusionsText = old(
            'inclusions_text',
            implode("\n", $package->inclusions ?? [])
        );
    @endphp

    <div class="card">

        <h1>
            {{ $isEditing ? 'Edit Paket Fotografi' : 'Tambah Paket Fotografi' }}
        </h1>

        <p class="description">
            Lengkapi informasi layanan dan fasilitas paket EVERMOMENT.
        </p>

        @if($errors->any())
            <div class="error-box">
                Terdapat kesalahan. Silakan periksa kembali data yang Anda masukkan.
            </div>
        @endif

        <form
            method="POST"
            action="{{ $isEditing
                ? route('owner.packages.update', $package)
                : route('owner.packages.store') }}"
        >

            @csrf

            @if($isEditing)
                @method('PUT')
            @endif

            <!-- NAMA PAKET -->
            <div class="form-group">

                <label>
                    Nama Paket <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $package->name) }}"
                    placeholder="Contoh: Premium Wedding Package"
                    maxlength="255"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- KATEGORI -->
            <div class="form-group">

                <label>
                    Kategori Fotografi <span class="required">*</span>
                </label>

                <select name="category" required>

                    <option value="">Pilih kategori</option>

                    <option value="prewedding"
                        {{ old('category', $package->category) === 'prewedding' ? 'selected' : '' }}>
                        Prewedding
                    </option>

                    <option value="wedding"
                        {{ old('category', $package->category) === 'wedding' ? 'selected' : '' }}>
                        Wedding
                    </option>

                    <option value="portrait"
                        {{ old('category', $package->category) === 'portrait' ? 'selected' : '' }}>
                        Portrait
                    </option>

                </select>

                @error('category')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- BADGE -->
            <div class="form-group">

                <label>Label / Badge Paket</label>

                <input
                    type="text"
                    name="badge"
                    value="{{ old('badge', $package->badge) }}"
                    placeholder="Contoh: Best Seller atau Recommended"
                    maxlength="255"
                >

                <span class="hint">
                    Opsional. Label ini akan ditampilkan pada paket pelanggan jika diisi.
                </span>

                @error('badge')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- HARGA -->
            <div class="form-group">

                <label>
                    Harga Paket (Rupiah) <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="total_price"
                    id="totalPrice"
                    value="{{ old('total_price', $package->total_price) }}"
                    placeholder="Contoh: 2500000"
                    min="1"
                    step="1"
                    required
                >

                <div class="price-preview">

                    <p>Uang muka otomatis (DP 50%)</p>

                    <strong id="dpPreview">
                        Rp {{ number_format($package->dp_amount, 0, ',', '.') }}
                    </strong>

                </div>

                <span class="hint">
                    DP dihitung otomatis berdasarkan harga paket.
                    Tidak perlu mengisi DP secara manual.
                </span>

                @error('total_price')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- DURASI -->
            <div class="form-group">

                <label>
                    Durasi Pemotretan (Menit) <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="duration_minutes"
                    value="{{ old('duration_minutes', $package->duration_minutes) }}"
                    placeholder="Contoh: 120"
                    min="1"
                    step="1"
                    required
                >

                <span class="hint">
                    Contoh: 120 menit = 2 jam.
                </span>

                @error('duration_minutes')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- JUMLAH KRU -->
            <div class="form-group">

                <label>
                    Jumlah Kru Fotografi <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="crew_count"
                    value="{{ old('crew_count', $package->crew_count ?? 1) }}"
                    min="1"
                    max="255"
                    step="1"
                    required
                >

                @error('crew_count')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- ESTIMASI -->
            <div class="form-group">

                <label>
                    Estimasi Penyelesaian (Hari) <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="turnaround_days"
                    value="{{ old('turnaround_days', $package->turnaround_days) }}"
                    placeholder="Contoh: 14"
                    min="1"
                    max="65535"
                    step="1"
                    required
                >

                <span class="hint">
                    Estimasi waktu pengerjaan dan pengiriman hasil foto.
                </span>

                @error('turnaround_days')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- FASILITAS -->
            <div class="form-group">

                <label>Fasilitas dan Cakupan Layanan</label>

                <textarea
                    name="inclusions_text"
                    placeholder="Masukkan satu fasilitas pada setiap baris.

Contoh:
1 Photographer
50 Edited Photos
All Soft Files
Online Gallery
Private Consultation"
                >{{ $inclusionsText }}</textarea>

                <span class="hint">
                    Masukkan satu fasilitas per baris.
                    Setiap baris akan disimpan sebagai satu item fasilitas.
                </span>

                @error('inclusions_text')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- STATUS -->
            <div class="form-group">

                <label>Status Paket <span class="required">*</span></label>

                <div class="status-options">

                    <label class="status-option">

                        <input
                            type="radio"
                            name="status"
                            value="active"
                            {{ $currentStatus === 'active' ? 'checked' : '' }}
                        >

                        <span>Aktif</span>

                    </label>

                    <label class="status-option">

                        <input
                            type="radio"
                            name="status"
                            value="inactive"
                            {{ $currentStatus === 'inactive' ? 'checked' : '' }}
                        >

                        <span>Nonaktif</span>

                    </label>

                </div>

                <span class="hint">
                    Paket nonaktif tidak akan ditampilkan pada halaman pemesanan pelanggan.
                </span>

                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- BUTTON -->
            <div class="buttons">

                <a
                    href="{{ route('owner.packages.index') }}"
                    class="button button-light"
                >
                    Batal
                </a>

                <button type="submit" class="button button-dark">
                    {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Paket' }}
                </button>

            </div>

        </form>

    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const priceInput = document.getElementById('totalPrice');
    const dpPreview = document.getElementById('dpPreview');

    function updateDP() {

        const price = Math.max(
            0,
            Number.parseInt(priceInput.value, 10) || 0
        );

        const dp = Math.floor(price / 2);

        dpPreview.textContent = 'Rp ' +
            new Intl.NumberFormat('id-ID').format(dp);
    }

    priceInput.addEventListener('input', updateDP);

    updateDP();

});
</script>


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
