<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Alerte extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_alerte',
        'lot_id',
        'produit_id',
        'titre',
        'message',
        'niveau_urgence',
        'statut',
        'date_echeance',
        'jours_restants',
        'date_traitement',
        'traite_par'
    ];

    protected $casts = [
        'date_echeance' => 'date',
        'date_traitement' => 'datetime',
        'jours_restants' => 'integer'
    ];

    protected $attributes = [
        'statut' => 'active',
        'niveau_urgence' => 'info'
    ];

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
     * Relation avec l'utilisateur qui a traité l'alerte
     */
    public function traitePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traite_par');
    }

    /**
     * Scope pour les alertes actives
     */
    public function scopeActives($query)
    {
        return $query->where('statut', 'active');
    }

    /**
     * Scope pour les alertes traitées
     */
    public function scopeTraitees($query)
    {
        return $query->where('statut', 'traitee');
    }

    /**
     * Scope pour les alertes ignorées
     */
    public function scopeIgnorees($query)
    {
        return $query->where('statut', 'ignoree');
    }

    /**
     * Scope par type d'alerte
     */
    public function scopeType($query, $type)
    {
        return $query->where('type_alerte', $type);
    }

    /**
     * Scope par niveau d'urgence
     */
    public function scopeNiveau($query, $niveau)
    {
        return $query->where('niveau_urgence', $niveau);
    }

    /**
     * Scope pour les alertes critiques (J-30 ou moins)
     */
    public function scopeCritiques($query)
    {
        return $query->where('niveau_urgence', 'critical')
                    ->orWhere(function($q) {
                        $q->where('type_alerte', 'peremption')
                          ->where('jours_restants', '<=', 30);
                    });
    }

    /**
     * Scope pour les alertes de stock bas
     */
    public function scopeStockBas($query)
    {
        return $query->where('type_alerte', 'stock_bas');
    }

    /**
     * Scope pour les alertes de péremption
     */
    public function scopePeremption($query)
    {
        return $query->where('type_alerte', 'peremption');
    }

    /**
     * Attribut calculé pour la classe CSS selon l'urgence
     */
    public function getClasseUrgenceAttribute()
    {
        return match($this->niveau_urgence) {
            'critical' => 'bg-red-100 border-red-500 text-red-800',
            'danger' => 'bg-orange-100 border-orange-500 text-orange-800',
            'warning' => 'bg-yellow-100 border-yellow-500 text-yellow-800',
            'info' => 'bg-blue-100 border-blue-500 text-blue-800',
            default => 'bg-gray-100 border-gray-500 text-gray-800'
        };
    }

    /**
     * Attribut calculé pour l'icône selon le type
     */
    public function getIconeTypeAttribute()
    {
        return match($this->type_alerte) {
            'peremption' => '⏰',
            'stock_bas' => '📦',
            'lot_quarantaine' => '🚫',
            'produit_expire' => '💀',
            default => '⚠️'
        };
    }

    /**
     * Attribut calculé pour le libellé d'urgence
     */
    public function getLibelleUrgenceAttribute()
    {
        return match($this->niveau_urgence) {
            'critical' => 'CRITIQUE',
            'danger' => 'URGENT',
            'warning' => 'ATTENTION',
            'info' => 'INFORMATION',
            default => 'INCONNU'
        };
    }

    /**
     * Attribut calculé pour savoir si l'alerte est récente (< 24h)
     */
    public function getEstRecenteAttribute()
    {
        return $this->created_at->isAfter(Carbon::now()->subDay());
    }

    /**
     * Méthode pour marquer une alerte comme traitée
     */
    public function marquerCommeTraitee(?User $user = null)
    {
        $this->update([
            'statut' => 'traitee',
            'date_traitement' => now(),
            'traite_par' => $user?->id
        ]);
    }

    /**
     * Méthode pour ignorer une alerte
     */
    public function ignorer(?User $user = null)
    {
        $this->update([
            'statut' => 'ignoree',
            'date_traitement' => now(),
            'traite_par' => $user?->id
        ]);
    }

    /**
     * Méthode pour réactiver une alerte
     */
    public function reactiver()
    {
        $this->update([
            'statut' => 'active',
            'date_traitement' => null,
            'traite_par' => null
        ]);
    }

    /**
     * Détermine le niveau d'urgence selon les jours restants pour péremption
     */
    public static function determinerNiveauUrgencePeremption(int $joursRestants): string
    {
        return match(true) {
            $joursRestants <= 30 => 'critical',
            $joursRestants <= 60 => 'danger',
            $joursRestants <= 90 => 'warning',
            default => 'info'
        };
    }

    /**
     * Génère un titre automatique selon le type d'alerte
     */
    public static function genererTitre(string $type, $contexte = null): string
    {
        return match($type) {
            'peremption' => "Péremption proche - {$contexte['produit']} (Lot {$contexte['lot']})",
            'stock_bas' => "Stock bas - {$contexte['produit']}",
            'lot_quarantaine' => "Lot en quarantaine - {$contexte['produit']} (Lot {$contexte['lot']})",
            'produit_expire' => "Produit expiré - {$contexte['produit']} (Lot {$contexte['lot']})",
            default => "Alerte système"
        };
    }
}
