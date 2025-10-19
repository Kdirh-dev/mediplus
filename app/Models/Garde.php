<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Garde extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacie_id',
        'date_debut',
        'date_fin',
        'notes',
        'est_active',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'est_active' => 'boolean',
    ];

    // Relations
    public function pharmacie()
    {
        return $this->belongsTo(Pharmacie::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('est_active', true);
    }

    public function scopeEnCours($query)
    {
        return $query->where('date_debut', '<=', now())
                    ->where('date_fin', '>=', now());
    }

    public function scopeFuture($query)
    {
        return $query->where('date_debut', '>', now());
    }

    public function scopePassee($query)
    {
        return $query->where('date_fin', '<', now());
    }

    // Méthodes utilitaires
    public function estEnCours()
    {
        return $this->est_active &&
               $this->date_debut <= now() &&
               $this->date_fin >= now();
    }

    public function activer()
    {
        $this->update(['est_active' => true]);
    }

    public function desactiver()
    {
        $this->update(['est_active' => false]);
    }
}
