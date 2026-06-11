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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();// Crée une colonne "id" auto-incrémentée comme clé primaire de la table
            $table->foreignId('wallet_id')->constrained('wallets')->onDelete('cascade'); // Colonne pour stocker l'identifiant du portefeuille associé à la transaction, avec une contrainte de clé étrangère qui référence la table "wallets" et supprime les transactions associées si le portefeuille est supprimé
            $table->string('type'); //le type de transaction ( "deposit=depot", "withdrawal=retrait", "transfer=transfert", "lock=mise en sequestre", "unlock=libération du séquestre" )
            $table->decimal('amount', 15, 2); // le montant de la transaction, avec une précision de 15 chiffres et 2 chiffres après la virgule
            $table->decimal('post_balance', 15,2); // solde disponible du portefeulle juste après une opération
            $table->string('description')->nullable(); // une description de l'oppération
            $table->string('reference')->nullable(); // lie une transaction à un identifiant
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
