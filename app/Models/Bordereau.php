<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Bordereau extends Model
{
    use HasFactory;

    protected $table = 'bordereaux';

    protected $fillable = [
        'numero_bordereau',
        'type_operation',
        'date_bordereau',
        'responsable_id',
        'fournisseur_id',
        'motif',
        'statut',
        'observations',
        'valeur_totale',
        'date_signature',
        'signataire',
        'piece_jointe',
        'numero_reception_retour'
    ];

    protected $casts = [
        'date_bordereau' => 'date',
        'date_signature' => 'datetime',
        'valeur_totale' => 'decimal:2'
    ];

    protected $attributes = [
        'statut' => 'en_preparation',
        'type_operation' => 'destruction'
    ];

    /**
     * Relation avec l'utilisateur responsable
     */
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    /**
     * Relation avec le fournisseur (pour les retours)
     */
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /**
     * Relation avec les détails du bordereau
     */
    public function details(): HasMany
    {
        return $this->hasMany(BordereauDetail::class);
    }

    /**
     * Scope pour les bordereaux de destruction
     */
    public function scopeDestruction($query)
    {
        return $query->where('type_operation', 'destruction');
    }

    /**
     * Scope pour les bordereaux de retour
     */
    public function scopeRetour($query)
    {
        return $query->where('type_operation', 'retour_fournisseur');
    }

    /**
     * Scope pour les bordereaux en préparation
     */
    public function scopeEnPreparation($query)
    {
        return $query->where('statut', 'en_preparation');
    }

    /**
     * Scope pour les bordereaux validés
     */
    public function scopeValides($query)
    {
        return $query->where('statut', 'valide');
    }

    /**
     * Scope pour les bordereaux signés
     */
    public function scopeSignes($query)
    {
        return $query->where('statut', 'signe');
    }

    /**
     * Scope pour les bordereaux exécutés
     */
    public function scopeExecutes($query)
    {
        return $query->where('statut', 'execute');
    }

    /**
     * Scope pour une période donnée
     */
    public function scopePeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_bordereau', [$dateDebut, $dateFin]);
    }

    /**
     * Attribut calculé pour le statut avec icône
     */
    public function getStatutAvecIconeAttribute()
    {
        return match($this->statut) {
            'en_preparation' => '📝 En préparation',
            'valide' => '✅ Validé',
            'signe' => '✍️ Signé',
            'execute' => '🏁 Exécuté',
            'annule' => '❌ Annulé',
            default => '❓ Inconnu'
        };
    }

    /**
     * Attribut calculé pour la classe CSS selon le statut
     */
    public function getClasseStatutAttribute()
    {
        return match($this->statut) {
            'en_preparation' => 'bg-yellow-100 border-yellow-500 text-yellow-800',
            'valide' => 'bg-green-100 border-green-500 text-green-800',
            'signe' => 'bg-blue-100 border-blue-500 text-blue-800',
            'execute' => 'bg-purple-100 border-purple-500 text-purple-800',
            'annule' => 'bg-red-100 border-red-500 text-red-800',
            default => 'bg-gray-100 border-gray-500 text-gray-800'
        };
    }

    /**
     * Attribut calculé pour le type d'opération avec icône
     */
    public function getTypeAvecIconeAttribute()
    {
        return match($this->type_operation) {
            'destruction' => '💀 Destruction',
            'retour_fournisseur' => '↩️ Retour fournisseur',
            default => '❓ Inconnu'
        };
    }

    /**
     * Attribut calculé pour le nombre de produits
     */
    public function getNombreProduitsAttribute()
    {
        return $this->details()->count();
    }

    /**
     * Attribut calculé pour la quantité totale
     */
    public function getQuantiteTotaleAttribute()
    {
        return $this->details()->sum('quantite');
    }

    /**
     * Attribut calculé pour savoir si le bordereau peut être modifié
     */
    public function getModifiableAttribute()
    {
        return in_array($this->statut, ['en_preparation', 'valide']);
    }

    /**
     * Attribut calculé pour savoir si le bordereau peut être signé
     */
    public function getSignableAttribute()
    {
        return $this->statut === 'valide';
    }

    /**
     * Attribut calculé pour savoir si le bordereau peut être exécuté
     */
    public function getExecutableAttribute()
    {
        return $this->statut === 'signe';
    }

    /**
     * Méthode pour générer un numéro de bordereau automatique
     */
    public static function genererNumero(string $typeOperation): string
    {
        $prefix = $typeOperation === 'destruction' ? 'DEST' : 'RET';
        $annee = date('Y');
        $mois = date('m');

        $dernierNumero = self::where('type_operation', $typeOperation)
            ->where('numero_bordereau', 'LIKE', "{$prefix}-{$annee}{$mois}-%")
            ->orderBy('numero_bordereau', 'desc')
            ->first();

        if ($dernierNumero) {
            $parts = explode('-', $dernierNumero->numero_bordereau);
            $sequence = intval(end($parts)) + 1;
        } else {
            $sequence = 1;
        }

        return sprintf('%s-%s%s-%04d', $prefix, $annee, $mois, $sequence);
    }

    /**
     * Méthode pour valider le bordereau
     */
    public function valider(User $validateur, string $observations = null)
    {
        if ($this->statut !== 'en_preparation') {
            throw new \Exception('Seuls les bordereaux en préparation peuvent être validés');
        }

        $this->update([
            'statut' => 'valide',
            'observations' => $observations
        ]);

        // Calculer la valeur totale
        $this->calculerValeurTotale();
    }

    /**
     * Méthode pour signer le bordereau
     */
    public function signer(string $signataire, string $observations = null)
    {
        if ($this->statut !== 'valide') {
            throw new \Exception('Seuls les bordereaux validés peuvent être signés');
        }

        $this->update([
            'statut' => 'signe',
            'date_signature' => now(),
            'signataire' => $signataire,
            'observations' => $observations
        ]);
    }

    /**
     * Méthode pour exécuter le bordereau
     */
    public function executer(User $executeur, string $observations = null)
    {
        if ($this->statut !== 'signe') {
            throw new \Exception('Seuls les bordereaux signés peuvent être exécutés');
        }

        $this->update([
            'statut' => 'execute',
            'observations' => $observations
        ]);

        // Mettre à jour les lots concernés
        foreach ($this->details as $detail) {
            if ($this->type_operation === 'destruction') {
                $detail->lot->update(['statut' => 'detruit']);
            } else {
                $detail->lot->update(['statut' => 'retourne']);
            }
        }
    }

    /**
     * Méthode pour annuler le bordereau
     */
    public function annuler(User $annulateur, string $motif)
    {
        if (!in_array($this->statut, ['en_preparation', 'valide'])) {
            throw new \Exception('Les bordereaux signés ou exécutés ne peuvent pas être annulés');
        }

        $this->update([
            'statut' => 'annule',
            'observations' => "Annulé par {$annulateur->name}: {$motif}"
        ]);
    }

    /**
     * Méthode pour calculer la valeur totale
     */
    public function calculerValeurTotale()
    {
        $valeurTotale = $this->details()
            ->join('lots', 'bordereau_details.lot_id', '=', 'lots.id')
            ->selectRaw('SUM(bordereau_details.quantite * lots.prix_achat) as total')
            ->value('total') ?? 0;

        $this->update(['valeur_totale' => $valeurTotale]);
    }

    /**
     * Méthode pour ajouter un produit au bordereau
     */
    public function ajouterProduit(Lot $lot, int $quantite, string $observations = null)
    {
        if (!$this->modifiable) {
            throw new \Exception('Ce bordereau ne peut plus être modifié');
        }

        return $this->details()->create([
            'lot_id' => $lot->id,
            'produit_id' => $lot->produit_id,
            'numero_lot' => $lot->numero_lot,
            'quantite' => $quantite,
            'prix_unitaire' => $lot->prix_achat,
            'observations' => $observations
        ]);
    }

    /**
     * Statistiques par type d'opération pour une période
     */
    public static function statistiquesParType($dateDebut, $dateFin): array
    {
        return self::periode($dateDebut, $dateFin)
            ->selectRaw('type_operation, COUNT(*) as count, SUM(valeur_totale) as valeur_totale')
            ->groupBy('type_operation')
            ->get()
            ->pluck(['count', 'valeur_totale'], 'type_operation')
            ->toArray();
    }

    /**
     * Statistiques par statut pour une période
     */
    public static function statistiquesParStatut($dateDebut, $dateFin): array
    {
        return self::periode($dateDebut, $dateFin)
            ->selectRaw('statut, COUNT(*) as count')
            ->groupBy('statut')
            ->get()
            ->pluck('count', 'statut')
            ->toArray();
    }
}
