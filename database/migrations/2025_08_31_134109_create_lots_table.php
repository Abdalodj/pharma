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
        Schema::create('lots', function (Blueprint $table) {
            $table->id();
            $table->string('numero_lot');
            $table->foreignId('produit_id')->constrained('produits')->onDelete('cascade');
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->onDelete('cascade');
            $table->date('date_peremption');
            $table->date('date_reception');
            $table->integer('quantite_initiale');
            $table->integer('quantite_actuelle');
            $table->decimal('prix_achat_unitaire', 10, 2);
            $table->enum('statut', ['valide', 'quarantaine', 'retourne', 'detruit'])->default('valide');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Index pour optimiser les recherches
            $table->index(['produit_id', 'date_peremption']);
            $table->index(['statut', 'date_peremption']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
