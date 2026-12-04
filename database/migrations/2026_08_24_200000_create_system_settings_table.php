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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            // Modèle économique & commissions
            $table->unsignedTinyInteger('commission_rate')->default(15);
            $table->string('currency', 10)->default('FCFA');
            $table->unsignedInteger('base_price')->default(25000);
            $table->unsignedInteger('min_price')->default(15000);

            // Contacts support & assistance
            $table->string('support_email')->default('contact@aged.ci');
            $table->string('support_phone', 30)->default('+225 07 00 00 00 00');
            $table->string('whatsapp_number', 30)->default('+225 05 00 00 00 00');

            // Notifications & automatisation
            $table->boolean('notify_tutors_on_booking')->default(true);
            $table->boolean('notify_parents_on_payment')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
