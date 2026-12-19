
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Evermoment | Photography Studio</title>

    <meta name="description"
        content="Evermoment Photography Studio. Mengabadikan setiap momen berharga dalam cerita visual yang abadi.">

    <style>
        :root {
            --background: #FAF9F6;
            --surface: #FFFFFF;
            --black: #171717;
            --gold: #C5A059;
            --muted: #77736C;
            --border: #E9E5DD;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--background);
            color: var(--black);
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            cursor: pointer;
            font: inherit;
        }

        .container {
            width: min(1160px, 90%);
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(250,249,246,.96);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }

        .nav-inner {
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-family: Georgia, serif;
            font-size: 25px;
            letter-spacing: 2px;
            font-weight: bold;
        }

        .logo span {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
            font-size: 13px;
        }

        .nav-links a:hover {
            color: var(--gold);
        }

        .nav-book {
            background: var(--black);
            color: white;
            padding: 11px 20px;
            border-radius: 3px;
        }

        .menu-toggle {
            display: none;
            border: 0;
            background: none;
            font-size: 25px;
        }

        /* HERO */

        .hero {
            padding: 75px 0 85px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
            align-items: center;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: clamp(40px, 5vw, 67px);
            font-weight: normal;
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .hero h1 em {
            color: var(--gold);
            font-weight: normal;
        }

        .hero-description {
            color: var(--muted);
            max-width: 420px;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            font-size: 12px;
            letter-spacing: 1px;
            transition: .2s;
        }

        .btn-dark {
            background: var(--black);
            color: white;
        }

        .btn-dark:hover {
            background: var(--gold);
        }

        .btn-outline {
            border: 1px solid var(--gold);
        }

        .hero-image {
            height: 490px;
            overflow: hidden;
            background: #E8E1D5;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* SECTION */

        .section {
            padding: 80px 0;
        }

        .section-heading {
            margin-bottom: 35px;
        }

        .section-heading h2 {
            font-family: Georgia, serif;
            font-size: 40px;
            font-weight: normal;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 8px;
        }

        .center {
            text-align: center;
        }

        /* PORTFOLIO */

        .filter-list {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .filter-btn {
            padding: 9px 20px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--muted);
            border-radius: 30px;
            font-size: 12px;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--black);
            color: white;
            border-color: var(--black);
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .portfolio-card {
            background: var(--surface);
            overflow: hidden;
            transition: .25s;
        }

        .portfolio-card.hidden {
            display: none;
        }

        .portfolio-image {
            height: 350px;
            overflow: hidden;
            background: #E8E1D5;
        }

        .portfolio-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .5s;
        }

        .portfolio-card:hover img {
            transform: scale(1.05);
        }

        .portfolio-info {
            padding: 20px;
        }

        .portfolio-category {
            color: var(--gold);
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .portfolio-info h3 {
            font-family: Georgia, serif;
            font-size: 22px;
            font-weight: normal;
            margin: 7px 0;
        }

        .portfolio-location {
            color: var(--muted);
            font-size: 12px;
        }

        .empty-message {
            grid-column: 1 / -1;
            text-align: center;
            color: var(--muted);
            padding: 40px;
        }

        /* PACKAGES */

        .packages-section {
            background: #F1EEE8;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .package-card {
            background: white;
            border: 1px solid var(--border);
            padding: 30px;
            position: relative;
        }

        .package-card.featured {
            border: 1px solid var(--gold);
        }

        .package-badge {
            display: inline-block;
            background: var(--gold);
            color: white;
            padding: 5px 12px;
            font-size: 10px;
            margin-bottom: 15px;
        }

        .package-card h3 {
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: normal;
        }

        .package-price {
            font-size: 25px;
            font-weight: bold;
            margin: 15px 0 5px;
        }

        .package-dp {
            font-size: 12px;
            color: var(--gold);
            margin-bottom: 20px;
        }

        .package-details {
            border-top: 1px solid var(--border);
            padding-top: 15px;
            color: var(--muted);
            font-size: 12px;
        }

        .package-details p {
            margin-bottom: 8px;
        }

        .inclusions {
            list-style: none;
            margin: 20px 0;
            font-size: 13px;
        }

        .inclusions li {
            padding: 7px 0;
            border-bottom: 1px solid #F2F0EC;
        }

        .inclusions li::before {
            content: "✓";
            color: var(--gold);
            margin-right: 9px;
        }

        .package-button {
            display: block;
            text-align: center;
            padding: 13px;
            background: var(--black);
            color: white;
            font-size: 12px;
        }

        /* FOOTER */

        footer {
            background: var(--black);
            color: white;
            padding: 45px 0;
            text-align: center;
        }

        footer .logo {
            margin-bottom: 12px;
        }

        footer p {
            color: #B9B5AD;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .nav-inner {
                min-height: 60px;
            }

            .logo {
                font-size: 21px;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 60px;
                left: 0;
                right: 0;
                background: var(--background);
                padding: 25px 5%;
                flex-direction: column;
                align-items: flex-start;
                border-bottom: 1px solid var(--border);
            }

            .nav-links.open {
                display: flex;
            }

            .hero {
                padding: 45px 0;
            }

            .hero-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .hero h1 {
                font-size: 43px;
            }

            .hero-image {
                height: 380px;
            }

            .section {
                padding: 55px 0;
            }

            .section-heading h2 {
                font-size: 32px;
            }

            .portfolio-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .portfolio-image {
                height: 230px;
            }

            .portfolio-info {
                padding: 12px;
            }

            .portfolio-info h3 {
                font-size: 17px;
            }

            .package-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 400px) {
            .portfolio-image {
                height: 190px;
            }

            .portfolio-info h3 {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">
        <div class="container nav-inner">

            <a href="{{ route('home') }}" class="logo">
                EVERMOMENT<span>.</span>
            </a>

            <button class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu">
                ☰
            </button>

            <nav class="nav-links" id="navLinks">
                <a href="#home">Home</a>
                <a href="#portfolio">Portfolio</a>
                <a href="#packages">Packages</a>
                <a href="#contact">Contact</a>
                <a href="#packages" class="nav-book">BOOK NOW</a>
            </nav>

        </div>
    </header>


    <!-- HERO -->

    <main>

        <section class="hero" id="home">

            <div class="container hero-grid">

                <div>

                    <p class="eyebrow">
                        PHOTOGRAPHY & VISUAL STORIES
                    </p>

                    <h1>
                        Every moment deserves to be
                        <em>remembered.</em>
                    </h1>

                    <p class="hero-description">
                        Kami mengabadikan cerita, emosi, dan
                        momen berharga melalui karya fotografi
                        yang timeless dan penuh makna.
                    </p>

                    <div class="button-group">

                        <a href="#portfolio" class="btn btn-dark">
                            EXPLORE PORTFOLIO
                        </a>

                        <a href="#packages" class="btn btn-outline">
                            OUR PACKAGES
                        </a>

                    </div>

                </div>


                <div class="hero-image">

                    @if($portfolios->first() && $portfolios->first()->cover_image)

                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($portfolios->first()->cover_image) }}"
                            alt="{{ $portfolios->first()->title }}"
                        >

                    @else

                        <div></div>

                    @endif

                </div>

            </div>

        </section>


        <!-- PORTFOLIO -->

        <section class="section" id="portfolio">

            <div class="container">

                <div class="section-heading">

                    <p class="eyebrow">SELECTED STORIES</p>

                    <h2>Our Portfolio</h2>

                    <p>
                        Setiap foto memiliki cerita yang layak
                        untuk dikenang.
                    </p>

                </div>


                <div class="filter-list">

                    <button class="filter-btn active"
                        data-filter="all">
                        Semua
                    </button>

                    <button class="filter-btn"
                        data-filter="prewedding">
                        Prewedding
                    </button>

                    <button class="filter-btn"
                        data-filter="wedding">
                        Wedding
                    </button>

                    <button class="filter-btn"
                        data-filter="portrait">
                        Portrait
                    </button>

                </div>


                <div class="portfolio-grid">

                    @forelse($portfolios as $portfolio)

                        <article
                            class="portfolio-card"
                            data-category="{{ $portfolio->category }}"
                        >

                            <div class="portfolio-image">

                                @if($portfolio->cover_image)

                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($portfolio->cover_image) }}"
                                        alt="{{ $portfolio->title }}"
                                        loading="lazy"
                                    >

                                @endif

                            </div>

                            <div class="portfolio-info">

                                <p class="portfolio-category">
                                    {{ ucfirst($portfolio->category) }}
                                </p>

                                <h3>
                                    {{ $portfolio->title }}
                                </h3>

                                <p class="portfolio-location">

                                    {{ $portfolio->client_name }}

                                    @if($portfolio->location)
                                        · {{ $portfolio->location }}
                                    @endif

                                </p>

                            </div>

                        </article>

                    @empty

                        <div class="empty-message">
                            Belum ada portofolio yang ditayangkan.
                        </div>

                    @endforelse

                </div>

            </div>

        </section>


        <!-- PACKAGES -->

        <section class="section packages-section" id="packages">

            <div class="container">

                <div class="section-heading center">

                    <p class="eyebrow">
                        INVEST IN YOUR MEMORIES
                    </p>

                    <h2>Photography Packages</h2>

                    <p>
                        Temukan paket fotografi yang sesuai
                        dengan cerita dan momen spesial Anda.
                    </p>

                </div>


                <div class="package-grid">

                    @forelse($packages as $package)

                        @php

                            $dp = $package->total_price * 0.5;

                            $inclusions = $package->inclusions;

                            if (is_string($inclusions)) {
                                $inclusions = json_decode($inclusions, true) ?? [];
                            }

                            if (!is_array($inclusions)) {
                                $inclusions = [];
                            }

                            $hours = intdiv(
                                $package->duration_minutes,
                                60
                            );

                            $minutes = $package->duration_minutes % 60;

                        @endphp

                        <article class="package-card
                            {{ $package->badge ? 'featured' : '' }}">

                            @if($package->badge)

                                <span class="package-badge">
                                    {{ $package->badge }}
                                </span>

                            @endif

                            <h3>
                                {{ $package->name }}
                            </h3>

                            <p class="portfolio-category">
                                {{ ucfirst($package->category) }}
                            </p>


                            <div class="package-price">

                                Rp{{ number_format(
                                    $package->total_price,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                            <p class="package-dp">

                                DP 50%:
                                Rp{{ number_format(
                                    $dp,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </p>


                            <div class="package-details">

                                <p>
                                    Durasi:

                                    {{ $hours > 0 ? $hours . ' jam ' : '' }}

                                    {{ $minutes > 0 ? $minutes . ' menit' : '' }}
                                </p>

                                <p>
                                    Tim/Kru:
                                    {{ $package->crew_count }} orang
                                </p>

                                <p>
                                    Estimasi:
                                    {{ $package->turnaround_days }} hari
                                </p>

                            </div>


                            <ul class="inclusions">

                                @foreach($inclusions as $item)

                                    <li>{{ $item }}</li>

                                @endforeach

                            </ul>


                            <a href="#contact" class="package-button">
                                PILIH PAKET
                            </a>

                        </article>

                    @empty

                        <p class="empty-message">
                            Belum ada paket fotografi aktif.
                        </p>

                    @endforelse

                </div>

            </div>

        </section>

    </main>


    <!-- FOOTER -->

    <footer id="contact">

        <div class="container">

            <div class="logo">
                EVERMOMENT<span style="color:#C5A059">.</span>
            </div>

            <p>
                Every moment deserves to be remembered.
            </p>

            <p style="margin-top:20px">
                © {{ date('Y') }} Evermoment Photography.
                All rights reserved.
            </p>

        </div>

    </footer>


    <!-- JAVASCRIPT -->

    <script>

        // Mobile navigation

        const menuToggle = document.getElementById('menuToggle');

        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function () {

            navLinks.classList.toggle('open');

        });

        document.querySelectorAll('.nav-links a').forEach(link => {

            link.addEventListener('click', function () {

                navLinks.classList.remove('open');

            });

        });


        // Portfolio category filter

        const filterButtons = document.querySelectorAll('[data-filter]');

        const portfolioCards = document.querySelectorAll('[data-category]');

        filterButtons.forEach(button => {

            button.addEventListener('click', function () {

                const selectedCategory = this.dataset.filter;

                filterButtons.forEach(btn => {
                    btn.classList.remove('active');
                });

                this.classList.add('active');

                portfolioCards.forEach(card => {

                    const category = card.dataset.category;

                    if (
                        selectedCategory === 'all' ||
                        category === selectedCategory
                    ) {

                        card.classList.remove('hidden');

                    } else {

                        card.classList.add('hidden');

                    }

                });

            });

        });

    </script>

</body>
</html>
