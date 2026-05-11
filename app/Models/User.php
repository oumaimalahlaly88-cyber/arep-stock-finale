<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'statut',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Vérifier si l'utilisateur est Admin
    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    // Vérifier si l'utilisateur est Actif
    public function isActif(): bool
    {
        return $this->statut === 'Actif';
    }

    // Vérifier si l'utilisateur peut se connecter (Actif ET (Admin ou Utilisateur))
    public function canLogin(): bool
    {
        return $this->statut === 'Actif';
    }
}