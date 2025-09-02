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
        Schema::table('fournisseurs', function (Blueprint $table) {
            // Renommer contact_nom en contact_principal
            $table->renameColumn('contact_nom', 'contact_principal');

            // Remplacer actif (boolean) par statut (enum)
            $table->dropColumn('actif');
            $table->enum('statut', ['actif', 'inactif'])->default('actif')->after('code_fournisseur');

            // Ajouter notes
            $table->text('notes')->nullable()->after('adresse');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fournisseurs', function (Blueprint $table) {
            // Inverser les changements
            $table->renameColumn('contact_principal', 'contact_nom');
            $table->dropColumn('statut');
            $table->boolean('actif')->default(true)->after('code_fournisseur');
            $table->dropColumn('notes');
        });
    }
};
