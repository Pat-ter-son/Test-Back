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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['invoice', 'proforma', 'delivery']);
            $table->string('number', 50);
            $table->date('date');
            $table->date('due_date')->nullable();
            $table->enum('service_type', ['maintenance', 'repair', 'installation', 'diagnostic']);
            $table->enum('status', ['draft', 'sent', 'paid', 'cancelled'])->default('draft');
            $table->enum('client_type', ['company', 'individual']);
            $table->string('client_name');
            $table->text('client_address');
            $table->string('client_phone', 20);
            $table->string('client_email');
            $table->json('items');
            $table->decimal('total_amount', 10, 2);
            $table->string('company_name');
            $table->text('company_address');
            $table->string('company_postal_code', 10);
            $table->string('company_city', 100);
            $table->string('company_phone', 20);
            $table->string('company_email');
            $table->string('company_siret', 14);
            $table->string('company_responsible');
            $table->text('notes')->nullable();
            $table->timestamp('date');
            $table->decimal('total', 15, 2);
            $table->integer('count_payment');

            $table->foreignIdFor(\App\Models\InvoiceType::class);
            $table->foreignIdFor(\App\Models\Order::class);
            $table
                ->foreignIdFor(\App\Models\User::class)
                ->comment("Clé pour accéder rapidement à l'utilisateur qui a fait l'opération");
            $table->foreignIdFor(\App\Models\Client::class)->comment('Clé pour accéder rapidement au client');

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
