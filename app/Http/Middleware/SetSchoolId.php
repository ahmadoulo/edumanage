<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetSchoolId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Récupérer l'ID de l'école de l'utilisateur connecté
        if (Auth::check() && Auth::user()->school_id) {
            // Définir l'ID de l'école dans le conteneur de l'application
            app()->instance('school_id', Auth::user()->school_id);
        }

        return $next($request);
    }
}
