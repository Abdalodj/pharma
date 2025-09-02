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
        Schema::create('bordereaux', function (Blueprint $table) {
            $table->id();
            $table->string('numero_bordereau')->unique();
            $table->enum('type_bordereau', ['retour_fournisseur', 'destruction', 'donation']);
            $table->date('date_bordereau');
            $table->foreignId('responsable_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->onDelete('set null');
            $table->text('description');
            $table->decimal('valeur_totale', 10, 2)->default(0);
            $table->enum('statut', ['brouillon', 'finalise', 'envoye', 'traite'])->default('brouillon');
            $table->boolean('signe')->default(false);
            $table->date('date_signature')->nullable();
            $table->string('signataire')->nullable();
            $table->string('fichier_pdf')->nullable(); // chemin vers le PDF signé
            $table->text('observations')->nullable();
            $table->timestamps();

            // Index pour la recherche et les rapports
            $table->index(['type_bordereau', 'date_bordereau']);
            $table->index(['statut', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bordereaux');
    }
};
