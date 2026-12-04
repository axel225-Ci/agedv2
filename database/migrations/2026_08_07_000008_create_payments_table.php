<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration pour créer la table payments.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('status')->default('completed');
            $table->string('payment_method')->default('sandbox');
            $table->string('transaction_id')->nullable();
            $table->decimal('montant', 10, 2)->nullable();
            $table->string('mode_paiement')->nullable();
            $table->string('reference')->nullable();
            $table->string('statut')->default('valide');
            $table->timestamp('date')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
