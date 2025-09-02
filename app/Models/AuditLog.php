<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_type',
        'model_type',
        'model_id',
        'user_id',
        'user_email',
        'user_role',
        'old_values',
        'new_values',
        'metadata',
        'action',
        'ip_address',
        'user_agent',
        'session_id',
        'risk_level',
        'description',
        'sensitive_data'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'metadata' => 'array',
        'sensitive_data' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Crypter les données sensibles avant enregistrement
     */
    public function setOldValuesAttribute($value): void
    {
        if ($this->sensitive_data && $value) {
            $this->attributes['old_values'] = Crypt::encryptString(json_encode($value));
        } else {
            $this->attributes['old_values'] = $value ? json_encode($value) : null;
        }
    }

    /**
     * Décrypter les données sensibles lors de la lecture
     */
    public function getOldValuesAttribute($value): ?array
    {
        if (!$value) return null;

        if ($this->sensitive_data) {
            try {
                return json_decode(Crypt::decryptString($value), true);
            } catch (\Exception $e) {
                return null; // Si décryptage échoue, retourner null
            }
        }

        return json_decode($value, true);
    }

    /**
     * Crypter les nouvelles valeurs si sensibles
     */
    public function setNewValuesAttribute($value): void
    {
        if ($this->sensitive_data && $value) {
            $this->attributes['new_values'] = Crypt::encryptString(json_encode($value));
        } else {
            $this->attributes['new_values'] = $value ? json_encode($value) : null;
        }
    }

    /**
     * Décrypter les nouvelles valeurs
     */
    public function getNewValuesAttribute($value): ?array
    {
        if (!$value) return null;

        if ($this->sensitive_data) {
            try {
                return json_decode(Crypt::decryptString($value), true);
            } catch (\Exception $e) {
                return null;
            }
        }

        return json_decode($value, true);
    }

    /**
     * Scope pour filtrer par niveau de risque
     */
    public function scopeRiskLevel($query, string $level)
    {
        return $query->where('risk_level', $level);
    }

    /**
     * Scope pour filtrer par type d'événement
     */
    public function scopeEventType($query, string $type)
    {
        return $query->where('event_type', $type);
    }

    /**
     * Scope pour les actions sensibles
     */
    public function scopeSensitive($query)
    {
        return $query->where('sensitive_data', true);
    }

    /**
     * Scope pour une période donnée
     */
    public function scopePeriod($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }

    /**
     * Obtenir un résumé formaté de l'audit
     */
    public function getSummaryAttribute(): string
    {
        $summary = ucfirst($this->action) . ' sur ' . class_basename($this->model_type ?? 'Système');

        if ($this->model_id) {
            $summary .= " (ID: {$this->model_id})";
        }

        return $summary . " par {$this->user_email}";
    }

    /**
     * Vérifier si l'action est critique
     */
    public function isCritical(): bool
    {
        return in_array($this->risk_level, ['high', 'critical']);
    }

    /**
     * Obtenir l'icône basée sur le type d'événement
     */
    public function getIconAttribute(): string
    {
        return match($this->event_type) {
            'login' => 'fas fa-sign-in-alt',
            'logout' => 'fas fa-sign-out-alt',
            'crud' => 'fas fa-edit',
            'export' => 'fas fa-download',
            'config' => 'fas fa-cog',
            'backup' => 'fas fa-save',
            'security' => 'fas fa-shield-alt',
            default => 'fas fa-info-circle'
        };
    }

    /**
     * Obtenir la couleur basée sur le niveau de risque
     */
    public function getColorClassAttribute(): string
    {
        return match($this->risk_level) {
            'low' => 'text-green-600',
            'medium' => 'text-yellow-600',
            'high' => 'text-orange-600',
            'critical' => 'text-red-600',
            default => 'text-gray-600'
        };
    }
}
