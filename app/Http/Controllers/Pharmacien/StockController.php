<?php

namespace App\Http\Controllers\Pharmacien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Medicament;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index()
    {
        $pharmacie = Auth::user()->pharmacie;
        $stocks = Stock::with('medicament.category')
            ->where('pharmacie_id', $pharmacie->id)
            ->get();

        $medicaments = Medicament::all();

        return view('pharmacien.stocks.index', compact('stocks', 'medicaments'));
    }

    public function create()
    {
        $medicaments = Medicament::all();
        return view('pharmacien.stocks.create', compact('medicaments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'medicament_id' => 'required|exists:medicaments,id',
            'quantite' => 'required|integer|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'date_expiration' => 'required|date|after:today',
        ]);

        $pharmacie = Auth::user()->pharmacie;

        Stock::updateOrCreate(
            [
                'pharmacie_id' => $pharmacie->id,
                'medicament_id' => $request->medicament_id,
            ],
            [
                'quantite' => $request->quantite,
                'prix_vente' => $request->prix_vente,
                'date_expiration' => $request->date_expiration,
                'seuil_alerte' => $request->seuil_alerte ?? 10,
            ]
        );

        return redirect()->route('pharmacien.stocks.index')
            ->with('success', 'Stock mis à jour avec succès.');
    }

    public function edit(Stock $stock)
    {
        // Vérifier que le stock appartient à la pharmacie de l'utilisateur
        if ($stock->pharmacie_id !== Auth::user()->pharmacie->id) {
            abort(403);
        }

        return view('pharmacien.stocks.edit', compact('stock'));
    }

    public function update(Request $request, Stock $stock)
    {
        if ($stock->pharmacie_id !== Auth::user()->pharmacie->id) {
            abort(403);
        }

        $request->validate([
            'quantite' => 'required|integer|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'date_expiration' => 'required|date',
        ]);

        $stock->update($request->all());

        return redirect()->route('pharmacien.stocks.index')
            ->with('success', 'Stock mis à jour avec succès.');
    }
}
