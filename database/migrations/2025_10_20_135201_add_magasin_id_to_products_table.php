<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'magasin_id')) {
                $table->unsignedBigInteger('magasin_id')->nullable()->after('category_id');
                $table->foreign('magasin_id')->references('id')->on('magasins')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'magasin_id')) {
                $table->dropForeign(['magasin_id']);
                $table->dropColumn('magasin_id');
            }
        });
    }
};
