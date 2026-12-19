
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->enum('category', [
                'prewedding',
                'wedding',
                'portrait'
            ]);

            $table->string('badge')->nullable();

            $table->unsignedBigInteger('total_price');

            $table->unsignedInteger('duration_minutes');

            $table->unsignedTinyInteger('crew_count')
                  ->default(1);

            $table->unsignedSmallInteger('turnaround_days');

            $table->json('inclusions')->nullable();

            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');

            $table->timestamps();

            $table->index(['category', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
