
@extends('layouts.client')

@section('title', 'Pemesanan Sesi | EVERMOMENT')

@php
    $selectedPackage = $packages->firstWhere('id', (int) $selectedPackageId);

    $packageOptions = $packages->map(function ($package) {
        return [
            'id' => (int) $package->id,
            'name' => $package->name,
            'category' => $package->category,
            'badge' => $package->badge,
            'total_price' => (int) $package->total_price,
            'dp_amount' => (int) $package->dp_amount,
            'remaining_amount' => (int) $package->remaining_amount,
            'duration_minutes' => (int) $package->duration_minutes,
            'crew_count' => (int) $package->crew_count,
            'turnaround_days' => (int) $package->turnaround_days,
            'inclusions' => $package->inclusions ?? [],
        ];
    })->values();

    $oldEventDate = old('event_date');
    $initialMonth = $oldEventDate
        ? substr($oldEventDate, 0, 7)
        : now()->format('Y-m');
@endphp

@section('content')

<div class="mx-auto max-w-2xl flex flex-col gap-6 px-5 py-6 pb-10">

    {{-- HEADER PEMESANAN --}}
    <header class="sticky top-14 z-20 -mx-5 px-5 py-2 bg-surface border-b border-outline flex items-center justify-between gap-2">

        <div class="flex items-center gap-2">

            <a href="{{ route('home') }}"
               aria-label="Kembali ke beranda"
               class="inline-flex items-center justify-center w-10 h-10 bg-white rounded border border-outline hover:border-outline-gold">

                <span class="material-symbols-outlined">arrow_back</span>

            </a>

            <h1 class="font-headline text-headline-sm">
                Pemesanan Sesi
            </h1>

        </div>

        <span class="em-badge">
            Langkah 1 / 2
        </span>

    </header>


    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any())
        <div class="rounded border border-red-200 bg-red-50 p-4 text-sm text-red-700"
             role="alert">

            <p class="font-semibold">
                Periksa kembali data pemesanan Anda.
            </p>

            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- RINGKASAN PAKET --}}
    <article class="em-card em-card-gold bg-surface-container p-4 flex flex-col gap-3">

        <header class="flex items-center justify-between gap-2">

            <span class="em-badge">
                Paket Dipilih
            </span>

            <a href="{{ route('packages.index') }}"
               class="text-label-sm underline hover:text-gold-deep">
                Ubah Paket
            </a>

        </header>

        @if ($selectedPackage)

            <div class="flex flex-col gap-2">

                <div class="flex flex-wrap items-center gap-2">

                    @if ($selectedPackage->badge)
                        <span class="em-badge">
                            {{ $selectedPackage->badge }}
                        </span>
                    @endif

                    <span class="text-label-sm em-muted">
                        {{ ucfirst($selectedPackage->category) }}
                    </span>

                </div>

                <h2 id="selected-package-name"
                    class="font-headline text-headline-sm">

                    {{ $selectedPackage->name }}

                </h2>

                <p id="selected-package-service"
                   class="text-body-sm em-muted">

                    {{ $selectedPackage->duration_minutes }} Menit Sesi
                    · {{ $selectedPackage->crew_count }} Kru
                    · Selesai {{ $selectedPackage->turnaround_days }} Hari Kerja

                </p>

                <ul id="selected-package-inclusions"
                    class="flex flex-col gap-2 pt-1">

                    @forelse ($selectedPackage->inclusions ?? [] as $inclusion)

                        <li class="flex items-start gap-2">

                            <span class="material-symbols-outlined text-base text-gold-deep">
                                check
                            </span>

                            <span class="text-body-sm em-muted">
                                {{ $inclusion }}
                            </span>

                        </li>

                    @empty

                        <li class="text-body-sm em-muted">
                            Informasi fasilitas belum tersedia.
                        </li>

                    @endforelse

                </ul>

                <div class="border-t border-outline pt-3 flex flex-col gap-2">

                    <div class="flex items-center justify-between gap-2">

                        <span class="text-body-sm em-muted">
                            Total Harga
                        </span>

                        <span id="selected-package-price"
                              class="font-mono text-mono-md font-semibold">

                            Rp {{ number_format($selectedPackage->total_price, 0, ',', '.') }}

                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-2">

                        <span class="text-body-sm em-muted">
                            DP 50%
                        </span>

                        <span id="selected-package-dp"
                              class="font-mono text-mono-md font-semibold text-gold-deep">

                            Rp {{ number_format($selectedPackage->dp_amount, 0, ',', '.') }}

                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-2">

                        <span class="text-body-sm em-muted">
                            Sisa Pelunasan
                        </span>

                        <span id="selected-package-remaining"
                              class="font-mono text-mono-md">

                            Rp {{ number_format($selectedPackage->remaining_amount, 0, ',', '.') }}

                        </span>

                    </div>

                </div>

            </div>

        @else

            <p class="text-body-sm em-muted">
                Belum ada paket aktif. Silakan tambahkan paket melalui
                pengelolaan studio sebelum menerima pemesanan.
            </p>

        @endif

    </article>


    {{-- FORM PEMESANAN --}}
    <form id="booking-form"
          action="{{ route('bookings.store') }}"
          method="POST"
          class="flex flex-col gap-5">

        @csrf

        <div class="flex flex-col gap-1">

            <h2 class="font-headline text-headline-lg-mobile">
                Data Klien & Acara
            </h2>

            <p class="text-body-sm em-muted">
                Kolom bertanda <span class="text-gold-deep">*</span>
                wajib diisi untuk mengajukan pemesanan.
            </p>

        </div>


        {{-- NAMA KLIEN --}}
        <label class="flex flex-col gap-2">

            <span class="text-label-lg">
                Nama Lengkap Klien
                <span class="text-gold-deep">*</span>
            </span>

            <input
                type="text"
                name="client_name"
                value="{{ old('client_name') }}"
                maxlength="150"
                required
                autocomplete="name"
                placeholder="Contoh: Nadya Larasati"
                class="em-field @error('client_name') border-red-500 @enderror"
            >

            @error('client_name')
                <span class="text-body-sm text-red-600">{{ $message }}</span>
            @enderror

        </label>


        {{-- WHATSAPP --}}
        <label class="flex flex-col gap-2">

            <span class="text-label-lg">
                Nomor WhatsApp Aktif
                <span class="text-gold-deep">*</span>
            </span>

            <div class="relative">

                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gold-deep">
                    chat
                </span>

                <input
                    type="tel"
                    name="whatsapp"
                    value="{{ old('whatsapp') }}"
                    maxlength="30"
                    inputmode="tel"
                    required
                    autocomplete="tel"
                    placeholder="0812-3456-7890"
                    class="em-field !pl-11 @error('whatsapp') border-red-500 @enderror"
                >

            </div>

            <span class="text-body-sm em-muted">
                Konfirmasi pemesanan akan menggunakan nomor WhatsApp ini.
            </span>

            @error('whatsapp')
                <span class="text-body-sm text-red-600">{{ $message }}</span>
            @enderror

        </label>


        {{-- EMAIL --}}
        <label class="flex flex-col gap-2">

            <span class="text-label-lg">
                Alamat Email
                <span class="text-gold-deep">*</span>
            </span>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                maxlength="150"
                required
                autocomplete="email"
                placeholder="nama@email.com"
                class="em-field @error('email') border-red-500 @enderror"
            >

            @error('email')
                <span class="text-body-sm text-red-600">{{ $message }}</span>
            @enderror

        </label>


        {{-- PILIH PAKET --}}
        <label class="flex flex-col gap-2">

            <span class="text-label-lg">
                Paket Fotografi
                <span class="text-gold-deep">*</span>
            </span>

            <select
                id="package-select"
                name="package_id"
                required
                class="em-field @error('package_id') border-red-500 @enderror"
                @disabled($packages->isEmpty())
            >

                @forelse ($packages as $package)

                    <option
                        value="{{ $package->id }}"
                        @selected((int) old('package_id', $selectedPackageId) === (int) $package->id)
                    >

                        {{ $package->name }}
                        · Rp {{ number_format($package->total_price, 0, ',', '.') }}

                    </option>

                @empty

                    <option value="">
                        Belum ada paket aktif
                    </option>

                @endforelse

            </select>

            @error('package_id')
                <span class="text-body-sm text-red-600">{{ $message }}</span>
            @enderror

        </label>


        {{-- KALENDER TANGGAL ACARA --}}
            <section
                id="booking-calendar"
                data-calendar-url="{{ route('booking.slots') }}"
                data-today="{{ now()->toDateString() }}"
                data-initial-month="{{ $initialMonth }}"
                data-packages="{{ json_encode($packageOptions) }}"
                class="flex flex-col gap-3"
            >

            <div class="flex items-center justify-between gap-2">

                <span class="text-label-lg">
                    Tanggal Acara
                    <span class="text-gold-deep">*</span>
                </span>

                <span class="text-body-sm em-muted">
                    Pilih tanggal tersedia
                </span>

            </div>

            <input
                id="event-date"
                type="hidden"
                name="event_date"
                value="{{ old('event_date') }}"
            >

            <div class="bg-white rounded-md border border-outline-gold p-4 flex flex-col gap-4">

                {{-- NAVIGASI BULAN --}}
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-outline">

                    <button
                        id="cal-prev-btn"
                        type="button"
                        aria-label="Bulan sebelumnya"
                        class="inline-flex items-center justify-center w-10 h-10 rounded border border-outline hover:border-outline-gold"
                    >

                        <span class="material-symbols-outlined">
                            chevron_left
                        </span>

                    </button>

                    <span
                        id="cal-month-label"
                        class="font-headline text-headline-sm"
                    >
                        Memuat kalender...
                    </span>

                    <button
                        id="cal-next-btn"
                        type="button"
                        aria-label="Bulan berikutnya"
                        class="inline-flex items-center justify-center w-10 h-10 rounded border border-outline hover:border-outline-gold"
                    >

                        <span class="material-symbols-outlined">
                            chevron_right
                        </span>

                    </button>

                </div>


                {{-- HEADER HARI --}}
                <div class="grid grid-cols-7 gap-1 text-center">

                    @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)

                        <span class="text-label-sm em-muted">
                            {{ $day }}
                        </span>

                    @endforeach

                </div>


                {{-- GRID TANGGAL --}}
                <div
                    id="cal-grid"
                    class="grid grid-cols-7 gap-1"
                    role="grid"
                    aria-label="Kalender ketersediaan tanggal acara"
                >

                    <span class="col-span-7 py-6 text-center text-body-sm em-muted">
                        Memuat ketersediaan tanggal...
                    </span>

                </div>


                {{-- LEGENDA --}}
                <div class="pt-3 border-t border-outline grid grid-cols-2 gap-3">

                    <div class="flex items-center gap-2">

                        <span class="w-3 h-3 rounded-sm border border-outline bg-white"></span>

                        <span class="text-body-sm em-muted">
                            Tersedia
                        </span>

                    </div>

                    <div class="flex items-center gap-2">

                        <span class="w-3 h-3 rounded-sm bg-primary"></span>

                        <span class="text-body-sm em-muted">
                            Dipilih
                        </span>

                    </div>

                    <div class="flex items-center gap-2">

                        <span class="w-3 h-3 rounded-sm bg-surface-container-high"></span>

                        <span class="text-body-sm em-muted">
                            Penuh
                        </span>

                    </div>

                    <div class="flex items-center gap-2">

                        <span class="w-3 h-3 rounded-sm border border-outline bg-surface-container"></span>

                        <span class="text-body-sm em-muted">
                            Ditutup / Lewat
                        </span>

                    </div>

                </div>

            </div>


            {{-- FEEDBACK KALENDER --}}
            <div
                id="cal-feedback-banner"
                role="status"
                aria-live="polite"
                class="rounded-sm px-3 py-3 bg-gold-tint text-on-gold-tint flex items-start gap-2"
            >

                <span
                    id="cal-feedback-icon"
                    class="material-symbols-outlined text-lg"
                >
                    info
                </span>

                <span
                    id="cal-feedback-text"
                    class="text-body-sm"
                >
                    Pilih tanggal yang tersedia untuk melihat jadwal acara.
                </span>

            </div>

            @error('event_date')
                <span class="text-body-sm text-red-600">{{ $message }}</span>
            @enderror

            <span
                id="err-event-date"
                class="hidden text-body-sm text-red-600"
                role="alert"
            >
                Silakan pilih tanggal acara yang tersedia.
            </span>

        </section>


        {{-- LOKASI ACARA --}}
        <label class="flex flex-col gap-2">

            <span class="text-label-lg">
                Lokasi / Venue Acara
                <span class="text-gold-deep">*</span>
            </span>

            <div class="relative">

                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gold-deep">
                    location_on
                </span>

                <input
                    type="text"
                    name="event_location"
                    value="{{ old('event_location') }}"
                    maxlength="255"
                    required
                    placeholder="Contoh: Tebing Uluwatu, Bali"
                    class="em-field !pl-11 @error('event_location') border-red-500 @enderror"
                >

            </div>

            <span class="text-body-sm em-muted">
                Cantumkan nama gedung, hotel, atau area lokasi acara.
            </span>

            @error('event_location')
                <span class="text-body-sm text-red-600">{{ $message }}</span>
            @enderror

        </label>


        {{-- CATATAN KONSEP --}}
        <label class="flex flex-col gap-2">

            <span class="text-label-lg">
                Catatan Konsep
                <span class="text-body-sm em-muted">(Opsional)</span>
            </span>

            <textarea
                name="concept_notes"
                rows="4"
                maxlength="5000"
                placeholder="Ceritakan preferensi warna, suasana, referensi fotografi, atau konsep yang diinginkan..."
                class="em-field !h-auto resize-y"
            >{{ old('concept_notes') }}</textarea>

            @error('concept_notes')
                <span class="text-body-sm text-red-600">{{ $message }}</span>
            @enderror

        </label>


        {{-- KETENTUAN DP --}}
        <article class="em-card em-card-gold bg-surface-container p-4 flex items-start gap-3">

            <span class="material-symbols-outlined text-gold-deep">
                info
            </span>

            <div class="flex flex-col gap-1">

                <h3 class="text-label-lg">
                    Ketentuan Pembayaran DP 50%
                </h3>

                <p class="text-body-sm em-muted">
                    Untuk mengunci tanggal acara, klien wajib membayar
                    uang muka sebesar 50% dari total harga paket.
                    Sisa pembayaran sebesar 50% dapat dilunasi
                    sesuai ketentuan studio.
                </p>

                <p class="text-body-sm font-medium">
                    Pembayaran DP dilakukan melalui halaman pembayaran
                    setelah formulir pemesanan berhasil disimpan.
                </p>

            </div>

        </article>


        {{-- TOMBOL KIRIM --}}
        <div class="flex flex-col gap-3 pt-2">

            <button
                id="booking-submit"
                type="submit"
                class="em-btn"
                @disabled($packages->isEmpty())
            >

                Kirim Pemesanan & Bayar DP 50%

                <span class="material-symbols-outlined">
                    arrow_forward
                </span>

            </button>

            <p class="text-center text-body-sm em-muted">
                Pastikan seluruh informasi pemesanan sudah benar.
            </p>

        </div>

    </form>

