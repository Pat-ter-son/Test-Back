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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // Pour "moral" ou "physique"

            // Champs pour client physique
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('national_identity_card')->nullable(); // Carte d'identité nationale

            // Champs pour client moral
            $table->string('company_name')->nullable();
            $table->string('trade_register')->nullable(); // Registre du commerce
            $table->string('issue')->nullable(); // ICE

            // Champs communs
            $table->string('email')->unique();
            $table->string('telephone_number')->nullable();
            $table->string('photo')->nullable();
            $table->text('address')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
