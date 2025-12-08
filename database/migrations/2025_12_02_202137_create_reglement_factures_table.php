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
        Schema::create('reglement_factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->decimal('amount', 10, 2); // Montant du règlement
            $table->decimal('remaining_amount', 10, 2); // Montant restant après le règlement
            $table->string('user_name'); // Nom de l'utilisateur qui a effectué le règlement
            $table->text('description')->nullable(); // Description du règlement
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reglement_factures');
    }
};
