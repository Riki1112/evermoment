
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_slots', function (Blueprint $table) {
            $table->id();

            $table->date('event_date')->unique();

            $table->unsignedSmallInteger('total_slots')
                  ->default(1);

            $table->unsignedSmallInteger('booked_slots')
                  ->default(0);

            $table->enum('status', [
                'available',
                'full',
                'closed'
            ])->default('available');

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_slots');
    }
};
