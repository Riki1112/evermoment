<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\BookingSlot;
use App\Models\Package;
use App\Services\BookingReservationService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{

    
    public function index(Request $request)
    {
        $user = $request->user();
        $bookings = $user->bookings()->with('package')->orderByDesc('created_at')->get();

        return view('client.bookings.index', compact('bookings'));
    }
    public function create(Request $request)
    {
        $packages = Package::active()->orderBy('total_price')->get();
        $selectedPackageId = (int) $request->query('package_id', old('package_id', 0));

        if (! $packages->contains('id', $selectedPackageId)) {
            $selectedPackageId = $packages->first()?->id;
        }

        return view('client.bookings.create', compact('packages', 'selectedPackageId'));
    }

    public function calendar(Request $request)
    {
        $month = (string) $request->query('month', now()->format('Y-m'));

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            return response()->json(['message' => 'Format bulan harus YYYY-MM.'], 422);
        }

        try {
            $start = CarbonImmutable::createFromFormat('!Y-m-d', $month . '-01')->startOfMonth();
        } catch (\Throwable $exception) {
            throw ValidationException::withMessages(['month' => 'Bulan kalender tidak valid.']);
        }

        $end = $start->endOfMonth();
        $slots = BookingSlot::query()
            ->whereBetween('event_date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn ($slot) => CarbonImmutable::parse($slot->event_date)->toDateString());

        $days = [];
        for ($date = $start; $date->lte($end); $date = $date->addDay()) {
            $iso = $date->toDateString();
            $slot = $slots->get($iso);
            $state = 'closed';
            $total = 0;
            $booked = 0;
            $remaining = 0;

            if ($date->lt(CarbonImmutable::today())) {
                $state = 'past';
            } elseif ($slot) {
                $total = (int) $slot->total_slots;
                $booked = (int) $slot->booked_slots;
                $remaining = max(0, $total - $booked);

                if ($slot->status === 'closed') {
                    $state = 'closed';
                } elseif ($slot->status === 'full' || $remaining < 1) {
                    $state = 'full';
                } else {
                    $state = 'available';
                }
            }

            $days[] = [
                'date' => $iso,
                'day' => (int) $date->day,
                'state' => $state,
                'total' => $total,
                'booked' => $booked,
                'remaining' => $remaining,
            ];
        }

        return response()->json([
            'month' => $month,
            'first_weekday' => (int) $start->dayOfWeek,
            'days' => $days,
        ]);
    }

    public function store(StoreBookingRequest $request, BookingReservationService $reservations)
    {
        $booking = $reservations->create($request->validated());

        return redirect()
            ->route('payments.show', $booking->booking_code)
            ->with('success', 'Data pemesanan berhasil disimpan. Silakan lanjutkan pembayaran DP 50%.');
    }
}
