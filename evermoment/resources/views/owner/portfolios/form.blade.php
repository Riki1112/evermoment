
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $portfolio->exists ? 'Edit' : 'Tambah' }} Portofolio | EVERMOMENT</title>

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
            font-size: 21px;
            letter-spacing: 2px;
        }

        a {
            text-decoration: none;
        }

        .back {
            color: #555;
            font-size: 12px;
        }

        main {
            max-width: 750px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border: 1px solid #E3E2E0;
            border-radius: 9px;
            padding: 27px;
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
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .required { color: #A32222; }

        input[type="text"],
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
            min-height: 115px;
            resize: vertical;
        }

        .upload-box {
            padding: 18px;
            border: 1px dashed #C5A059;
            border-radius: 7px;
            background: #FAF9F6;
        }

        input[type="file"] {
            width: 100%;
            font-size: 11px;
            font-family: inherit;
        }

        .preview {
            width: 100%;
            max-height: 280px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 13px;
            display: none;
        }

        .preview.visible {
            display: block;
        }

        .hint {
            display: block;
            margin-top: 8px;
            color: #888;
            font-size: 10px;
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
            padding: 13px;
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

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 27px;
        }

        .button {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            border: 1px solid #DDD;
            border-radius: 5px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
        }

        .button-dark {
            background: #111;
            color: white;
            border-color: #111;
        }

        .button-dark:hover {
            background: #C5A059;
            border-color: #C5A059;
            color: #111;
        }

        .button-light {
            background: white;
            color: #555;
        }

        .delete-form {
            margin-top: 13px;
        }

        .delete-button {
            width: 100%;
            padding: 12px;
            background: white;
            color: #A32222;
            border: 1px solid #E4C5C5;
            border-radius: 5px;
            font-family: inherit;
            font-size: 11px;
            cursor: pointer;
        }

        .delete-button:hover {
            background: #FFF5F5;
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
        $isEditing = $portfolio->exists;

        $coverUrl = $portfolio->cover_image
            ? (
                \Illuminate\Support\Str::startsWith(
                    $portfolio->cover_image,
                    ['http://', 'https://']
                )
                ? $portfolio->cover_image
                : asset('storage/' . ltrim($portfolio->cover_image, '/'))
            )
            : null;
    @endphp

    <div class="card">

        <h1>{{ $isEditing ? 'Edit Portofolio' : 'Tambah Portofolio' }}</h1>

        <p class="description">
            Lengkapi informasi karya fotografi EVERMOMENT.
        </p>

        <form
            method="POST"
            action="{{ $isEditing
                ? route('owner.portfolios.update', $portfolio)
                : route('owner.portfolios.store') }}"
            enctype="multipart/form-data"
        >

            @csrf

            @if($isEditing)
                @method('PUT')
            @endif

            <div class="form-group">
                <label>
                    Foto Karya <span class="required">*</span>
                </label>

                <div class="upload-box">

                    <img
                        id="imagePreview"
                        class="preview {{ $coverUrl ? 'visible' : '' }}"
                        src="{{ $coverUrl ?: '' }}"
                        alt="Preview foto portofolio"
                    >

                    <input
                        type="file"
                        name="cover_image"
                        id="coverImage"
                        accept="image/jpeg,image/png,image/webp"
                        {{ $isEditing ? '' : 'required' }}
                    >

                    <span class="hint">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                        {{ $isEditing ? 'Kosongkan jika tidak ingin mengganti foto.' : '' }}
                    </span>

                </div>

                @error('cover_image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    Judul Karya <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $portfolio->title) }}"
                    placeholder="Contoh: Senja di Uluwatu"
                    maxlength="255"
                    required
                >

                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    Kategori <span class="required">*</span>
                </label>

                <select name="category" required>
                    <option value="">Pilih kategori</option>

                    <option value="prewedding"
                        {{ old('category', $portfolio->category) === 'prewedding' ? 'selected' : '' }}>
                        Prewedding
                    </option>

                    <option value="wedding"
                        {{ old('category', $portfolio->category) === 'wedding' ? 'selected' : '' }}>
                        Wedding
                    </option>

                    <option value="portrait"
                        {{ old('category', $portfolio->category) === 'portrait' ? 'selected' : '' }}>
                        Portrait
                    </option>
                </select>

                @error('category')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Lokasi / Nama Klien</label>

                <input
                    type="text"
                    name="location"
                    value="{{ old('location', $portfolio->location) }}"
                    placeholder="Contoh: Raka & Naya - Tebing Uluwatu, Bali"
                    maxlength="255"
                >

                @error('location')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Klien</label>

                <input
                    type="text"
                    name="client_name"
                    value="{{ old('client_name', $portfolio->client_name) }}"
                    placeholder="Contoh: Raka & Naya"
                    maxlength="255"
                >

                @error('client_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi Singkat</label>

                <textarea
                    name="concept"
                    placeholder="Ceritakan konsep dan suasana sesi fotografi..."
                >{{ old('concept', $portfolio->concept) }}</textarea>

                @error('concept')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Status Tayang</label>

                @php
                    $currentStatus = old('status', $portfolio->status ?: 'published');
                @endphp

                <div class="status-options">

                    <label class="status-option">
                        <input
                            type="radio"
                            name="status"
                            value="published"
                            {{ $currentStatus === 'published' ? 'checked' : '' }}
                        >
                        Tayang
                    </label>

                    <label class="status-option">
                        <input
                            type="radio"
                            name="status"
                            value="draft"
                            {{ $currentStatus === 'draft' ? 'checked' : '' }}
                        >
                        Draft
                    </label>

                </div>

                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">

                <a
                    href="{{ route('owner.portfolios.index') }}"
                    class="button button-light"
                >
                    Batal
                </a>

                <button type="submit" class="button button-dark">
                    {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Portofolio' }}
                </button>

            </div>

        </form>

        @if($isEditing)

            <form
                method="POST"
                action="{{ route('owner.portfolios.destroy', $portfolio) }}"
                class="delete-form"
                onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="delete-button">
                    Hapus Portofolio
                </button>
            </form>

        @endif

    </div>

</main>

<script>
document.getElementById('coverImage').addEventListener('change', function () {

    const file = this.files[0];
    const preview = document.getElementById('imagePreview');

    if (!file) return;

    if (!file.type.startsWith('image/')) {
        alert('Silakan pilih file gambar.');
        this.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {
        preview.src = event.target.result;
        preview.classList.add('visible');
    };

    reader.readAsDataURL(file);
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
