<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Parametre extends Model
{
    use HasFactory;

    protected $fillable = [
        'cle',
        'valeur',
        'type',
        'categorie',
        'libelle',
        'description',
        'options',
        'validation',
        'ordre',
        'modifiable',
        'visible'
    ];

    protected $casts = [
        'options' => 'array',
        'validation' => 'array',
        'modifiable' => 'boolean',
        'visible' => 'boolean'
    ];

    /**
     * Scopes
     */
    public function scopeParCategorie($query, string $categorie)
    {
        return $query->where('categorie', $categorie);
    }

    public function scopeModifiables($query)
    {
        return $query->where('modifiable', true);
    }

    public function scopeVisibles($query)
    {
        return $query->where('visible', true);
    }

    public function scopeOrdonnes($query)
    {
        return $query->orderBy('ordre')->orderBy('libelle');
    }

    /**
     * Accesseurs
     */
    public function getValeurFormateeAttribute()
    {
        return $this->formatValeur($this->valeur, $this->type);
    }

    /**
     * Méthodes statiques pour récupérer les valeurs
     */
    public static function get(string $cle, $defaut = null)
    {
        $cacheKey = "parametre.{$cle}";

        return Cache::remember($cacheKey, 3600, function () use ($cle, $defaut) {
            $parametre = static::where('cle', $cle)->first();

            if (!$parametre) {
                return $defaut;
            }

            return static::formatValeur($parametre->valeur, $parametre->type);
        });
    }

    public static function set(string $cle, $valeur): bool
    {
        $parametre = static::where('cle', $cle)->first();

        if (!$parametre || !$parametre->modifiable) {
            return false;
        }

        $valeurFormatee = static::preparerValeur($valeur, $parametre->type);

        $parametre->update(['valeur' => $valeurFormatee]);

        // Vider le cache
        Cache::forget("parametre.{$cle}");

        return true;
    }

    public static function getParCategorie(string $categorie): array
    {
        $cacheKey = "parametres.categorie.{$categorie}";

        return Cache::remember($cacheKey, 3600, function () use ($categorie) {
            $parametres = static::parCategorie($categorie)
                ->visibles()
                ->ordonnes()
                ->get();

            $result = [];
            foreach ($parametres as $parametre) {
                $result[$parametre->cle] = $parametre->valeur_formatee;
            }

            return $result;
        });
    }

    /**
     * Méthodes de formatage
     */
    private static function formatValeur($valeur, string $type)
    {
        return match($type) {
            'int' => (int) $valeur,
            'float' => (float) $valeur,
            'bool' => filter_var($valeur, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($valeur, true),
            'array' => is_string($valeur) ? json_decode($valeur, true) : $valeur,
            default => $valeur,
        };
    }

    private static function preparerValeur($valeur, string $type): string
    {
        return match($type) {
            'json', 'array' => json_encode($valeur),
            'bool' => $valeur ? '1' : '0',
            default => (string) $valeur,
        };
    }

    /**
     * Validation de la valeur selon le type
     */
    public function validerValeur($valeur): bool
    {
        // Validation selon le type
        $valide = match($this->type) {
            'int' => is_numeric($valeur),
            'float' => is_numeric($valeur),
            'bool' => in_array($valeur, ['0', '1', true, false, 'true', 'false']),
            'json' => json_decode($valeur) !== null,
            default => true,
        };

        if (!$valide) {
            return false;
        }

        // Validation avec les règles Laravel si définies
        if ($this->validation) {
            $validator = validator(['valeur' => $valeur], ['valeur' => $this->validation]);
            return !$validator->fails();
        }

        return true;
    }

    /**
     * Vider tout le cache des paramètres
     */
    public static function viderCache(): void
    {
        Cache::flush();
    }

    /**
     * Événements du modèle
     */
    protected static function booted()
    {
        static::saved(function ($parametre) {
            Cache::forget("parametre.{$parametre->cle}");
            Cache::forget("parametres.categorie.{$parametre->categorie}");
        });

        static::deleted(function ($parametre) {
            Cache::forget("parametre.{$parametre->cle}");
            Cache::forget("parametres.categorie.{$parametre->categorie}");
        });
    }
}
