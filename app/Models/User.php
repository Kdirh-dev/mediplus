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
        'pharmacie_id',
        'telephone',
        'adresse',
        'is_active', // ✅ AJOUT pour gérer l'état actif/inactif
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $attributes = [
        'is_active' => true, // ✅ Par défaut actif
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean', // ✅ CAST pour le statut actif
        ];
    }

    // Relations
    public function pharmacie()
    {
        return $this->belongsTo(Pharmacie::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    // Scopes pour les rôles
    public function scopeClients($query)
    {
        return $query->where('role', 'client');
    }

    public function scopePharmaciens($query)
    {
        return $query->where('role', 'pharmacien');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helpers
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPharmacien()
    {
        return $this->role === 'pharmacien';
    }

    public function isClient()
    {
        return $this->role === 'client';
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    // ✅ NOUVEAU : Vérification si l'utilisateur a une pharmacie
    public function hasPharmacie()
    {
        return $this->pharmacie_id !== null;
    }

    // ✅ NOUVEAU : Vérification si l'utilisateur est actif
    public function isActive()
    {
        return $this->is_active === true;
    }
}
