
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->string('booking_code', 30)->unique();

            $table->foreignId('package_id')
                  ->constrained('packages')
                  ->restrictOnDelete();

            $table->string('client_name');
            $table->string('whatsapp', 30);
            $table->string('email');

            $table->date('event_date');

            $table->string('event_location');

            $table->text('concept_notes')->nullable();

            // Harga disimpan sebagai snapshot saat booking
            $table->unsignedBigInteger('total_price');

            $table->unsignedBigInteger('dp_amount');

            $table->unsignedBigInteger('balance_amount');

            $table->enum('status', [
                'pending_payment',
                'dp_paid',
                'confirmed',
                'cancelled',
                'expired'
            ])->default('pending_payment');

            // Menandai apakah booking sedang menggunakan slot
            $table->boolean('slot_reserved')->default(false);

            // Batas waktu reservasi sementara
            $table->timestamp('reservation_expires_at')->nullable();

            $table->timestamps();

            $table->foreign('event_date')
                  ->references('event_date')
                  ->on('booking_slots')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->index(['event_date', 'status']);
            $table->index('reservation_expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
