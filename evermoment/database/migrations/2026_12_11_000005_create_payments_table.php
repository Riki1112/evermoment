
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                  ->constrained('bookings')
                  ->restrictOnDelete();

            $table->string('order_id', 100)->unique();

            $table->string('snap_token')->nullable();

            $table->string('payment_method', 50)->nullable();

            $table->enum('payment_type', [
                'dp_50'
            ])->default('dp_50');

            $table->unsignedBigInteger('amount');

            $table->enum('transaction_status', [
                'pending',
                'settlement',
                'capture',
                'expire',
                'cancel',
                'deny',
                'failure'
            ])->default('pending');

            $table->timestamp('paid_at')->nullable();

            // Menyimpan respons Midtrans untuk kebutuhan audit
            $table->json('midtrans_response')->nullable();

            $table->timestamps();

            $table->index(['booking_id', 'transaction_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
