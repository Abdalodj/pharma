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
        Schema::create('registre_perimes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lot_id')->constrained('lots')->onDelete('cascade');
            $table->foreignId('produit_id')->constrained('produits')->onDelete('cascade');
            $table->string('numero_lot');
            $table->date('date_peremption');
            $table->integer('quantite_perimee');
            $table->decimal('valeur_perimee', 10, 2); // valeur financière
            $table->enum('action_realisee', ['quarantaine', 'retour_fournisseur', 'destruction', 'en_attente']);
            $table->date('date_action')->nullable();
            $table->foreignId('responsable_id')->constrained('users')->onDelete('cascade');
            $table->text('observations')->nullable();
            $table->string('numero_bordereau')->nullable();
            $table->boolean('bordereau_signe')->default(false);
            $table->timestamps();

            // Index pour les rapports réglementaires
            $table->index(['action_realisee', 'date_action']);
            $table->index(['date_peremption', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registre_perimes');
    }
};
