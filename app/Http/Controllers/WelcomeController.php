<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Models\Pharmacie;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $pharmaciesDeGarde = Pharmacie::with('gardes')
            ->deGarde()
            ->active()
            ->take(6)
            ->get();

        $medicamentsPopulaires = Medicament::with(['stocks' => function ($query) {
            $query->where('quantite', '>', 0);
        }])->take(8)->get();

        return view('welcome', compact('pharmaciesDeGarde', 'medicamentsPopulaires'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $medicaments = Medicament::with(['stocks.pharmacie'])
            ->search($search)
            ->get();

        $pharmacies = Pharmacie::with('stocks.medicament')
            ->where('nom', 'like', "%{$search}%")
            ->orWhere('ville', 'like', "%{$search}%")
            ->orWhere('quartier', 'like', "%{$search}%")
            ->active()
            ->get();

        return view('search-results', compact('medicaments', 'pharmacies', 'search'));
    }
}
