<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['pharmacie', 'medicament'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('client.dashboard', compact('reservations'));
    }
}
