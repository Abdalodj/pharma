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
            if (Schema::hasColumn('produits', 'seuil_alerte_stock')) {
                $table->dropColumn('seuil_alerte_stock');
            }
            if (Schema::hasColumn('produits', 'delai_alerte_peremption')) {
                $table->dropColumn('delai_alerte_peremption');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->integer('seuil_alerte_stock')->default(10);
            $table->integer('delai_alerte_peremption')->default(30);
        });
    }
};
