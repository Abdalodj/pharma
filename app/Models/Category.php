<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;
    protected $table = 'categories';

    protected $fillable = [
        'nom',
        'description',
        'code',
        'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    /**
     * Relation avec les produits
     */
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class, 'category_id');
    }

    /**
     * Scope pour les catégories actives
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }
}
