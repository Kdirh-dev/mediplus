<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pharmacie;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Vente;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_pharmacies' => Pharmacie::count(),
            'total_pharmaciens' => User::pharmaciens()->count(),
            'total_clients' => User::clients()->count(),
            'ventes_du_jour' => Vente::today()->count(),
            'reservations_en_attente' => Reservation::enAttente()->count(),
            'pharmacies_de_garde' => Pharmacie::deGarde()->count(),
            'chiffre_affaires_jour' => Vente::today()->sum('montant_total'),
            'chiffre_affaires_mois' => Vente::whereMonth('created_at', now()->month)->sum('montant_total'),
        ];

        // Réservations récentes
        $recentReservations = Reservation::with(['user', 'pharmacie', 'medicament'])
            ->latest()
            ->take(10)
            ->get();

        // Ventes récentes
        $recentVentes = Vente::with(['pharmacie', 'user'])
            ->latest()
            ->take(10)
            ->get();

        // Statistiques des ventes des 7 derniers jours
        $ventes7Jours = $this->getVentes7Jours();

        // Pharmacies récemment ajoutées
        $recentPharmacies = Pharmacie::with('gardes')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentReservations',
            'recentVentes',
            'ventes7Jours',
            'recentPharmacies'
        ));
    }

    private function getVentes7Jours()
    {
        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dates->push([
                'date' => $date->format('d/m'),
                'ventes' => Vente::whereDate('created_at', $date)->count(),
                'chiffre_affaires' => Vente::whereDate('created_at', $date)->sum('montant_total')
            ]);
        }

        return $dates;
    }
}
