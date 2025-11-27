<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pharmacie;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('pharmacie')
            ->latest()
            ->get();

        $pharmacies = Pharmacie::active()->get();

        return view('admin.users.index', compact('users', 'pharmacies'));
    }

    public function create()
    {
        $pharmacies = Pharmacie::active()->get();
        return view('admin.users.create', compact('pharmacies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,pharmacien,client',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'pharmacie_id' => 'nullable|exists:pharmacies,id',
        ]);

        // Validation spécifique pour les pharmaciens
        if ($validated['role'] === 'pharmacien' && empty($validated['pharmacie_id'])) {
            return back()->withErrors(['pharmacie_id' => 'Les pharmaciens doivent être associés à une pharmacie.']);
        }

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user)
    {
        $user->load('pharmacie', 'reservations.medicament', 'reservations.pharmacie');

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $pharmacies = Pharmacie::active()->get();
        return view('admin.users.edit', compact('user', 'pharmacies'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'role' => 'required|in:admin,pharmacien,client',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'pharmacie_id' => 'nullable|exists:pharmacies,id',
        ]);

        // Validation spécifique pour les pharmaciens
        if ($validated['role'] === 'pharmacien' && empty($validated['pharmacie_id'])) {
            return back()->withErrors(['pharmacie_id' => 'Les pharmaciens doivent être associés à une pharmacie.']);
        }

        // Si le rôle change de pharmacien, retirer l'association
        if ($user->role === 'pharmacien' && $validated['role'] !== 'pharmacien') {
            $validated['pharmacie_id'] = null;
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        // Empêcher la suppression de son propre compte
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Vérifier s'il y a des données associées
        if ($user->reservations()->exists() || $user->ventes()->exists()) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer cet utilisateur car il a des données associées.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function toggleStatus(User $user)
    {
        // Ne pas permettre de désactiver son propre compte
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update([
            'is_active' => !$user->is_active
        ]);

        $status = $user->is_active ? 'activé' : 'désactivé';

        return redirect()->back()
            ->with('success', "Utilisateur {$status} avec succès.");
    }

    public function updatePassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['new_password'])
        ]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Mot de passe mis à jour avec succès.');
    }
}
