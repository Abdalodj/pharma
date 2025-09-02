<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;
    protected $table = 'fournisseurs';

    protected $fillable = [
        'nom',
        'contact_principal',
        'email',
        'telephone',
        'adresse',
        'notes',
        'code_fournisseur',
        'statut'
    ];

    protected $casts = [
        'statut' => 'string',
    ];

    /**
     * Relation avec les lots
     */
    public function lots(): HasMany
    {
        return $this->hasMany(Lot::class);
    }

    /**
     * Scope pour les fournisseurs actifs
     */
    public function scopeActif($query)
    {
        return $query->where('statut', 'actif');
    }
}
