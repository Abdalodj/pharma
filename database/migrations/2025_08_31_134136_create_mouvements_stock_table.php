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
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lot_id')->constrained('lots')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type_mouvement', ['entree', 'sortie', 'ajustement', 'peremption', 'retour']);
            $table->integer('quantite'); // positif pour entrée, négatif pour sortie
            $table->decimal('prix_unitaire', 10, 2)->nullable();
            $table->string('reference_document')->nullable(); // numéro facture, bon de livraison, etc.
            $table->text('motif')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('date_mouvement');
            $table->timestamps();

            // Index pour les rapports et analyses
            $table->index(['type_mouvement', 'date_mouvement']);
            $table->index(['lot_id', 'date_mouvement']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
