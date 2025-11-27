<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_vente',
        'pharmacie_id',
        'user_id',
        'nom_client',
        'montant_total',
        'mode_paiement',
        'reference_paiement',
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
    ];

    // Relations
    public function pharmacie()
    {
        return $this->belongsTo(Pharmacie::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medicaments()
    {
        return $this->belongsToMany(Medicament::class, 'vente_medicament')
            ->withPivot('quantite', 'prix_unitaire', 'sous_total')
            ->withTimestamps();
    }

    // Boot method pour générer le numéro de vente
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($vente) {
            $vente->numero_vente = 'VNT-'.date('Ymd').'-'.str_pad(static::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        });
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
    }

    // ✅ NOUVEAU : Scope pour les ventes d'une pharmacie
    public function scopeForPharmacie($query, $pharmacieId)
    {
        return $query->where('pharmacie_id', $pharmacieId);
    }

    // Méthodes utilitaires
    public function ajouterMedicament($medicamentId, $quantite, $prixUnitaire)
    {
        $this->medicaments()->attach($medicamentId, [
            'quantite' => $quantite,
            'prix_unitaire' => $prixUnitaire,
            'sous_total' => $quantite * $prixUnitaire,
        ]);

        $this->recalculerMontantTotal();
    }

    public function recalculerMontantTotal()
    {
        $this->montant_total = $this->medicaments->sum('pivot.sous_total');
        $this->save();
    }

    // ✅ NOUVEAU : Obtenir le nombre d'articles vendus
    public function getNombreArticlesAttribute()
    {
        return $this->medicaments->sum('pivot.quantite');
    }

    // ✅ NOUVEAU : Vérifier si la vente est récente (moins de 24h)
    public function getEstRecenteAttribute()
    {
        return $this->created_at->gt(now()->subDay());
    }
}
