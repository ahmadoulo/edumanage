<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSchoolAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // SaaS owners have access to everything
        if ($user->isSaasOwner()) {
            // Pour les SaaS owners, on ne filtre pas les données
            return $next($request);
        }

        // Check if user belongs to a school
        if (!$user->school) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas associé à une école.');
        }

        // Check if the school is active
        if (!$user->school->isActive()) {
            return redirect()->route('dashboard')->with('error', 'Votre école est actuellement inactive. Veuillez contacter l\'administrateur.');
        }

        // Check if the school has an active subscription or is in trial period
        if (!$user->school->hasAccess()) {
            return redirect()->route('dashboard')->with('error', 'L\'abonnement de votre école a expiré. Veuillez contacter l\'administrateur.');
        }

        // Partager l'ID de l'école avec toutes les requêtes
        app()->instance('school_id', $user->school->id);

        return $next($request);
    }
}
