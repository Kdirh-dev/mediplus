<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pharmacie extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'adresse',
        'ville',
        'quartier',
        'telephone',
        'email',
        'latitude',
        'longitude',
        'heure_ouverture',
        'heure_fermeture',
        'est_actif',
    ];

    protected $casts = [
        'heure_ouverture' => 'datetime',
        'heure_fermeture' => 'datetime',
        'est_actif' => 'boolean',
    ];

    // Relations
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    public function gardes()
    {
        return $this->hasMany(Garde::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('est_actif', true);
    }

    public function scopeDeGarde($query)
    {
        return $query->whereHas('gardes', function ($q) {
            $q->where('est_active', true)
                ->where('date_debut', '<=', now())
                ->where('date_fin', '>=', now());
        });
    }

    public function scopeByVille($query, $ville)
    {
        return $query->where('ville', $ville);
    }

    // Méthodes utilitaires
    public function getStockForMedicament($medicamentId)
    {
        return $this->stocks()->where('medicament_id', $medicamentId)->first();
    }

    public function hasEnoughStock($medicamentId, $quantite)
    {
        $stock = $this->getStockForMedicament($medicamentId);

        return $stock && $stock->quantite >= $quantite;
    }

    public function getStocksDisponiblesAttribute()
    {
        return $this->stocks()->where('quantite', '>', 0)->count();
    }
}
