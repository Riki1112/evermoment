<?php

use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\PackageController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Controllers\Client\PortfolioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OwnerAuthController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\OwnerBookingController;
use App\Http\Controllers\Owner\OwnerPortfolioController;
use App\Http\Controllers\Owner\OwnerPackageController;
use App\Http\Controllers\Owner\OwnerCalendarController;
use App\Http\Controllers\Owner\OwnerFinanceController;
use App\Http\Controllers\Auth\GoogleAuthController;



/*
|--------------------------------------------------------------------------
| EVERMOMENT - CLIENT ROUTES
|--------------------------------------------------------------------------
*/

// Google Login routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Login form untuk client
Route::get('/login', function () {
    return view('client.login');
})->name('login')->middleware('guest');

// Logout
Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout')->middleware('auth');

// HALAMAN BERANDA
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// PORTOFOLIO
Route::get('/portofolio/{portfolio:slug}', [PortfolioController::class, 'show'])
    ->name('portfolios.show');

// PAKET FOTOGRAFI
Route::get('/paket', [PackageController::class, 'index'])
    ->name('packages.index');

Route::get('/paket/{package}', [PackageController::class, 'show'])
    ->name('packages.show');

// PEMESANAN (PROTECTED - HARUS LOGIN)
Route::middleware('auth')->group(function () {
    Route::get('/pemesanan', [BookingController::class, 'create'])
        ->name('bookings.create');

    Route::post('/pemesanan', [BookingController::class, 'store'])
        ->name('bookings.store');

    Route::get('/kalender/slot', [BookingController::class, 'calendar'])
        ->name('booking.slots');

    Route::get('/booking-saya', [BookingController::class, 'index'])
        ->name('bookings.index');
});
// PEMBAYARAN (can be accessed by anyone, but booking must exist)
Route::get('/pembayaran/{booking:booking_code}', [PaymentController::class, 'show'])
    ->name('payments.show');

// DOWNLOAD INVOICE (requires auth, protected by email validation in controller)
Route::get('/invoice/{bookingCode}', [PaymentController::class, 'downloadInvoice'])
    ->name('invoices.download')
    ->middleware('auth');

// STATUS PESANAN (can be accessed by anyone with booking code)
Route::get('/pesanan/{booking:booking_code}', [PaymentController::class, 'status'])
    ->name('bookings.status');

// STATUS PESANAN
Route::get('/pesanan/{booking:booking_code}', [PaymentController::class, 'status'])
    ->name('bookings.status');



Route::prefix('owner')
    ->name('owner.')
    ->group(function () {

        // LOGIN OWNER / ADMIN
        Route::middleware('guest')->group(function () {

            Route::get('/login', [
                OwnerAuthController::class,
                'create'
            ])->name('login');

            Route::post('/login', [
                OwnerAuthController::class,
                'store'
            ])->name('login.submit');

        });

        // PORTAL MANAJEMEN OWNER / ADMIN
        Route::middleware([
            'auth',
            'owner.access'
        ])->group(function () {

                    // MANAJEMEN KEUANGAN
            Route::get('/finance', [
                OwnerFinanceController::class,
                'index'
            ])->name('finance.index');

            Route::post('/finance/expenses', [
                OwnerFinanceController::class,
                'storeExpense'
            ])->name('finance.expenses.store');

            Route::delete('/finance/expenses/{expense}', [
                OwnerFinanceController::class,
                'destroyExpense'
            ])->name('finance.expenses.destroy');

            Route::get('/finance/export', [
                OwnerFinanceController::class,
                'export'
            ])->name('finance.export');

            Route::post('/bookings/{booking}/sync-midtrans', [
                OwnerFinanceController::class,
                'syncMidtrans'
            ])->name('bookings.sync_midtrans');



        // =====================================
        // MANAJEMEN PAKET FOTOGRAFI
        // =====================================

        Route::get('/packages', [
            OwnerPackageController::class,
            'index'
        ])->name('packages.index');

        Route::get('/packages/create', [
            OwnerPackageController::class,
            'create'
        ])->name('packages.create');

        Route::post('/packages', [
            OwnerPackageController::class,
            'store'
        ])->name('packages.store');

        Route::get('/packages/{package}/edit', [
            OwnerPackageController::class,
            'edit'
        ])->name('packages.edit');

        Route::put('/packages/{package}', [
            OwnerPackageController::class,
            'update'
        ])->name('packages.update');

        Route::delete('/packages/{package}', [
            OwnerPackageController::class,
            'destroy'
        ])->name('packages.destroy');

        // MANAJEMEN KALENDER PEMOTRETAN

        Route::get('/calendar', [
            OwnerCalendarController::class,
            'index'
        ])->name('calendar.index');

        Route::post('/calendar/open', [
            OwnerCalendarController::class,
            'open'
        ])->name('calendar.open');

        Route::patch('/calendar/{bookingSlot}/close', [
            OwnerCalendarController::class,
            'close'
        ])->name('calendar.close');


            // Dashboard Owner
            Route::get('/dashboard', [
                DashboardController::class,
                'index'
            ])->name('dashboard');

            // Detail Booking
            Route::get('/bookings/{booking}', [
                OwnerBookingController::class,
                'show'
            ])->name('bookings.show');

            // Konfirmasi Booking
            Route::post('/bookings/{booking}/confirm', [
                OwnerBookingController::class,
                'confirm'
            ])->name('bookings.confirm');

            // Hapus pesanan yang belum membayar
            Route::delete('/bookings/{booking}', [
                OwnerBookingController::class,
                'destroy'
            ])->name('bookings.destroy');


            // MANAJEMEN PORTOFOLIO

            Route::get('/portfolios', [
                OwnerPortfolioController::class,
                'index'
            ])->name('portfolios.index');

            Route::get('/portfolios/create', [
                OwnerPortfolioController::class,
                'create'
            ])->name('portfolios.create');

            Route::post('/portfolios', [
                OwnerPortfolioController::class,
                'store'
            ])->name('portfolios.store');

            Route::get('/portfolios/{portfolio}/edit', [
                OwnerPortfolioController::class,
                'edit'
            ])->name('portfolios.edit');

            Route::put('/portfolios/{portfolio}', [
                OwnerPortfolioController::class,
                'update'
            ])->name('portfolios.update');

            Route::delete('/portfolios/{portfolio}', [
                OwnerPortfolioController::class,
                'destroy'
            ])->name('portfolios.destroy');


            // Logout Owner
            Route::post('/logout', [
                OwnerAuthController::class,
                'destroy'
            ])->name('logout');

        });

    });