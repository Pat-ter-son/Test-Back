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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('company')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->date('date');
            $table->integer('validity')->default(30);
            $table->enum('status', ['Envoyé', 'Accepté', 'Refusé'])->default('Envoyé');
            $table->decimal('amount', 10, 2);
            $table->json('items');
            $table->text('notes')->nullable();
            $table->string('company_name');
            $table->string('company_initials', 2);
            $table->string('company_slogan')->nullable();
            $table->text('company_address')->nullable();
            $table->string('company_phone', 20)->nullable();
            $table->string('company_email')->nullable();
            $table->string('company_siret', 14)->nullable();
            $table->string('company_vat', 20)->nullable();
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
