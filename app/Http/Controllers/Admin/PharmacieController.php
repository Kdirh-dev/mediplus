<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pharmacie;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class PharmacieController extends Controller
{
    public function index()
    {
        $pharmacies = Pharmacie::with(['users', 'gardes'])
            ->latest()
            ->get();

        // Statistiques pour les cartes
        $totalPharmaciens = User::where('role', 'pharmacien')->count();
        $villes = $pharmacies->pluck('ville')->unique();

        // Compter les pharmacies de garde (méthode Collection)
        $pharmaciesDeGarde = $pharmacies->filter(function($pharmacie) {
            return $pharmacie->gardes->where('est_active', true)
                ->where('date_debut', '<=', now())
                ->where('date_fin', '>=', now())
                ->count() > 0;
        });

        return view('admin.pharmacies.index', compact(
            'pharmacies',
            'totalPharmaciens',
            'villes',
            'pharmaciesDeGarde'
        ));
    }

    public function create()
    {
        return view('admin.pharmacies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'quartier' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|unique:pharmacies,email',
            'heure_ouverture' => 'required|date_format:H:i',
            'heure_fermeture' => 'required|date_format:H:i|after:heure_ouverture',
        ]);

        Pharmacie::create($validated);

        return redirect()->route('admin.pharmacies.index')
            ->with('success', 'Pharmacie créée avec succès.');
    }

    public function show($pharmacie)
    {
        if (!$pharmacie instanceof Pharmacie) {
            $pharmacie = Pharmacie::with(['users', 'stocks.medicament', 'gardes', 'reservations.user', 'ventes'])
                ->findOrFail($pharmacie);
        }

        return view('admin.pharmacies.show', compact('pharmacie'));
    }

    public function edit($pharmacie)
    {
        if (!$pharmacie instanceof Pharmacie) {
            $pharmacie = Pharmacie::findOrFail($pharmacie);
        }

        return view('admin.pharmacies.edit', compact('pharmacie'));
    }

    public function update(Request $request, $pharmacie)
    {
        if (!$pharmacie instanceof Pharmacie) {
            $pharmacie = Pharmacie::findOrFail($pharmacie);
        }

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'quartier' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => [
                'required',
                'email',
                Rule::unique('pharmacies')->ignore($pharmacie->id),
            ],
            'heure_ouverture' => 'required|date_format:H:i',
            'heure_fermeture' => 'required|date_format:H:i|after:heure_ouverture',
            'est_actif' => 'boolean',
        ]);

        $pharmacie->update($validated);

        return redirect()->route('admin.pharmacies.index')
            ->with('success', 'Pharmacie mise à jour avec succès.');
    }

    public function destroy($pharmacie)
    {
        if (!$pharmacie instanceof Pharmacie) {
            $pharmacie = Pharmacie::findOrFail($pharmacie);
        }

        // Vérifier s'il y a des données associées
        if ($pharmacie->users()->exists() || $pharmacie->reservations()->exists()) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer cette pharmacie car elle a des données associées.');
        }

        $pharmacie->delete();

        return redirect()->route('admin.pharmacies.index')
            ->with('success', 'Pharmacie supprimée avec succès.');
    }

    public function toggleStatus($pharmacie)
    {
        if (!$pharmacie instanceof Pharmacie) {
            $pharmacie = Pharmacie::findOrFail($pharmacie);
        }

        $pharmacie->update([
            'est_actif' => !$pharmacie->est_actif
        ]);

        $status = $pharmacie->est_actif ? 'activée' : 'désactivée';

        return redirect()->back()
            ->with('success', "Pharmacie {$status} avec succès.");
    }
}
