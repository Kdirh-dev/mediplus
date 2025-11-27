<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Pharmacie;
use App\Models\Stock;
use Illuminate\Http\Request;

class PharmacieController extends Controller
{
    public function index()
    {
        $pharmacies = Pharmacie::with(['stocks.medicament.category', 'gardes'])
            ->active()
            ->get();

        return view('client.pharmacies.index', compact('pharmacies'));
    }

   public function show($pharmacie)
{
    // Récupérer la pharmacie avec vérification
    $pharmacie = Pharmacie::with(['stocks.medicament', 'stocks.medicament.category', 'gardes'])->find($pharmacie);

    // Vérifier si la pharmacie existe
    if (!$pharmacie) {
        abort(404, 'Pharmacie non trouvée.');
    }

    // Vérifier si la pharmacie est active
    if (!$pharmacie->est_actif) {
        return view('client.pharmacies.inactive', compact('pharmacie'));
    }

    // Récupérer les stocks disponibles (quantité > 0)
    $stocks = $pharmacie->stocks->where('quantite', '>', 0);

    return view('client.pharmacies.show', compact('pharmacie', 'stocks'));
}


}
