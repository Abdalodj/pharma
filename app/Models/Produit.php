<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Produit extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'nom',
        'code_produit',
        'description',
        'category_id',
        'unite_mesure',
        'prix_achat',
        'prix_vente',
        'seuil_minimum',
        'code_barre',
        'prescription_obligatoire',
        'actif'
    ];

    protected $casts = [
        'prix_achat' => 'decimal:2',
        'prix_vente' => 'decimal:2',
        'prescription_obligatoire' => 'boolean',
        'actif' => 'boolean',
    ];

    /**
     * Relation avec la catégorie
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Alias pour la relation category (compatibilité)
     */
    public function categorie(): BelongsTo
    {
        return $this->category();
    }

    /**
     * Relation avec les lots
     */
    public function lots(): HasMany
    {
        return $this->hasMany(Lot::class);
    }

    /**
     * Relation avec les mouvements de stock
     */
    public function mouvements(): HasManyThrough
    {
        return $this->hasManyThrough(MouvementStock::class, Lot::class);
    }

    /**
     * Relation avec les alertes
     */
    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    /**
     * Scope pour les produits actifs
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Calculer le stock total actuel
     */
    public function getStockTotalAttribute()
    {
        return $this->lots()
            ->where('statut', 'valide')
            ->sum('quantite_actuelle');
    }

    /**
     * Vérifier si le stock est bas
     */
    public function getStockBasAttribute()
    {
        return $this->stock_total <= $this->seuil_minimum;
    }

    /**
     * Obtenir les lots valides triés par date de péremption (FEFO)
     */
    public function lotsValides()
    {
        return $this->lots()
            ->where('statut', 'valide')
            ->where('quantite_actuelle', '>', 0)
            ->orderBy('date_peremption', 'asc');
    }
}
