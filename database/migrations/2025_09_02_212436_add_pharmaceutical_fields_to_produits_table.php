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
        Schema::table('produits', function (Blueprint $table) {
            // Ajouter les champs pharmaceutiques essentiels
            $table->string('dci')->nullable()->after('nom')->comment('Dénomination Commune Internationale');
            $table->string('forme', 50)->nullable()->after('dci')->comment('Forme pharmaceutique (comprimé, gélule, sirop, etc.)');
            $table->string('dosage', 100)->nullable()->after('forme')->comment('Dosage/concentration (ex: 500mg, 5mg/ml)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->dropColumn(['dci', 'forme', 'dosage']);
        });
    }
};
