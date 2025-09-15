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
        Schema::create('equipements', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50)->nullable()->comment('Type d\'équipement (Réseau/Non réseau)');
            $table->string('brand', 100)->nullable()->comment('Marque commerciale');
            $table->string('model', 100)->nullable()->comment('Modèle produit');
            $table->string('manufacturer', 100)->nullable()->comment('Fabricant réel');
            $table->string('serial_number', 100)->unique()->comment('Numéro de série');
            $table->decimal('diagnostic_price', 10, 2)->nullable()->comment('Prix du diagnostic');
            $table->text('characteristics')->nullable()->comment('Caractéristiques techniques');
            $table->string('company_name', 100)->comment('Nom de l\'entreprise cliente');
            $table->string('company_address')->comment('Adresse de l\'entreprise');
            $table->string('company_city', 100)->comment('Ville de l\'entreprise');
            $table->string('company_zipCode', 20)->nullable()->comment('Code postal');
            $table->string('photo')->nullable()->comment('Chemin de la photo');
            $table->text('comment')->nullable()->comment('Commentaires');
            $table->string('ip_address', 45)->nullable()->comment('Adresse IP');
            $table->string('mac_address', 17)->nullable()->comment('Adresse MAC');
            $table->string('role', 50)->nullable()->comment('Rôle dans l\'infrastructure');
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
