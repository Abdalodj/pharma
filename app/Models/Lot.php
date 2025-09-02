<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Lot extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

    protected $table = 'lots';

    protected $fillable = [
        'numero_lot',
        'produit_id',
        'fournisseur_id',
        'date_peremption',
        'date_reception',
        'quantite_initiale',
        'quantite_actuelle',
        'prix_achat_unitaire',
        'statut',
        'notes'
    ];

    protected $casts = [
        'date_peremption' => 'date',
        'date_reception' => 'date',
        'prix_achat_unitaire' => 'decimal:2',
    ];

    /**
     * Relation avec le produit
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    /**
     * Relation avec le fournisseur
     */
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /**
     * Relation avec les mouvements de stock
     */
    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    /**
     * Relation avec les alertes
     */
    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    /**
     * Scope pour les lots valides
     */
    public function scopeValide($query)
    {
        return $query->where('statut', 'valide');
    }

    /**
     * Scope pour les lots avec stock disponible
     */
    public function scopeDisponible($query)
    {
        return $query->where('quantite_actuelle', '>', 0);
    }

    /**
     * Scope pour les lots qui expirent bientôt
     */
    public function scopeExpirationProche($query, $jours = 30)
    {
        return $query->where('date_peremption', '<=', Carbon::now()->addDays($jours))
                    ->where('date_peremption', '>=', Carbon::now());
    }

    /**
     * Scope pour les lots expirés
     */
    public function scopeExpire($query)
    {
        return $query->where('date_peremption', '<', Carbon::now());
    }

    /**
     * Vérifier si le lot est expiré
     */
    public function getEstExpireAttribute(): bool
    {
        return $this->date_peremption < Carbon::now();
    }

    /**
     * Calculer les jours restants avant expiration
     */
    public function getJoursRestantsAttribute(): int
    {
        return (int) Carbon::now()->diffInDays($this->date_peremption, false);
    }

    /**
     * Vérifier si le lot peut être vendu
     */
    public function getPeutEtreVenduAttribute(): bool
    {
        return $this->statut === 'valide' &&
               $this->quantite_actuelle > 0 &&
               !$this->est_expire;
    }

    /**
     * Calculer la valeur totale du lot
     */
    public function getValeurTotaleAttribute(): float
    {
        return $this->quantite_actuelle * $this->prix_achat_unitaire;
    }
}
