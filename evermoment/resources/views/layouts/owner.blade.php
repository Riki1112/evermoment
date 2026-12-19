<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Owner Dashboard - EVERMOMENT')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .font-display {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col overflow-hidden">

            <!-- Logo -->
            <div class="p-6 border-b border-gray-700">
                <h1 class="font-display text-2xl font-bold">EVERMOMENT</h1>
                <p class="text-xs text-gray-400 mt-1">Admin Dashboard</p>
            </div>

            <!-- Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

                <a href="{{ route('owner.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ Route::currentRouteName() === 'owner.dashboard' ? 'bg-yellow-500 text-gray-900 font-medium' : 'hover:bg-gray-800 text-gray-300' }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('owner.bookings.index') if Route::has('owner.bookings.index') else '#' }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ Route::currentRouteName() === 'owner.bookings.index' ? 'bg-yellow-500 text-gray-900 font-medium' : 'hover:bg-gray-800 text-gray-300' }}">
                    <span class="material-symbols-outlined">calendar_today</span>
                    <span>Bookings</span>
                </a>

                <a href="{{ route('owner.portfolios.index') if Route::has('owner.portfolios.index') else '#' }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ Route::currentRouteName() === 'owner.portfolios.index' ? 'bg-yellow-500 text-gray-900 font-medium' : 'hover:bg-gray-800 text-gray-300' }}">
                    <span class="material-symbols-outlined">photo_library</span>
                    <span>Portfolios</span>
                </a>

                <a href="{{ route('owner.packages.index') if Route::has('owner.packages.index') else '#' }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ Route::currentRouteName() === 'owner.packages.index' ? 'bg-yellow-500 text-gray-900 font-medium' : 'hover:bg-gray-800 text-gray-300' }}">
                    <span class="material-symbols-outlined">card_giftcard</span>
                    <span>Packages</span>
                </a>

                <a href="{{ route('owner.calendar.index') if Route::has('owner.calendar.index') else '#' }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ Route::currentRouteName() === 'owner.calendar.index' ? 'bg-yellow-500 text-gray-900 font-medium' : 'hover:bg-gray-800 text-gray-300' }}">
                    <span class="material-symbols-outlined">event</span>
                    <span>Calendar</span>
                </a>

                <a href="{{ route('owner.finance.index') if Route::has('owner.finance.index') else '#' }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ Route::currentRouteName() === 'owner.finance.index' ? 'bg-yellow-500 text-gray-900 font-medium' : 'hover:bg-gray-800 text-gray-300' }}">
                    <span class="material-symbols-outlined">account_balance_wallet</span>
                    <span>Finance</span>
                </a>

            </nav>

            <!-- Footer -->
            <div class="p-4 border-t border-gray-700 space-y-3">
                <div class="bg-gray-800 rounded-lg p-3 text-xs">
                    <p class="text-gray-400">Admin</p>
                    <p class="text-white font-medium mt-1">{{ Auth::user()->name }}</p>
                </div>

                <form method="POST" action="{{ route('owner.logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-red-900/20 text-red-400 hover:bg-red-900/40 transition text-sm">
                        <span class="material-symbols-outlined text-base">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col overflow-hidden">

            <!-- TOP NAV -->
            <nav class="bg-white border-b border-gray-200 shadow-sm">
                <div class="px-8 py-4 flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-gray-900">
                        @yield('page-title', 'Dashboard')
                    </h2>

                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <span>{{ date('l, d F Y') }}</span>
                    </div>
                </div>
            </nav>

            <!-- PAGE CONTENT -->
            <div class="flex-1 overflow-auto bg-white">
                <div class="p-8">
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

        </main>

    </div>

    @stack('scripts')
</body>
</html>