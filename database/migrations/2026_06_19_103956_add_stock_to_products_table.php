<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('rating', 3, 2)->default(0)->after('stock');
            $table->integer('review_count')->default(0)->after('rating');
            $table->integer('weight')->default(0)->after('review_count');
            $table->integer('view_count')->default(0)->after('weight');
            $table->index('rating');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['rating']);
            $table->dropColumn(['rating', 'review_count', 'weight', 'view_count']);
        });
    }
};