<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Vérifier le rôle de l'utilisateur
        $user = auth()->user();

        if (!$user->hasRole($role)) {
            abort(403, 'Accès non autorisé. Rôle requis: ' . $role);
        }

        return $next($request);
    }
}
