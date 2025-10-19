<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Pharmacien\DashboardController as PharmacienDashboardController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Pharmacien\StockController as PharmacienStockController;
use App\Http\Controllers\Client\PharmacieController as ClientPharmacieController;
use App\Http\Controllers\Client\MedicamentController as ClientMedicamentController;
use App\Http\Controllers\Client\ReservationController as ClientReservationController;
use App\Http\Controllers\ProfileController;

// Routes publiques
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/search', [WelcomeController::class, 'search'])->name('search');

// Route dashboard principal avec redirection intelligente
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isPharmacien()) {
        return redirect()->route('pharmacien.dashboard');
    } else {
        return redirect()->route('client.dashboard');
    }
})->middleware(['auth'])->name('dashboard');

// Routes avec vérification manuelle des rôles
Route::middleware(['auth'])->group(function () {

    // ==================== ADMIN ====================
    Route::prefix('admin')->group(function () {
        // Middleware manuel pour admin
        Route::get('/dashboard', function () {
            if (!auth()->user()->isAdmin()) {
                abort(403, 'Accès réservé aux administrateurs.');
            }
            return app(AdminDashboardController::class)->index();
        })->name('admin.dashboard');

        // Ajouter d'autres routes admin ici...
    });

    // ==================== PHARMACIEN ====================
    Route::prefix('pharmacien')->group(function () {
        // Middleware manuel pour pharmacien
        Route::get('/dashboard', function () {
            if (!auth()->user()->isPharmacien()) {
                abort(403, 'Accès réservé aux pharmaciens.');
            }
            return app(PharmacienDashboardController::class)->index();
        })->name('pharmacien.dashboard');

        // Gestion des stocks
        Route::get('/stocks', function () {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienStockController::class)->index();
        })->name('pharmacien.stocks.index');

        Route::get('/stocks/create', function () {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienStockController::class)->create();
        })->name('pharmacien.stocks.create');

        Route::post('/stocks', function () {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienStockController::class)->store(request());
        })->name('pharmacien.stocks.store');

        Route::get('/stocks/{stock}/edit', function ($stock) {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienStockController::class)->edit($stock);
        })->name('pharmacien.stocks.edit');

        Route::put('/stocks/{stock}', function ($stock) {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienStockController::class)->update(request(), $stock);
        })->name('pharmacien.stocks.update');
    });

    // ==================== CLIENT ====================
    Route::prefix('client')->group(function () {
        // Middleware manuel pour client
        Route::get('/dashboard', function () {
            if (!auth()->user()->isClient()) {
                abort(403, 'Accès réservé aux clients.');
            }
            return app(ClientDashboardController::class)->index();
        })->name('client.dashboard');

        // Recherche et consultation
        Route::get('/pharmacies', function () {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientPharmacieController::class)->index();
        })->name('client.pharmacies.index');

        Route::get('/pharmacies/{pharmacie}', function ($pharmacie) {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientPharmacieController::class)->show($pharmacie);
        })->name('client.pharmacies.show');

        Route::get('/medicaments', function () {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientMedicamentController::class)->index();
        })->name('client.medicaments.index');

        Route::get('/medicaments/{medicament}', function ($medicament) {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientMedicamentController::class)->show($medicament);
        })->name('client.medicaments.show');

        // Réservations
        Route::get('/reservations', function () {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientReservationController::class)->index();
        })->name('client.reservations.index');

        Route::post('/reservations', function () {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientReservationController::class)->store(request());
        })->name('client.reservations.store');

        Route::put('/reservations/{reservation}/annuler', function ($reservation) {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientReservationController::class)->annuler($reservation);
        })->name('client.reservations.annuler');
    });

    // ==================== PROFIL (accessible à tous les utilisateurs connectés) ====================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
