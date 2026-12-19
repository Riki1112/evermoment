<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
    
        if (! in_array($filter, [
            'all',
            'needs_confirmation',
            'confirmed'
        ], true)) {
            $filter = 'all';
        }

        // Menghitung pesanan yang membutuhkan konfirmasi owner
        $needsConfirmation = Booking::where(
            'status',
            'dp_paid'
        )->count();

        // Menghitung pesanan yang sudah dikonfirmasi
        $confirmed = Booking::where(
            'status',
            'confirmed'
        )->count();

        // Mengambil data pesanan dari database
        $bookingQuery = Booking::with([
            'package',
            'payments'
        ])->latest();

        if ($filter === 'needs_confirmation') {
            $bookingQuery->where('status', 'dp_paid');
        }

        if ($filter === 'confirmed') {
            $bookingQuery->where('status', 'confirmed');
        }

        $bookings = $bookingQuery
            ->paginate(10)
            ->withQueryString();

        return view('owner.dashboard', compact(
            'needsConfirmation',
            'confirmed',
            'bookings',
            'filter'
        ));
    }
}
