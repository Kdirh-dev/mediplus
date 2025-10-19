<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'forme_galenique',
        'dosage',
        'category_id',
        'est_prescription',
    ];

    protected $casts = [
        'est_prescription' => 'boolean',
    ];

    // Relations
    public function category()
    {
        return $this->belongsTo(Category::class);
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
        return $this->belongsToMany(Vente::class, 'vente_medicament')
                    ->withPivot('quantite', 'prix_unitaire', 'sous_total')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeSansPrescription($query)
    {
        return $query->where('est_prescription', false);
    }

    public function scopeAvecPrescription($query)
    {
        return $query->where('est_prescription', true);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('nom', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    }
}
