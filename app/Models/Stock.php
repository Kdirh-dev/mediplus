<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacie_id',
        'medicament_id',
        'quantite',
        'prix_vente',
        'date_expiration',
        'seuil_alerte',
    ];

    protected $casts = [
        'date_expiration' => 'date',
        'prix_vente' => 'decimal:2',
    ];

    // Relations
    public function pharmacie()
    {
        return $this->belongsTo(Pharmacie::class);
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }

    // Scopes
    public function scopeEnAlerte($query)
    {
        return $query->where('quantite', '<=', \DB::raw('seuil_alerte'))
                    ->where('quantite', '>', 0);
    }

    public function scopePerimes($query)
    {
        return $query->where('date_expiration', '<', now());
    }

    public function scopeBientotPerimes($query, $jours = 30)
    {
        return $query->whereBetween('date_expiration', [now(), now()->addDays($jours)]);
    }

    public function scopeEnStock($query)
    {
        return $query->where('quantite', '>', 0);
    }

    // ✅ NOUVEAU : Scope pour les stocks d'une pharmacie
    public function scopeForPharmacie($query, $pharmacieId)
    {
        return $query->where('pharmacie_id', $pharmacieId);
    }

    // ✅ NOUVEAU : Scope pour les stocks avec quantité positive
    public function scopeDisponibles($query)
    {
        return $query->where('quantite', '>', 0);
    }

    // Méthodes utilitaires
    public function estEnAlerte()
    {
        return $this->quantite <= $this->seuil_alerte && $this->quantite > 0;
    }

    public function estPerime()
    {
        return $this->date_expiration < now();
    }

    public function joursAvantExpiration()
    {
        return (int) now()->diffInDays($this->date_expiration, false);
    }

    // ✅ NOUVEAU : Vérifier si le stock est faible
    public function getEstFaibleAttribute()
    {
        return $this->estEnAlerte();
    }

    // ✅ NOUVEAU : Vérifier si le stock est épuisé
    public function getEstEpuiseAttribute()
    {
        return $this->quantite == 0;
    }
}
