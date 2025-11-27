<?php

namespace App\Http\Controllers\Pharmacien;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Stock;
use App\Models\Vente;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $pharmacie = Auth::user()->pharmacie;

        $stats = [
            'stocks_alerte' => Stock::where('pharmacie_id', $pharmacie->id)
                ->enAlerte()
                ->count(),
            'ventes_du_jour' => Vente::where('pharmacie_id', $pharmacie->id)
                ->today()
                ->count(),
            'reservations_en_attente' => Reservation::where('pharmacie_id', $pharmacie->id)
                ->enAttente()
                ->count(),
            'chiffre_affaires_jour' => Vente::where('pharmacie_id', $pharmacie->id)
                ->today()
                ->sum('montant_total'),
            'chiffre_affaires_mois' => Vente::where('pharmacie_id', $pharmacie->id)
                ->whereMonth('created_at', now()->month)
                ->sum('montant_total'),
            'total_stocks' => Stock::where('pharmacie_id', $pharmacie->id)->count(),
        ];

        $stocksAlerte = Stock::with('medicament')
            ->where('pharmacie_id', $pharmacie->id)
            ->enAlerte()
            ->get();

        $reservationsRecentes = Reservation::with(['user', 'medicament'])
            ->where('pharmacie_id', $pharmacie->id)
            ->latest()
            ->take(10)
            ->get();

        $ventesRecentes = Vente::with(['user', 'medicaments'])
            ->where('pharmacie_id', $pharmacie->id)
            ->latest()
            ->take(5)
            ->get();

        // Statistiques des ventes de la semaine
        $ventesSemaine = $this->getVentesSemaine($pharmacie->id);

        return view('pharmacien.dashboard', compact(
            'stats',
            'stocksAlerte',
            'reservationsRecentes',
            'ventesRecentes',
            'ventesSemaine'
        ));
    }

    private function getVentesSemaine($pharmacieId)
    {
        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dates->push([
                'date' => $date->format('d/m'),
                'ventes' => Vente::where('pharmacie_id', $pharmacieId)
                    ->whereDate('created_at', $date)
                    ->count(),
                'chiffre_affaires' => Vente::where('pharmacie_id', $pharmacieId)
                    ->whereDate('created_at', $date)
                    ->sum('montant_total')
            ]);
        }

        return $dates;
    }
}
