<?php

/**
 * Copyright (c) 2025 Mohamed Elkhouli. Tous droits réservés.
 * 
 * Ce fichier fait partie d'un logiciel propriétaire et ne peut être
 * copié, modifié, distribué ou utilisé sans l'autorisation écrite
 * explicite de Mohamed Elkhouli.
 * 
 * Toute utilisation non autorisée est strictement interdite.
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\LicenseService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class LicenseCheck
{
    /**
     * Service de vérification de licence
     *
     * @var LicenseService
     */
    protected $licenseService;

    /**
     * Constructeur
     *
     * @param LicenseService $licenseService
     */
    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si l'application est verrouillée
        if (file_exists(storage_path('license.lock'))) {
            return response()->view('errors.license', [
                'message' => 'Cette application a été désactivée en raison d\'une violation de licence.'
            ], 403);
        }

        // Vérifier la licence périodiquement (pas à chaque requête pour des raisons de performance)
        $shouldCheck = $this->shouldCheckLicense();
        
        if ($shouldCheck) {
            // Mettre à jour le timestamp de dernière vérification
            Cache::put('last_license_check', time(), 86400);
            
            if (!$this->licenseService->isValid()) {
                // Si la licence n'est pas valide, autoriser encore quelques requêtes
                // mais incrémenter un compteur
                $failCount = Cache::get('license_fail_count', 0) + 1;
                Cache::put('license_fail_count', $failCount, 86400);
                
                // Après plusieurs échecs consécutifs, bloquer l'application
                if ($failCount > 5) {
                    $this->licenseService->disableApplication();
                    
                    return response()->view('errors.license', [
                        'message' => 'Cette application a été désactivée en raison d\'une licence invalide.'
                    ], 403);
                }
                
                // Journaliser l'échec
                Log::warning('Vérification de licence échouée', [
                    'fail_count' => $failCount
                ]);
            } else {
                // Réinitialiser le compteur d'échecs si la vérification réussit
                Cache::forget('license_fail_count');
                $this->licenseService->recordSuccessfulVerification();
            }
        }

        return $next($request);
    }

    /**
     * Détermine si la licence doit être vérifiée pour cette requête
     *
     * @return bool
     */
    private function shouldCheckLicense(): bool
    {
        // Vérifier la licence une fois par jour ou si jamais vérifiée
        $lastCheck = Cache::get('last_license_check', 0);
        $timeSinceLastCheck = time() - $lastCheck;
        
        // Vérifier si 24 heures se sont écoulées depuis la dernière vérification
        if ($timeSinceLastCheck > 86400) {
            return true;
        }
        
        // Vérifier aléatoirement 1% des requêtes pour détecter les manipulations
        return rand(1, 100) === 1;
    }
}
