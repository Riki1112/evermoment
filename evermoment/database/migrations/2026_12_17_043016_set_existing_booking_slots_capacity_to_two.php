
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Mengubah kapasitas seluruh tanggal yang sudah tersimpan
        DB::table('booking_slots')
            ->update([
                'total_slots' => 2
            ]);

        // Memperbarui status berdasarkan jumlah booking
        DB::statement("
            UPDATE booking_slots
            SET status = CASE
                WHEN status = 'closed' THEN 'closed'
                WHEN booked_slots >= 2 THEN 'full'
                ELSE 'available'
            END
        ");
    }

    public function down(): void
    {
        // Tidak menurunkan kapasitas secara otomatis
        // karena dapat memengaruhi booking yang sudah ada.
    }
};
