<?php

namespace App\Console\Commands;

use App\Services\BookingReservationService;
use Illuminate\Console\Command;

class ReconcileBookingReservations extends Command
{
    protected $signature = 'evermoment:reconcile-booking-reservations';

    protected $description = 'Menyinkronkan reservasi DP yang melewati batas waktu pembayaran dengan status Midtrans.';

    public function handle(BookingReservationService $reservations): int
    {
        $processed = $reservations->reconcileExpiredReservations();
        $this->info("Pemeriksaan selesai. {$processed} reservasi diproses.");

        return self::SUCCESS;
    }
}
