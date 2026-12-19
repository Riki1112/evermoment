
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            $table->enum('category', [
                'prewedding',
                'wedding',
                'portrait'
            ]);

            $table->string('client_name')->nullable();
            $table->string('location')->nullable();

            $table->text('concept')->nullable();

            $table->string('cover_image', 500)->nullable();

            $table->enum('status', [
                'published',
                'draft'
            ])->default('draft');

            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index(['category', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
