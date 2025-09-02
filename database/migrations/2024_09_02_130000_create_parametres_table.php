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
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique()->comment('Clé unique du paramètre');
            $table->text('valeur')->comment('Valeur du paramètre (JSON ou texte)');
            $table->string('type')->default('string')->comment('Type de données: string, int, float, bool, json');
            $table->string('categorie')->default('general')->comment('Catégorie du paramètre');
            $table->string('libelle')->comment('Libellé affiché à l\'utilisateur');
            $table->text('description')->nullable()->comment('Description détaillée');
            $table->json('options')->nullable()->comment('Options disponibles pour select/radio');
            $table->json('validation')->nullable()->comment('Règles de validation Laravel');
            $table->integer('ordre')->default(0)->comment('Ordre d\'affichage');
            $table->boolean('modifiable')->default(true)->comment('Si le paramètre peut être modifié via l\'interface');
            $table->boolean('visible')->default(true)->comment('Si le paramètre est visible dans l\'interface');
            $table->timestamps();

            // Index pour performance
            $table->index(['categorie', 'ordre']);
            $table->index('modifiable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};
