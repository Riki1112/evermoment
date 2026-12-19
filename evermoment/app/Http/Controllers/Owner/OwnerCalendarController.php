<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BookingSlot;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OwnerCalendarController extends Controller
{
    private const DAILY_CAPACITY = 2;

    // Menampilkan kalender bulanan
    public function index(Request $request): View
    {
        $month = (string) $request->query(
            'month',
            now()->format('Y-m')
        );

        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = now()->format('Y-m');
        }

        $start = CarbonImmutable::createFromFormat(
            '!Y-m-d',
            $month . '-01'
        )->startOfMonth();

        $end = $start->endOfMonth();

        $slots = BookingSlot::query()
            ->whereBetween('event_date', [
                $start->toDateString(),
                $end->toDateString()
            ])
            ->get()
            ->keyBy(fn ($slot) =>
                CarbonImmutable::parse($slot->event_date)
                    ->toDateString()
            );

        return view('owner.calendar.index', [
            'month' => $month,
            'start' => $start,
            'slots' => $slots,
            'previousMonth' => $start->subMonth()->format('Y-m'),
            'nextMonth' => $start->addMonth()->format('Y-m'),
        ]);
    }

    // Membuka tanggal pemotretan
    public function open(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today'
            ],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        DB::transaction(function () use ($validated) {

            $slot = BookingSlot::query()
                ->where('event_date', $validated['event_date'])
                ->lockForUpdate()
                ->first();

            if (!$slot) {
                BookingSlot::create([
                    'event_date' => $validated['event_date'],
                    'total_slots' => self::DAILY_CAPACITY,
                    'booked_slots' => 0,
                    'status' => 'available',
                ]);

                return;
            }

            $slot->total_slots = self::DAILY_CAPACITY;

            $slot->status = $slot->booked_slots >= self::DAILY_CAPACITY
                ? 'full'
                : 'available';

            $slot->save();
        });

        return redirect()
            ->route('owner.calendar.index', [
                'month' => $validated['month']
                    ?? substr($validated['event_date'], 0, 7)
            ])
            ->with(
                'success',
                'Tanggal berhasil dibuka. Kapasitas maksimal 2 slot.'
            );
    }

    // Menutup tanggal pemotretan
    public function close(
        Request $request,
        BookingSlot $bookingSlot
    ): RedirectResponse {

        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        DB::transaction(function () use ($bookingSlot) {

            $slot = BookingSlot::query()
                ->whereKey($bookingSlot->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($slot->booked_slots > 0) {
                throw ValidationException::withMessages([
                    'calendar' =>
                        'Tanggal tidak dapat ditutup karena masih memiliki booking aktif.'
                ]);
            }

            $slot->status = 'closed';
            $slot->save();
        });

        return redirect()
            ->route('owner.calendar.index', [
                'month' => $validated['month']
                    ?? now()->format('Y-m')
            ])
            ->with(
                'success',
                'Tanggal berhasil ditutup.'
            );
    }
}
