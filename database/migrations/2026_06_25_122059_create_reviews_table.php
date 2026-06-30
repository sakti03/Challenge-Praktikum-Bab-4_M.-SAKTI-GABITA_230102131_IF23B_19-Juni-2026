<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating'); // 1-5
            $table->text('comment')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Index untuk query yang sering dipakai (WHERE & JOIN)
            $table->index('product_id');
            $table->index('user_id');
            $table->index('rating');
            $table->index(['product_id', 'rating']); // gabungan untuk laporan rating per produk
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};