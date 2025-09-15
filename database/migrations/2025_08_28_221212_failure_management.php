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
        Schema::create('failure_management - 2025_08_28_221212_failure_management.php:14', function (Blueprint $table) {
            $table->id();

            // Clés étrangères
            $table->foreignId('equipment_id')->constrained('equipements')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('technician_id')->constrained('techniciens')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            // Informations principales
            $table->text('problem_description');
            $table->dateTime('report_date');
            $table->string('status', 20);
            $table->time('contact_time')->nullable();
            $table->dateTime('repair_start_date')->nullable();
            $table->dateTime('repair_end_date')->nullable();
            $table->integer('repair_duration')->nullable()->comment('Durée en minutes');

            // Détails techniques
            $table->text('technician_findings')->nullable();
            $table->boolean('is_tested_certified')->default(false);
            $table->boolean('is_sent_for_maintenance')->default(false);
            $table->boolean('needs_delivery')->default(false);
            $table->decimal('delivery_price', 10, 2)->nullable();
            $table->boolean('under_contract')->default(false);

            // Fichiers et signatures
            $table->string('audio_file_path', 255)->nullable();
            $table->string('pdf_report_path', 255)->nullable();
            $table->json('signature_metadata')->nullable();
            $table->string('technician_signature_path', 255)->nullable();
            $table->string('customer_signature_path', 255)->nullable();
            $table->string('signature_ip', 45)->nullable();
            $table->timestamp('signed_at')->nullable();

            // Timestamps
            $table->timestamps();

            // Index pour les recherches
            $table->index('report_date');
            $table->index('status');
            $table->index(['client_id', 'report_date']);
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
