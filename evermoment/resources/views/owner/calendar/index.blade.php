
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Manajemen Kalender | EVERMOMENT</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #FAF9F6;
            color: #171717;
            font-family: 'Poppins', sans-serif;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 5%;
            background: white;
            border-bottom: 1px solid #E3E2E0;
        }

        .brand, h1, h2 {
            font-family: 'Playfair Display', serif;
        }

        .brand {
            font-size: 25px;
            letter-spacing: 2px;
        }

        .back {
            color: #555;
            text-decoration: none;
            font-size: 13px;
        }

        main {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 24px;
        }

        h1 { margin: 0; font-size: 32px; }

        .intro {
            margin: 8px 0 24px;
            color: #777;
            font-size: 13px;
        }

        .panel {
            background: white;
            border: 1px solid #E3E2E0;
            border-radius: 9px;
            padding: 24px;
        }

        .notice {
            padding: 13px 15px;
            margin-bottom: 16px;
            border-radius: 5px;
            font-size: 12px;
        }

        .success {
            background: #E4F3E8;
            color: #23643B;
        }

        .error {
            background: #FFEDEA;
            color: #910809;
        }

        .calendar-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .calendar-head h2 {
            margin: 0;
            font-size: 23px;
        }

        .month-nav {
            display: flex;
            gap: 8px;
        }

        .month-nav a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            border: 1px solid #E3E2E0;
            border-radius: 5px;
            color: #222;
            text-decoration: none;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }

        .weekday {
            text-align: center;
            padding: 8px 2px;
            color: #888;
            font-size: 11px;
        }

        .day {
            min-height: 112px;
            padding: 9px;
            border: 1px solid #E3E2E0;
            border-radius: 7px;
            display: flex;
            flex-direction: column;
            gap: 7px;
            background: white;
        }

        .day.empty {
            border-color: transparent;
            background: transparent;
        }

        .day-number {
            font-size: 13px;
            font-weight: 600;
        }

        .state {
            font-size: 10px;
            font-weight: 500;
        }

        .available {
            border-color: #A8D5B5;
            background: #F4FBF5;
        }

        .available .state { color: #23643B; }

        .full {
            border-color: #E6C58B;
            background: #FFFAF0;
        }

        .full .state { color: #8A5A00; }

        .closed { background: #F7F7F6; }

        .closed .state, .past .state { color: #999; }

        .past {
            opacity: .55;
            background: #F7F7F6;
        }

        .day form { margin-top: auto; }

        .day button {
            width: 100%;
            border: 0;
            border-radius: 4px;
            padding: 7px 5px;
            cursor: pointer;
            font: 500 10px 'Poppins', sans-serif;
        }

        .btn-open {
            background: #111;
            color: white;
        }

        .btn-close {
            background: white;
            color: #8A3030;
            border: 1px solid #E7CACA !important;
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 20px;
            color: #777;
            font-size: 11px;
        }

        .legend span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }

        .dot-green { background: #4D9B61; }
        .dot-gold { background: #C5A059; }
        .dot-gray { background: #B8B8B8; }

        .hint {
            margin-top: 18px;
            padding: 13px 15px;
            background: #F8F5ED;
            border: 1px solid #E8DFC9;
            border-radius: 6px;
            color: #6F5B32;
            font-size: 11px;
            line-height: 1.6;
        }

        @media(max-width:650px) {
            header { padding: 15px 4%; }
            .brand { font-size: 19px; }
            main { margin: 25px auto; padding: 0 12px; }
            .panel { padding: 12px; }
            .day { min-height: 94px; padding: 6px 4px; gap: 5px; }
            .day-number { font-size: 11px; }
            .state { font-size: 8px; }
            .day button { font-size: 8px; padding: 6px 2px; }
            .weekday { font-size: 9px; }
            .calendar-head h2 { font-size: 19px; }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">EVERMOMENT</div>

    <a class="back" href="{{ route('owner.dashboard') }}">
        ‹ Kembali ke Dashboard
    </a>
</header>

<main>

    <h1>Manajemen Kalender</h1>

    <p class="intro">
        Buka atau tutup tanggal pemotretan.
        Setiap tanggal yang dibuka memiliki maksimal 2 slot pemesanan.
    </p>

    @if (session('success'))
        <div class="notice success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="notice error">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="panel">

        <div class="calendar-head">

            <h2>{{ $start->translatedFormat('F Y') }}</h2>

            <div class="month-nav">

                <a href="{{ route('owner.calendar.index', ['month' => $previousMonth]) }}">
                    ‹
                </a>

                <a href="{{ route('owner.calendar.index', ['month' => now()->format('Y-m')]) }}">
                    Hari ini
                </a>

                <a href="{{ route('owner.calendar.index', ['month' => $nextMonth]) }}">
                    ›
                </a>

            </div>
        </div>

        <div class="calendar-grid">

            @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $weekday)
                <div class="weekday">{{ $weekday }}</div>
            @endforeach

            @for ($blank = 0; $blank < $start->dayOfWeek; $blank++)
                <div class="day empty"></div>
            @endfor

            @for ($day = 1; $day <= $start->daysInMonth; $day++)

                @php
                    $date = $start->setDay($day);
                    $isoDate = $date->toDateString();

                    $slot = $slots->get($isoDate);

                    $isPast = $date->lt(now()->startOfDay());

                    $status = $isPast
                        ? 'past'
                        : ($slot?->status ?? 'closed');

                    $booked = (int) ($slot?->booked_slots ?? 0);

                    $remaining = max(
                        0,
                        (int) ($slot?->total_slots ?? 2) - $booked
                    );
                @endphp

                <div class="day {{ $status }}">

                    <span class="day-number">
                        {{ $day }}
                    </span>

                    @if ($isPast)

                        <span class="state">
                            Tanggal lewat
                        </span>

                    @elseif ($status === 'available')

                        <span class="state">
                            Tersedia · {{ $remaining }}/2 slot
                        </span>

                        @if ($booked === 0)

                            <form
                                method="POST"
                                action="{{ route('owner.calendar.close', $slot) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <input
                                    type="hidden"
                                    name="month"
                                    value="{{ $month }}"
                                >

                                <button class="btn-close" type="submit">
                                    Tutup tanggal
                                </button>
                            </form>

                        @endif

                    @elseif ($status === 'full')

                        <span class="state">
                            Penuh · 2/2 slot
                        </span>

                    @else

                        <span class="state">
                            Ditutup
                        </span>

                        <form
                            method="POST"
                            action="{{ route('owner.calendar.open') }}"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="event_date"
                                value="{{ $isoDate }}"
                            >

                            <input
                                type="hidden"
                                name="month"
                                value="{{ $month }}"
                            >

                            <button class="btn-open" type="submit">
                                Buka tanggal
                            </button>
                        </form>

                    @endif

                </div>

            @endfor

        </div>

        <div class="legend">

            <span>
                <i class="dot dot-green"></i>
                Tersedia
            </span>

            <span>
                <i class="dot dot-gold"></i>
                Penuh
            </span>

            <span>
                <i class="dot dot-gray"></i>
                Ditutup
            </span>

        </div>

        <div class="hint">
            Tanggal yang dibuka otomatis memiliki kapasitas 2 slot.
            Slot akan terisi otomatis saat pelanggan melakukan pemesanan.
            Tanggal dengan booking aktif tidak dapat ditutup.
        </div>

    </section>

</main>

</body>
</html>
