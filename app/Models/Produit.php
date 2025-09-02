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
        'dci',
        'forme',
        'dosage',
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

    /**
     * Obtenir le nom complet du produit avec DCI et forme
     */
    public function getNomCompletAttribute()
    {
        $nom = $this->nom;
        
        if ($this->dci && $this->dci !== $this->nom) {
            $nom .= " ({$this->dci})";
        }
        
        if ($this->forme) {
            $nom .= " - {$this->forme}";
        }
        
        if ($this->dosage) {
            $nom .= " {$this->dosage}";
        }
        
        return $nom;
    }

    /**
     * Obtenir la description pharmaceutique
     */
    public function getDescriptionPharmaceutiqueAttribute()
    {
        $description = '';
        
        if ($this->dci) {
            $description .= "DCI: {$this->dci}";
        }
        
        if ($this->forme) {
            $description .= $description ? " | Forme: {$this->forme}" : "Forme: {$this->forme}";
        }
        
        if ($this->dosage) {
            $description .= $description ? " | Dosage: {$this->dosage}" : "Dosage: {$this->dosage}";
        }
        
        return $description ?: 'Non spécifié';
    }

    /**
     * Scope pour rechercher par terme pharmaceutique
     */
    public function scopeRecherchePharmaceutique($query, $terme)
    {
        return $query->where(function($q) use ($terme) {
            $q->where('nom', 'LIKE', "%{$terme}%")
              ->orWhere('dci', 'LIKE', "%{$terme}%")
              ->orWhere('forme', 'LIKE', "%{$terme}%")
              ->orWhere('dosage', 'LIKE', "%{$terme}%")
              ->orWhere('code_produit', 'LIKE', "%{$terme}%");
        });
    }
}
