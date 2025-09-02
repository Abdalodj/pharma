<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BordereauDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'bordereau_id',
        'lot_id',
        'produit_id',
        'numero_lot',
        'quantite',
        'prix_unitaire',
        'valeur_ligne',
        'observations'
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'valeur_ligne' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();

        // Calculer automatiquement la valeur de ligne lors de la création/modification
        static::saving(function ($detail) {
            $detail->valeur_ligne = $detail->quantite * $detail->prix_unitaire;
        });
    }

    /**
     * Relation avec le bordereau parent
     */
    public function bordereau(): BelongsTo
    {
        return $this->belongsTo(Bordereau::class);
    }

    /**
     * Relation avec le lot concerné
     */
    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    /**
     * Relation avec le produit concerné
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    /**
     * Attribut calculé pour la valeur de ligne formatée
     */
    public function getValeurLigneFormatteeAttribute()
    {
        return number_format($this->valeur_ligne, 2, ',', ' ') . ' €';
    }

    /**
     * Attribut calculé pour le prix unitaire formaté
     */
    public function getPrixUnitaireFormateAttribute()
    {
        return number_format($this->prix_unitaire, 2, ',', ' ') . ' €';
    }

    /**
     * Scope pour un bordereau donné
     */
    public function scopePourBordereau($query, $bordereauId)
    {
        return $query->where('bordereau_id', $bordereauId);
    }

    /**
     * Scope pour un produit donné
     */
    public function scopePourProduit($query, $produitId)
    {
        return $query->where('produit_id', $produitId);
    }

    /**
     * Scope pour un lot donné
     */
    public function scopePourLot($query, $lotId)
    {
        return $query->where('lot_id', $lotId);
    }
}
