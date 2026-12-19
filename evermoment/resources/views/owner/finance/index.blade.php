<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Keuangan | EVERMOMENT</title>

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
            display: inline-block;
        }

        .btn-gold {
            background: #111;
            color: #E8CA8B;
            border: 1px solid #C5A059;
        }

        .btn-sync {
            background: #F8F5ED;
            color: #7A5A1A;
            border: 1px solid #C5A059;
            padding: 7px 12px;
            font-size: 11px;
        }

        .btn-danger {
            background: #A32222;
            color: white;
            padding: 7px 12px;
            font-size: 11px;
        }

        main {
            max-width: 1200px;
            margin: 45px auto;
            padding: 0 24px;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            margin: 0;
        }

        h1 { font-size: 34px; }
        h2 { font-size: 20px; }

        .page-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
        }

        .welcome {
            color: #777;
            font-size: 13px;
            margin-top: 8px;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .toolbar form,
        .toolbar a {
            flex: 1;
            min-width: 150px;
        }

        input, select, textarea {
            font-family: inherit;
            font-size: 12px;
            color: #111;
            background: #fff;
            border: 1px solid #DCD9D3;
            border-radius: 5px;
            padding: 10px 12px;
            width: 100%;
        }

        .toolbar input[type="month"],
        .toolbar select {
            width: auto;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid #E3E2E0;
            border-left: 3px solid #C5A059;
            padding: 22px;
            border-radius: 7px;
        }

        .stat-card.dark {
            background: #111;
            border-color: #111;
            border-left-color: #C5A059;
            color: white;
        }

        .stat-label {
            font-size: 11px;
            color: #777;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card.dark .stat-label {
            color: #D8BE84;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            margin-top: 10px;
            font-variant-numeric: tabular-nums;
        }

        .dashboard-card {
            background: white;
            border: 1px solid #E3E2E0;
            border-radius: 8px;
            padding: 24px;
            margin-top: 24px;
        }

        .card-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .card-header select {
            min-width: 150px;
        }

        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            text-align: left;
            padding: 13px 12px;
            font-size: 11px;
            color: #777;
            font-weight: 500;
            border-bottom: 1px solid #E3E2E0;
            white-space: nowrap;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #F0EFEC;
            font-size: 12px;
            vertical-align: middle;
        }

        .muted { color: #888; font-size: 11px; margin-top: 4px; }
        .num { font-variant-numeric: tabular-nums; white-space: nowrap; }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 10px;
            white-space: nowrap;
        }

        .pending { background: #FFEEDB; color: #624000; }
        .paid { background: #E4F3E8; color: #23643B; }
        .failed { background: #FFEDEA; color: #910809; }

        .finance-grid {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 24px;
            margin-top: 24px;
            align-items: start;
        }

        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            font-size: 11px;
            color: #555;
            margin-bottom: 6px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .alert-success {
            background: #E4F3E8;
            color: #23643B;
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 12px;
        }

        .alert-error {
            background: #FFEDEA;
            color: #910809;
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 12px;
        }

        .pagination { margin-top: 20px; }

        /* Drawer Navigation */
        .menu-toggle {
            width: 44px; height: 44px; display: grid; place-items: center; padding: 0;
            background: #FFFFFF; color: #171717; border: 1px solid #E3E2E0; border-radius: 9px; font-size: 23px;
        }
        .drawer-backdrop {
            position: fixed; inset: 0; z-index: 1000; background: rgba(0,0,0,.38);
            opacity: 0; visibility: hidden; transition: .3s ease;
        }
        .drawer-backdrop.is-open { opacity: 1; visibility: visible; }
        .owner-drawer {
            position: fixed; top: 0; right: 0; z-index: 1001; width: min(390px, 92vw); height: 100dvh;
            padding: 26px; background: #FFFFFF; display: flex; flex-direction: column;
            transform: translateX(105%); visibility: hidden; transition: transform .3s ease, visibility .3s ease;
        }
        .owner-drawer.is-open { transform: translateX(0); visibility: visible; }
        body.menu-open { overflow: hidden; }
        .drawer-header { display: flex; justify-content: space-between; align-items: center; padding-bottom: 20px; border-bottom: 1px solid #E3E2E0; margin-bottom: 28px; }
        .drawer-close { width: 48px; height: 48px; padding: 0; background: #FFFFFF; color: #171717; border: 1px solid #E3E2E0; border-radius: 9px; font-size: 27px; }
        .owner-nav { display: flex; flex-direction: column; gap: 10px; }
        .owner-nav-link {
            display: flex; justify-content: space-between; align-items: center; min-height: 60px;
            padding: 13px 16px; border: 1px solid #E3E2E0; border-radius: 9px; text-decoration: none; color: #252525; font-size: 13px;
        }
        .owner-nav-link.active { background: #F8F5ED; border-color: #C5A059; }
        .drawer-footer { margin-top: auto; padding-top: 20px; border-top: 1px solid #E3E2E0; }
        .drawer-logout-button { width: 100%; display: flex; justify-content: space-between; align-items: center; padding: 13px 15px; background: #FFFFFF; color: #555; border: 1px solid #E3E2E0; border-radius: 8px; font-size: 12px; }

        /* ===== TABLET BREAKPOINT (1024px) ===== */
        @media (max-width: 1024px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .finance-grid { grid-template-columns: 1fr; }
        }

        /* ===== MOBILE BREAKPOINT (768px) ===== */
        @media (max-width: 768px) {
            header {
                padding: 12px 4%;
            }

            .brand {
                font-size: 20px;
                letter-spacing: 1px;
            }

            .header-right {
                gap: 12px;
            }

            .user-info {
                display: none;
            }

            main {
                margin: 24px auto;
                padding: 0 12px;
            }

            h1 {
                font-size: 26px;
            }

            h2 {
                font-size: 18px;
            }

            .page-top {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }

            .toolbar {
                flex-direction: column;
                gap: 8px;
            }

            .toolbar form,
            .toolbar a {
                width: 100%;
            }

            .toolbar input[type="month"] {
                width: 100%;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
                margin-top: 20px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-label {
                font-size: 10px;
            }

            .stat-number {
                font-size: 20px;
                margin-top: 8px;
            }

            .dashboard-card {
                padding: 16px;
                margin-top: 16px;
            }

            .card-header {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .card-header select {
                width: 100%;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .form-group {
                margin-bottom: 12px;
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                font-size: 14px;
                padding: 12px;
            }

            button, .btn {
                padding: 10px 16px;
                font-size: 13px;
            }

            button.btn-sync {
                padding: 8px 12px;
                font-size: 11px;
            }

            button.btn-danger {
                padding: 8px 12px;
                font-size: 11px;
                width: 100%;
            }

            /* Mobile Table - Compact layout */
            table {
                min-width: 100%;
            }

            th {
                padding: 10px 8px;
                font-size: 10px;
            }

            td {
                padding: 12px 8px;
                font-size: 11px;
            }

            /* Hide less important columns on mobile */
            th:nth-child(3),
            td:nth-child(3) {
                display: none;
            }

            /* Finance form submit button */
            .btn-gold[style*="width:100%"] {
                width: 100% !important;
                padding: 12px;
                font-size: 13px;
            }

            /* Expense form & table responsiveness */
            .finance-grid .dashboard-card {
                overflow-x: auto;
            }
        }

        /* ===== SMALL MOBILE BREAKPOINT (480px) ===== */
        @media (max-width: 480px) {
            header {
                padding: 10px 3%;
            }

            .brand {
                font-size: 18px;
                letter-spacing: 0px;
            }

            main {
                margin: 16px auto;
                padding: 0 8px;
            }

            h1 {
                font-size: 22px;
                margin-bottom: 6px;
            }

            .welcome {
                font-size: 12px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-top: 16px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-label {
                font-size: 9px;
            }

            .stat-number {
                font-size: 18px;
                margin-top: 6px;
            }

            .dashboard-card {
                padding: 12px;
                border-radius: 6px;
            }

            .dashboard-card h2 {
                font-size: 16px;
                margin-bottom: 12px;
            }

            .card-header h2 {
                font-size: 16px;
            }

            button, .btn {
                padding: 9px 14px;
                font-size: 12px;
                border-radius: 3px;
            }

            button.btn-sync,
            button.btn-danger {
                padding: 7px 10px;
                font-size: 10px;
            }

            input, select, textarea {
                font-size: 14px;
                padding: 10px;
                border-radius: 4px;
            }

            th {
                padding: 8px 6px;
                font-size: 9px;
            }

            td {
                padding: 10px 6px;
                font-size: 10px;
            }

            /* Show only essential columns on very small screens */
            th:nth-child(2),
            td:nth-child(2),
            th:nth-child(3),
            td:nth-child(3) {
                display: none;
            }

            .muted {
                font-size: 10px;
            }

            .status {
                padding: 4px 8px;
                font-size: 9px;
            }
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
        <button type="button" id="ownerMenuToggle" class="menu-toggle" aria-label="Buka menu navigasi" aria-controls="ownerDrawer" aria-expanded="false">☰</button>
    </div>
</header>

<div class="drawer-backdrop" id="ownerDrawerBackdrop"></div>

<aside class="owner-drawer" id="ownerDrawer" aria-hidden="true" aria-labelledby="ownerDrawerTitle">
    <div class="drawer-header">
        <h2 id="ownerDrawerTitle">Menu</h2>
        <button type="button" class="drawer-close" id="ownerDrawerClose" aria-label="Tutup menu">×</button>
    </div>
    <nav class="owner-nav" aria-label="Navigasi pemilik">
        <a href="{{ route('owner.dashboard') }}" class="owner-nav-link">
            <span>Dasbor Manajemen (Pesanan Masuk)</span>
            <span>›</span>
        </a>
        <a href="{{ route('owner.calendar.index') }}" class="owner-nav-link">
            <span>Manajemen Kalender</span>
            <span>›</span>
        </a>
        <a href="{{ route('owner.packages.index') }}" class="owner-nav-link">
            <span>Kelola Paket Fotografi</span>
            <span>›</span>
        </a>
        <a href="{{ route('owner.portfolios.index') }}" class="owner-nav-link">
            <span>Kelola Portofolio</span>
            <span>›</span>
        </a>
        <a href="{{ route('owner.finance.index') }}" class="owner-nav-link active">
            <span>Kelola Keuangan</span>
            <span>›</span>
        </a>
    </nav>
    <div class="drawer-footer">
        <form method="POST" action="{{ route('owner.logout') }}">
            @csrf
            <button type="submit" class="drawer-logout-button">
                <span>Logout</span>
                <span>›</span>
            </button>
        </form>
        <p class="muted">EVERMOMENT Photography Studio</p>
    </div>
</aside>

<main>
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="page-top">
        <div>
            <h1>Kelola Keuangan</h1>
            <p class="welcome">Rekap pembayaran Midtrans, sisa piutang booking, dan pengeluaran operasional.</p>
        </div>

        <div class="toolbar">
            <form method="GET" action="{{ route('owner.finance.index') }}">
                <input type="month" name="month" value="{{ $monthInput }}" onchange="this.form.submit()">
            </form>
            <a href="{{ route('owner.finance.export', ['month' => $monthInput]) }}" class="btn btn-gold">Export CSV</a>
        </div>
    </div>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-label">Omzet Masuk (Midtrans)</div>
            <div class="stat-number">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Piutang / Sisa Tagihan</div>
            <div class="stat-number">Rp {{ number_format($totalReceivables, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pengeluaran</div>
            <div class="stat-number">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card dark">
            <div class="stat-label">Laba Bersih</div>
            <div class="stat-number">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
        </div>
    </section>

    <section class="dashboard-card">
        <div class="card-header">
            <h2>Transaksi Pembayaran Midtrans</h2>
            <form method="GET" action="{{ route('owner.finance.index') }}">
                <input type="hidden" name="month" value="{{ $monthInput }}">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['pending', 'settlement', 'capture', 'expire', 'cancel', 'deny'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ strtoupper($st) }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>BOOKING / ORDER ID</th>
                        <th>PELANGGAN</th>
                        <th>METODE</th>
                        <th>NOMINAL</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        @php
                            $isPaid = in_array($payment->transaction_status, ['settlement', 'capture'], true);
                            $badgeClass = $isPaid ? 'paid' : ($payment->transaction_status === 'pending' ? 'pending' : 'failed');
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $payment->booking->booking_code ?? '-' }}</strong>
                                <div class="muted">{{ $payment->order_id }}</div>
                            </td>
                            <td>{{ $payment->booking->client_name ?? '-' }}</td>
                            <td>{{ strtoupper($payment->payment_method ?? '-') }}</td>
                            <td class="num"><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                            <td><span class="status {{ $badgeClass }}">{{ strtoupper($payment->transaction_status) }}</span></td>
                            <td>
                                @if ($payment->booking && $payment->transaction_status === 'pending')
                                    <form method="POST" action="{{ route('owner.bookings.sync_midtrans', $payment->booking) }}">
                                        @csrf
                                        <button type="submit" class="btn-sync">Sync Midtrans</button>
                                    </form>
                                @else
                                    <span class="muted">{{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;color:#888;padding:32px;">Belum ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $payments->links() }}</div>
    </section>

    <section class="finance-grid">
        <div class="dashboard-card" style="margin-top:0;">
            <h2 style="margin-bottom:16px;">Catat Pengeluaran</h2>
            <form method="POST" action="{{ route('owner.finance.expenses.store') }}">
                @csrf
                <div class="form-group">
                    <label>Judul Pengeluaran</label>
                    <input type="text" name="title" required placeholder="Contoh: Fee fotografer kedua">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" required>
                            <option value="crew">Kru</option>
                            <option value="transport">Transport</option>
                            <option value="printing">Cetak / Album</option>
                            <option value="gear">Sewa Alat</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="expense_date" required value="{{ now()->toDateString() }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Nominal (Rp)</label>
                    <input type="number" name="amount" required min="1" placeholder="500000">
                </div>
                <div class="form-group">
                    <label>Terkait Booking (Opsional)</label>
                    <select name="booking_id">
                        <option value="">-- Pengeluaran Umum --</option>
                        @foreach ($activeBookings as $b)
                            <option value="{{ $b->id }}">{{ $b->booking_code }} - {{ $b->client_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Catatan (Opsional)</label>
                    <textarea name="notes" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-gold" style="width:100%;">Simpan Pengeluaran</button>
            </form>
        </div>

        <div class="dashboard-card" style="margin-top:0;">
            <div class="card-header">
                <h2>Riwayat Pengeluaran</h2>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>TANGGAL</th>
                            <th>KETERANGAN</th>
                            <th>KATEGORI</th>
                            <th>NOMINAL</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td class="num">{{ $expense->expense_date->format('d/m/Y') }}</td>
                                <td>
                                    <strong>{{ $expense->title }}</strong>
                                    @if ($expense->booking)
                                        <div class="muted">{{ $expense->booking->booking_code }}</div>
                                    @endif
                                </td>
                                <td>{{ strtoupper($expense->category) }}</td>
                                <td class="num"><strong>Rp {{ number_format($expense->amount, 0, ',', '.') }}</strong></td>
                                <td>
                                    <form method="POST" action="{{ route('owner.finance.expenses.destroy', $expense) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;color:#888;padding:32px;">Belum ada pengeluaran pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $expenses->links() }}</div>
        </div>
    </section>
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
        if (event.key === 'Escape' && drawer.classList.contains('is-open')) closeMenu();
    });
});
</script>
</body>
</html>