</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. DATA PAKET DARI DATABASE
    // =====================================

    const calendarElement = document.getElementById('booking-calendar');

    const packages = JSON.parse(
        calendarElement?.dataset.packages || '[]'
    );

    const packageSelect = document.getElementById('package-select');

    const packageName = document.getElementById('selected-package-name');
    const packageService = document.getElementById('selected-package-service');
    const packageInclusions = document.getElementById('selected-package-inclusions');

    const packagePrice = document.getElementById('selected-package-price');
    const packageDp = document.getElementById('selected-package-dp');
    const packageRemaining = document.getElementById('selected-package-remaining');

    const rupiah = new Intl.NumberFormat('id-ID');

    function formatRupiah(value) {
        return 'Rp ' + rupiah.format(Number(value || 0));
    }

    function formatDuration(minutes) {
        const hours = Math.floor(minutes / 60);
        const remainder = minutes % 60;

        if (hours && remainder) {
            return hours + ' Jam ' + remainder + ' Menit';
        }

        if (hours) {
            return hours + ' Jam';
        }

        return minutes + ' Menit';
    }

    function updatePackageSummary() {

        if (!packageSelect) return;

        const selected = packages.find(function (item) {
            return String(item.id) === packageSelect.value;
        });

        if (!selected) return;

        if (packageName) {
            packageName.textContent = selected.name;
        }

        if (packageService) {
            packageService.textContent =
                formatDuration(selected.duration_minutes) +
                ' Sesi · ' +
                selected.crew_count +
                ' Kru · Selesai ' +
                selected.turnaround_days +
                ' Hari Kerja';
        }

        if (packagePrice) {
            packagePrice.textContent = formatRupiah(selected.total_price);
        }

        if (packageDp) {
            packageDp.textContent = formatRupiah(selected.dp_amount);
        }

        if (packageRemaining) {
            packageRemaining.textContent = formatRupiah(selected.remaining_amount);
        }

        if (packageInclusions) {

            packageInclusions.replaceChildren();

            if (selected.inclusions && selected.inclusions.length) {

                selected.inclusions.forEach(function (item) {

                    const li = document.createElement('li');
                    li.className = 'flex items-start gap-2';

                    const icon = document.createElement('span');
                    icon.className = 'material-symbols-outlined text-base text-gold-deep';
                    icon.textContent = 'check';

                    const text = document.createElement('span');
                    text.className = 'text-body-sm em-muted';
                    text.textContent = item;

                    li.append(icon, text);
                    packageInclusions.appendChild(li);

                });

            } else {

                const li = document.createElement('li');
                li.className = 'text-body-sm em-muted';
                li.textContent = 'Informasi fasilitas belum tersedia.';

                packageInclusions.appendChild(li);

            }

        }

    }

    if (packageSelect) {
        packageSelect.addEventListener('change', updatePackageSummary);
    }


    // =====================================
    // 2. KONFIGURASI KALENDER
    // =====================================

    const calendar = document.getElementById('booking-calendar');

    if (!calendar) return;

    const calendarUrl = calendar.dataset.calendarUrl;
    const today = calendar.dataset.today;
    const todayMonth = today.substring(0, 7);

    const dateInput = document.getElementById('event-date');

    const calendarGrid = document.getElementById('cal-grid');
    const monthLabel = document.getElementById('cal-month-label');

    const previousButton = document.getElementById('cal-prev-btn');
    const nextButton = document.getElementById('cal-next-btn');

    const feedbackBanner = document.getElementById('cal-feedback-banner');
    const feedbackText = document.getElementById('cal-feedback-text');
    const feedbackIcon = document.getElementById('cal-feedback-icon');

    const dateError = document.getElementById('err-event-date');

    const monthNames = [
        'Januari', 'Februari', 'Maret',
        'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September',
        'Oktober', 'November', 'Desember'
    ];

    let selectedDate = dateInput.value || '';

    if (selectedDate && selectedDate < today) {
        selectedDate = '';
        dateInput.value = '';
    }

    let currentMonth = selectedDate
        ? selectedDate.substring(0, 7)
        : calendar.dataset.initialMonth;

    if (currentMonth < todayMonth) {
        currentMonth = todayMonth;
    }

    let requestNumber = 0;


    // =====================================
    // 3. FUNGSI FEEDBACK KALENDER
    // =====================================

    function showFeedback(type, message) {

        feedbackText.textContent = message;

        feedbackBanner.className =
            'rounded-sm px-3 py-3 flex items-start gap-2';

        if (type === 'success') {

            feedbackBanner.classList.add(
                'bg-status-confirmed-bg',
                'text-status-confirmed-text'
            );

            feedbackIcon.textContent = 'check_circle';

        } else if (type === 'warning') {

            feedbackBanner.classList.add(
                'bg-status-pending-bg',
                'text-status-pending-text'
            );

            feedbackIcon.textContent = 'info';

        } else {

            feedbackBanner.classList.add(
                'bg-gold-tint',
                'text-on-gold-tint'
            );

            feedbackIcon.textContent = 'info';

        }

    }


    // =====================================
    // 4. FORMAT TANGGAL
    // =====================================

    function formatDate(isoDate) {

        const parts = isoDate.split('-').map(Number);

        const date = new Date(
            parts[0],
            parts[1] - 1,
            parts[2]
        );

        return date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

    }


    // =====================================
    // 5. NAVIGASI BULAN
    // =====================================

    function updateMonthNavigation() {

        previousButton.disabled = currentMonth <= todayMonth;

        previousButton.classList.toggle(
            'opacity-40',
            previousButton.disabled
        );

    }

    function changeMonth(offset) {

        const parts = currentMonth.split('-').map(Number);

        const date = new Date(
            parts[0],
            parts[1] - 1 + offset,
            1
        );

        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');

        const newMonth = year + '-' + month;

        if (newMonth < todayMonth) return;

        currentMonth = newMonth;

        renderCalendar();

    }

    previousButton.addEventListener('click', function () {
        changeMonth(-1);
    });

    nextButton.addEventListener('click', function () {
        changeMonth(1);
    });


    // =====================================
    // 6. RENDER KALENDER DARI DATABASE
    // =====================================

    async function renderCalendar() {

        const currentRequest = ++requestNumber;

        const parts = currentMonth.split('-').map(Number);

        monthLabel.textContent =
            monthNames[parts[1] - 1] + ' ' + parts[0];

        updateMonthNavigation();

        calendarGrid.replaceChildren();

        const loading = document.createElement('span');

        loading.className =
            'col-span-7 py-6 text-center text-body-sm em-muted';

        loading.textContent = 'Memuat ketersediaan tanggal...';

        calendarGrid.appendChild(loading);

        try {

            const url = new URL(calendarUrl, window.location.origin);

            url.searchParams.set('month', currentMonth);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data kalender.');
            }

            const result = await response.json();

            if (currentRequest !== requestNumber) return;

            calendarGrid.replaceChildren();

            // Jarak tanggal sebelum hari pertama bulan
            for (let i = 0; i < result.first_weekday; i++) {

                const blank = document.createElement('span');

                blank.setAttribute('aria-hidden', 'true');

                calendarGrid.appendChild(blank);

            }

            // Periksa tanggal terpilih
            const selectedDay = result.days.find(function (day) {
                return day.date === selectedDate;
            });

            if (selectedDay && selectedDay.state !== 'available') {

                selectedDate = '';
                dateInput.value = '';

                showFeedback(
                    'warning',
                    'Tanggal yang sebelumnya dipilih sudah tidak tersedia. Silakan pilih tanggal lain.'
                );

            }

            // Render setiap tanggal
            result.days.forEach(function (day) {

                const button = document.createElement('button');

                button.type = 'button';
                button.textContent = day.day;

                const available = day.state === 'available';
                const selected = day.date === selectedDate && available;

                button.className =
                    'min-h-[40px] rounded-sm border font-mono text-mono-md ' +
                    'tabular-nums flex items-center justify-center transition-colors';

                button.setAttribute('role', 'gridcell');

                const stateLabels = {
                    available: 'Tersedia',
                    full: 'Penuh',
                    closed: 'Ditutup',
                    past: 'Sudah lewat'
                };

                button.setAttribute(
                    'aria-label',
                    formatDate(day.date) + ' - ' + stateLabels[day.state]
                );

                if (selected) {

                    button.classList.add(
                        'bg-primary',
                        'text-champagne-gold',
                        'border-outline-gold'
                    );

                    button.setAttribute('aria-pressed', 'true');

                } else if (available) {

                    button.classList.add(
                        'bg-white',
                        'text-on-surface',
                        'border-outline',
                        'hover:border-outline-gold'
                    );

                    button.setAttribute('aria-pressed', 'false');

                } else if (day.state === 'full') {

                    button.classList.add(
                        'bg-surface-container-high',
                        'text-on-surface-muted',
                        'border-outline',
                        'line-through',
                        'cursor-not-allowed'
                    );

                    button.disabled = true;

                } else {

                    button.classList.add(
                        'bg-surface-container',
                        'text-on-surface-muted',
                        'border-outline',
                        'cursor-not-allowed'
                    );

                    button.disabled = true;

                }

                if (available) {

                    button.addEventListener('click', function () {

                        selectedDate = day.date;
                        dateInput.value = day.date;

                        if (dateError) {
                            dateError.classList.add('hidden');
                        }

                        showFeedback(
                            'success',
                            'Jadwal ' + formatDate(day.date) +
                            ' tersedia. Sisa slot: ' + day.remaining +
                            '. Silakan lanjutkan pemesanan.'
                        );

                        renderCalendar();

                    });

                }

                calendarGrid.appendChild(button);

            });

            if (!selectedDate) {

                showFeedback(
                    'info',
                    'Pilih tanggal yang tersedia untuk melanjutkan pemesanan.'
                );

            } else if (selectedDay && selectedDay.state === 'available') {

                showFeedback(
                    'success',
                    'Jadwal ' + formatDate(selectedDate) +
                    ' tersedia. Silakan lanjutkan pemesanan.'
                );

            }

        } catch (error) {

            if (currentRequest !== requestNumber) return;

            calendarGrid.replaceChildren();

            const errorMessage = document.createElement('span');

            errorMessage.className =
                'col-span-7 py-6 text-center text-body-sm text-red-600';

            errorMessage.textContent =
                'Kalender gagal dimuat. Silakan muat ulang halaman.';

            calendarGrid.appendChild(errorMessage);

            showFeedback(
                'warning',
                'Tidak dapat mengambil data ketersediaan tanggal dari server.'
            );

        }

    }


    // =====================================
    // 7. VALIDASI SEBELUM SUBMIT
    // =====================================

    const bookingForm = document.getElementById('booking-form');

    bookingForm.addEventListener('submit', function (event) {

        if (!dateInput.value) {

            event.preventDefault();

            dateError.classList.remove('hidden');

            showFeedback(
                'warning',
                'Silakan pilih tanggal acara yang tersedia terlebih dahulu.'
            );

            calendar.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;

        }

        if (!packageSelect || !packageSelect.value) {

            event.preventDefault();

            packageSelect.focus();

            return;

        }

        const submitButton = document.getElementById('booking-submit');

        submitButton.disabled = true;

        submitButton.classList.add('opacity-60');

        submitButton.textContent = 'Memproses pemesanan...';

    });


    // =====================================
    // 8. JALANKAN SAAT HALAMAN DIBUKA
    // =====================================

    updatePackageSummary();

    renderCalendar();

});
</script>
@endpush
