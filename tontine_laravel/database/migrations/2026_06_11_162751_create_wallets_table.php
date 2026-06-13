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
        Schema::create('wallets', function (Blueprint $table) {
            
        $table->id(); //Crée une colonne "id" auto-incrémentée comme clé primaire de la table
        $table->string('user_id'); // Colonne pour stocker l'identifiant de l'utilisateur
        $table->decimal('balance', 15, 2)->default(0.00); // Colonne pour stocker le solde du portefeuille, avec une précision de 15 chiffres et 2 décimales, et une valeur par défaut de 0.00
        $table->decimal('escrow_balance', 15, 2)->default(0.00); // Colonne pour stocker le solde en séquestre du portefeuille, avec une précision de 15 chiffres et 2 décimales, et une valeur par défaut de 0.00  

            $table->timestamps();// Crée les colonnes "created_at" et "updated_at" pour suivre les dates de création et de mise à jour des enregistrements
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
