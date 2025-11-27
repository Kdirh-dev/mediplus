<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['pharmacie', 'medicament'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('client.reservations.index', compact('reservations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pharmacie_id' => 'required|exists:pharmacies,id',
            'medicament_id' => 'required|exists:medicaments,id',
            'quantite' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        // Vérifier le stock
        $stock = Stock::where('pharmacie_id', $request->pharmacie_id)
            ->where('medicament_id', $request->medicament_id)
            ->first();

        if (!$stock) {
            return back()->with('error', 'Ce médicament n\'est pas disponible dans cette pharmacie.');
        }

        if ($stock->quantite < $request->quantite) {
            return back()->with('error', 'Quantité demandée non disponible. Stock restant: '.$stock->quantite);
        }

        // Créer la réservation
        Reservation::create([
            'user_id' => Auth::id(),
            'pharmacie_id' => $request->pharmacie_id,
            'medicament_id' => $request->medicament_id,
            'quantite' => $request->quantite,
            'notes' => $request->notes,
            'statut' => 'en_attente',
        ]);

        return redirect()->route('client.reservations.index')
            ->with('success', 'Réservation effectuée avec succès. La pharmacie vous contactera pour confirmation.');
    }

    public function annuler($reservation)
    {
        if (!$reservation instanceof Reservation) {
            $reservation = Reservation::findOrFail($reservation);
        }

        // Vérifier que la réservation appartient à l'utilisateur connecté
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$reservation->peutEtreAnnulee()) {
            return back()->with('error', 'Cette réservation ne peut plus être annulée.');
        }

        $reservation->annuler();

        return back()->with('success', 'Réservation annulée avec succès.');
    }

    // App\Http\Controllers\Client\ReservationController.php

}
