<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Medicament;
use App\Models\Stock;

class MedicamentController extends Controller
{
    public function index()
    {
        $medicaments = Medicament::with(['category', 'stocks'])
            ->get();

        $categories = Category::all();

        return view('client.medicaments.index', compact('medicaments', 'categories'));
    }

    public function show($medicament)
    {
        // ✅ CORRECTION : Gestion intelligente du paramètre
        if (!$medicament instanceof Medicament) {
            $medicament = Medicament::with('category')->findOrFail($medicament);
        }

        $stocks = Stock::with('pharmacie')
            ->where('medicament_id', $medicament->id)
            ->where('quantite', '>', 0)
            ->get();

        return view('client.medicaments.show', compact('medicament', 'stocks'));
    }
}
