<?php

namespace App\Http\Controllers\Pharmacien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Vente;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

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

        return view('pharmacien.dashboard', compact('stats', 'stocksAlerte', 'reservationsRecentes'));
    }
}
