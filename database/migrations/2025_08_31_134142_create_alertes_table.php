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
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->enum('type_alerte', ['peremption', 'stock_bas', 'lot_quarantaine', 'produit_expire']);
            $table->foreignId('lot_id')->nullable()->constrained('lots')->onDelete('cascade');
            $table->foreignId('produit_id')->nullable()->constrained('produits')->onDelete('cascade');
            $table->string('titre');
            $table->text('message');
            $table->enum('niveau_urgence', ['info', 'warning', 'danger', 'critical'])->default('info');
            $table->enum('statut', ['active', 'traitee', 'ignoree'])->default('active');
            $table->date('date_echeance')->nullable(); // pour les alertes de péremption
            $table->integer('jours_restants')->nullable(); // J-90, J-60, J-30
            $table->timestamp('date_traitement')->nullable();
            $table->foreignId('traite_par')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Index pour l'affichage du dashboard
            $table->index(['statut', 'niveau_urgence']);
            $table->index(['type_alerte', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
