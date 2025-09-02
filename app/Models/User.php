<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'avatar',
        'password',
        'role',
        'actif',
        'derniere_connexion',
        'permissions',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
            'derniere_connexion' => 'datetime',
            'permissions' => 'array',
        ];
    }

    /**
     * Vérifier si l'utilisateur a un rôle spécifique
     */
    public function hasRole($role): bool
    {
        return $this->role === $role;
    }

    /**
     * Vérifier si l'utilisateur est gérant
     */
    public function isGerante(): bool
    {
        return $this->role === 'gerante';
    }

    /**
     * Vérifier si l'utilisateur est assistant
     */
    public function isAssistant(): bool
    {
        return $this->role === 'assistant';
    }

    /**
     * Scope pour les utilisateurs actifs
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Obtenir l'URL de l'avatar de l'utilisateur
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::exists('public/' . $this->avatar)) {
            return Storage::url($this->avatar);
        }

        // Retourner un avatar par défaut basé sur les initiales
        return $this->getDefaultAvatarUrl();
    }

    /**
     * Obtenir les initiales de l'utilisateur pour l'avatar par défaut
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name ?? 'User');
        $initials = '';

        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
            if (strlen($initials) >= 2) break;
        }

        return $initials ?: 'U';
    }

    /**
     * Générer une URL d'avatar par défaut
     */
    protected function getDefaultAvatarUrl(): string
    {
        // Utiliser un service comme Gravatar ou UI Avatars
        $initials = urlencode($this->initials);
        return "https://ui-avatars.com/api/?name={$initials}&size=128&background=696cff&color=ffffff&bold=true";
    }

    /**
     * Vérifier si l'utilisateur a un avatar personnalisé
     */
    public function hasCustomAvatar(): bool
    {
        return !empty($this->avatar) && Storage::exists('public/' . $this->avatar);
    }
}
