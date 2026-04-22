<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

/**
 * Modèle Utilisateur.
 * Table : utilisateur
 */
class Utilisateur extends Authenticatable implements JWTSubject
{
    use Notifiable;

    // Pointe vers la table existante
    protected $table = 'utilisateur';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'role',
        'tel',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // ─── JWT ──────────────────────────────────────────────────────────────────

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    /**
     * Formations créées par ce formateur.
     */
    public function formations()
    {
        return $this->hasMany(Formation::class, 'id_formateur');
    }

    /**
     * Inscriptions de cet apprenant.
     */
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'id_utilisateur');
    }
}