<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pharmacie_id',
        'medicament_id',
        'quantite',
        'statut',
        'date_recuperation',
        'notes',
    ];

    protected $casts = [
        'date_recuperation' => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pharmacie()
    {
        return $this->belongsTo(Pharmacie::class);
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }

    // Scopes
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeConfirmees($query)
    {
        return $query->where('statut', 'confirmee');
    }

    public function scopeRecuperees($query)
    {
        return $query->where('statut', 'recuperee');
    }

    public function scopeAnnulees($query)
    {
        return $query->where('statut', 'annulee');
    }

    // ✅ NOUVEAU : Scope pour les réservations d'une pharmacie
    public function scopeForPharmacie($query, $pharmacieId)
    {
        return $query->where('pharmacie_id', $pharmacieId);
    }

    // Méthodes utilitaires
    public function confirmer()
    {
        $this->update(['statut' => 'confirmee']);
    }

    public function annuler()
    {
        $this->update(['statut' => 'annulee']);
    }

    public function marquerRecuperee()
    {
        $this->update([
            'statut' => 'recuperee',
            'date_recuperation' => now(),
        ]);
    }

    public function peutEtreAnnulee()
    {
        return in_array($this->statut, ['en_attente', 'confirmee']);
    }

    // ✅ NOUVEAU : Vérifier si la réservation peut être confirmée
    public function peutEtreConfirmee()
    {
        return $this->statut === 'en_attente';
    }
}
