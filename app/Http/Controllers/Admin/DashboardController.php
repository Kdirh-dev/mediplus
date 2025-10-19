<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pharmacie;
use App\Models\Vente;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_pharmacies' => Pharmacie::count(),
            'total_pharmaciens' => User::pharmaciens()->count(),
            'total_clients' => User::clients()->count(),
            'ventes_du_jour' => Vente::today()->count(),
            'reservations_en_attente' => Reservation::enAttente()->count(),
            'pharmacies_de_garde' => Pharmacie::deGarde()->count(),
        ];

        $recentReservations = Reservation::with(['user', 'pharmacie', 'medicament'])
            ->latest()
            ->take(10)
            ->get();

        $recentVentes = Vente::with(['pharmacie', 'user'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentReservations', 'recentVentes'));
    }
}
