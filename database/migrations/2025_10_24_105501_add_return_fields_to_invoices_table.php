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
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('type')->default('sale')->after('remaining_amount');
            $table->unsignedBigInteger('original_invoice_id')->nullable()->after('type');
            $table->string('return_type')->nullable()->after('original_invoice_id');
            
            $table->foreign('original_invoice_id')->references('id')->on('invoices')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['original_invoice_id']);
            $table->dropColumn(['type', 'original_invoice_id', 'return_type']);
        });
    }
};