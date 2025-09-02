<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{
    protected $table = 'mouvements_stock';

    protected $fillable = [
        'lot_id',
        'user_id',
        'type_mouvement',
        'quantite',
        'prix_unitaire',
        'reference_document',
        'motif',
        'notes',
        'date_mouvement'
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'date_mouvement' => 'datetime',
    ];

    /**
     * Relation avec le lot
     */
    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    /**
     * Relation avec l'utilisateur qui a effectué le mouvement
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope pour les entrées de stock
     */
    public function scopeEntrees($query)
    {
        return $query->where('type_mouvement', 'entree');
    }

    /**
     * Scope pour les sorties de stock
     */
    public function scopeSorties($query)
    {
        return $query->where('type_mouvement', 'sortie');
    }

    /**
     * Scope pour les mouvements d'aujourd'hui
     */
    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date_mouvement', today());
    }

    /**
     * Scope pour une période donnée
     */
    public function scopePeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_mouvement', [$dateDebut, $dateFin]);
    }

    /**
     * Calculer la valeur totale du mouvement
     */
    public function getValeurTotaleAttribute(): float
    {
        return abs($this->quantite) * ($this->prix_unitaire ?? 0);
    }

    /**
     * Déterminer si c'est une entrée ou sortie
     */
    public function getEstEntreeAttribute(): bool
    {
        return in_array($this->type_mouvement, ['entree', 'ajustement']) && $this->quantite > 0;
    }

    /**
     * Déterminer si c'est une sortie
     */
    public function getEstSortieAttribute(): bool
    {
        return in_array($this->type_mouvement, ['sortie', 'peremption', 'retour']) || $this->quantite < 0;
    }
}
