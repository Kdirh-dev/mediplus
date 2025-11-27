<?php

namespace App\Http\Controllers\Pharmacien;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $pharmacie = Auth::user()->pharmacie;

        $reservations = Reservation::with(['user', 'medicament.category'])
            ->where('pharmacie_id', $pharmacie->id)
            ->latest()
            ->get();

        return view('pharmacien.reservations.index', compact('reservations'));
    }

    public function show($reservation)
    {
        if (!$reservation instanceof Reservation) {
            $reservation = Reservation::with(['user', 'medicament', 'pharmacie'])->findOrFail($reservation);
        }

        if ($reservation->pharmacie_id !== Auth::user()->pharmacie->id) {
            abort(403);
        }

        return view('pharmacien.reservations.show', compact('reservation'));
    }

    public function confirmer($reservation)
    {
        if (!$reservation instanceof Reservation) {
            $reservation = Reservation::findOrFail($reservation);
        }

        if ($reservation->pharmacie_id !== Auth::user()->pharmacie->id) {
            abort(403);
        }

        if (!$reservation->peutEtreConfirmee()) {
            return back()->with('error', 'Cette réservation ne peut pas être confirmée.');
        }

        $reservation->confirmer();

        return back()->with('success', 'Réservation confirmée avec succès.');
    }

    public function annuler($reservation)
    {
        if (!$reservation instanceof Reservation) {
            $reservation = Reservation::findOrFail($reservation);
        }

        if ($reservation->pharmacie_id !== Auth::user()->pharmacie->id) {
            abort(403);
        }

        $reservation->annuler();

        return back()->with('success', 'Réservation annulée avec succès.');
    }

    public function marquerRecuperee($reservation)
    {
        if (!$reservation instanceof Reservation) {
            $reservation = Reservation::findOrFail($reservation);
        }

        if ($reservation->pharmacie_id !== Auth::user()->pharmacie->id) {
            abort(403);
        }

        if ($reservation->statut !== 'confirmee') {
            return back()->with('error', 'Seules les réservations confirmées peuvent être marquées comme récupérées.');
        }

        $reservation->marquerRecuperee();

        return back()->with('success', 'Réservation marquée comme récupérée avec succès.');
    }
}
