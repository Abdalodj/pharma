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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event_type')->comment('Type d\'événement: login, logout, crud, export, config, etc.');
            $table->string('model_type')->nullable()->comment('Type de modèle affecté');
            $table->unsignedBigInteger('model_id')->nullable()->comment('ID du modèle affecté');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('user_email')->nullable()->comment('Email pour historique même si user supprimé');
            $table->string('user_role')->nullable()->comment('Rôle au moment de l\'action');
            $table->json('old_values')->nullable()->comment('Anciennes valeurs (modifications)');
            $table->json('new_values')->nullable()->comment('Nouvelles valeurs (modifications)');
            $table->json('metadata')->nullable()->comment('Métadonnées additionnelles');
            $table->string('action')->comment('Action effectuée: create, update, delete, view, export, etc.');
            $table->string('ip_address', 45)->nullable()->comment('Adresse IP de l\'utilisateur');
            $table->string('user_agent')->nullable()->comment('User Agent du navigateur');
            $table->string('session_id')->nullable()->comment('ID de session Laravel');
            $table->string('risk_level')->default('low')->comment('Niveau de risque: low, medium, high, critical');
            $table->text('description')->nullable()->comment('Description détaillée de l\'action');
            $table->boolean('sensitive_data')->default(false)->comment('Indique si des données sensibles sont concernées');
            $table->timestamps();

            // Index pour performance des requêtes d'audit
            $table->index(['user_id', 'created_at']);
            $table->index(['event_type', 'created_at']);
            $table->index(['model_type', 'model_id']);
            $table->index(['risk_level', 'created_at']);
            $table->index(['session_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
