<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class RegistrePerime extends Model
{
    use HasFactory;

    protected $fillable = [
        'lot_id',
        'produit_id',
        'numero_lot',
        'date_peremption',
        'quantite_perimee',
        'valeur_perimee',
        'action_realisee',
        'date_action',
        'responsable_id',
        'observations',
        'numero_bordereau',
        'bordereau_signe'
    ];

    protected $casts = [
        'date_peremption' => 'date',
        'date_action' => 'date',
        'valeur_perimee' => 'decimal:2',
        'quantite_perimee' => 'integer',
        'bordereau_signe' => 'boolean'
    ];

    protected $attributes = [
        'action_realisee' => 'en_attente',
        'bordereau_signe' => false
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
     * Relation avec l'utilisateur responsable
     */
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    /**
     * Scope pour les périmés en attente de traitement
     */
    public function scopeEnAttente($query)
    {
        return $query->where('action_realisee', 'en_attente');
    }

    /**
     * Scope pour les périmés en quarantaine
     */
    public function scopeEnQuarantaine($query)
    {
        return $query->where('action_realisee', 'quarantaine');
    }

    /**
     * Scope pour les périmés traités (retour/destruction)
     */
    public function scopeTraites($query)
    {
        return $query->whereIn('action_realisee', ['retour_fournisseur', 'destruction']);
    }

    /**
     * Scope pour une période donnée
     */
    public function scopePeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_peremption', [$dateDebut, $dateFin]);
    }

    /**
     * Scope pour les bordereau signés
     */
    public function scopeBordereauSigne($query)
    {
        return $query->where('bordereau_signe', true);
    }

    /**
     * Attribut calculé pour le statut d'urgence
     */
    public function getStatutUrgenceAttribute()
    {
        $joursDepuisPeremption = Carbon::now()->diffInDays($this->date_peremption);

        return match(true) {
            $joursDepuisPeremption > 90 => 'critique',
            $joursDepuisPeremption > 30 => 'urgent',
            $joursDepuisPeremption > 7 => 'attention',
            default => 'normal'
        };
    }

    /**
     * Attribut calculé pour la classe CSS selon l'action
     */
    public function getClasseActionAttribute()
    {
        return match($this->action_realisee) {
            'en_attente' => 'bg-yellow-100 border-yellow-500 text-yellow-800',
            'quarantaine' => 'bg-orange-100 border-orange-500 text-orange-800',
            'retour_fournisseur' => 'bg-blue-100 border-blue-500 text-blue-800',
            'destruction' => 'bg-red-100 border-red-500 text-red-800',
            default => 'bg-gray-100 border-gray-500 text-gray-800'
        };
    }

    /**
     * Attribut calculé pour l'icône selon l'action
     */
    public function getIconeActionAttribute()
    {
        return match($this->action_realisee) {
            'en_attente' => '⏳',
            'quarantaine' => '🚫',
            'retour_fournisseur' => '↩️',
            'destruction' => '💀',
            default => '❓'
        };
    }

    /**
     * Attribut calculé pour le libellé de l'action
     */
    public function getLibelleActionAttribute()
    {
        return match($this->action_realisee) {
            'en_attente' => 'En attente',
            'quarantaine' => 'En quarantaine',
            'retour_fournisseur' => 'Retour fournisseur',
            'destruction' => 'Destruction',
            default => 'Inconnu'
        };
    }

    /**
     * Attribut calculé pour savoir si le bordereau est requis
     */
    public function getBordereauRequisAttribute()
    {
        return in_array($this->action_realisee, ['retour_fournisseur', 'destruction']);
    }

    /**
     * Attribut calculé pour les jours depuis péremption
     */
    public function getJoursDepuisPeremptionAttribute()
    {
        return Carbon::now()->diffInDays($this->date_peremption);
    }

    /**
     * Méthode pour mettre en quarantaine
     */
    public function mettreEnQuarantaine(User $responsable, string $observations = null)
    {
        $this->update([
            'action_realisee' => 'quarantaine',
            'date_action' => now(),
            'responsable_id' => $responsable->id,
            'observations' => $observations
        ]);

        // Mettre à jour le statut du lot
        $this->lot->update(['statut' => 'quarantaine']);
    }

    /**
     * Méthode pour marquer pour retour fournisseur
     */
    public function marquerPourRetour(User $responsable, string $observations = null)
    {
        $this->update([
            'action_realisee' => 'retour_fournisseur',
            'date_action' => now(),
            'responsable_id' => $responsable->id,
            'observations' => $observations
        ]);
    }

    /**
     * Méthode pour marquer pour destruction
     */
    public function marquerPourDestruction(User $responsable, string $observations = null)
    {
        $this->update([
            'action_realisee' => 'destruction',
            'date_action' => now(),
            'responsable_id' => $responsable->id,
            'observations' => $observations
        ]);
    }

    /**
     * Méthode pour associer un bordereau
     */
    public function associerBordereau(string $numeroBordereau, bool $signe = false)
    {
        $this->update([
            'numero_bordereau' => $numeroBordereau,
            'bordereau_signe' => $signe
        ]);
    }

    /**
     * Méthode statique pour créer un enregistrement depuis un lot expiré
     */
    public static function creerDepuisLotExpire(Lot $lot, User $responsable): self
    {
        return self::create([
            'lot_id' => $lot->id,
            'produit_id' => $lot->produit_id,
            'numero_lot' => $lot->numero_lot,
            'date_peremption' => $lot->date_peremption,
            'quantite_perimee' => $lot->quantite_actuelle,
            'valeur_perimee' => $lot->quantite_actuelle * $lot->prix_achat,
            'action_realisee' => 'en_attente',
            'responsable_id' => $responsable->id,
            'observations' => 'Créé automatiquement - lot expiré détecté'
        ]);
    }

    /**
     * Calcule la valeur totale des périmés pour une période
     */
    public static function calculerValeurTotalePeriode($dateDebut, $dateFin): float
    {
        return self::periode($dateDebut, $dateFin)->sum('valeur_perimee');
    }

    /**
     * Statistiques par action pour une période
     */
    public static function statistiquesParAction($dateDebut, $dateFin): array
    {
        return self::periode($dateDebut, $dateFin)
            ->selectRaw('action_realisee, COUNT(*) as count, SUM(valeur_perimee) as valeur_totale')
            ->groupBy('action_realisee')
            ->get()
            ->pluck(['count', 'valeur_totale'], 'action_realisee')
            ->toArray();
    }
}
