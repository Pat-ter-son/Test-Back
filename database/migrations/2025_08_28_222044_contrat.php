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
       Schema::create('contrat - 2025_08_28_222044_contrat.php:14', function (Blueprint $table) {
            $table->id();

            // Clés étrangères
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Informations principales
            $table->string('reference_number')->unique();
            $table->string('title', 255);
            $table->string('formula')->nullable();
            $table->enum('contract_type', ['standard', 'premium', 'custom']);
            $table->enum('status', ['active', 'inactive', 'pending', 'expired']);
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('amount', 10, 2);
            $table->enum('frequency', ['monthly', 'quarterly', 'annually', 'one-time']);
            $table->string('contact', 255);

            // Informations supplémentaires
            $table->string('origin')->nullable();
            $table->text('equipment_details')->nullable();
            $table->text('preamble')->nullable();
            $table->text('provider_commitments')->nullable();
            $table->text('client_commitments')->nullable();
            $table->text('notes')->nullable();

            // Timestamps
            $table->timestamps();

            // Index pour les recherches
            $table->index('reference_number');
            $table->index('status');
            $table->index('start_date');
            $table->index('end_date');
            $table->index(['client_id', 'status']);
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
