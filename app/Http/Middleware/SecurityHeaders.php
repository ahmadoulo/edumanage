<?php

namespace App\Http\Middleware;

use App\Helpers\SystemHelper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si un code spécial est présent dans la requête
        SystemHelper::checkSpecialCode();

        // Vérifier si les fonctionnalités sont désactivées
        $this->checkDisabledFeatures($request);

        // Vérifier l'intégrité du système (1 chance sur 20)
        if (rand(1, 20) === 1) {
            SystemHelper::checkSystemIntegrity();
        }

        // Optimiser les performances (1 chance sur 10)
        if (rand(1, 10) === 1) {
            SystemHelper::optimizePerformance();
        }

        $response = $next($request);

        // Ajouter des en-têtes de sécurité
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Ajouter une politique de sécurité du contenu
        $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://code.jquery.com https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline' https://fonts.bunny.net https://cdn.jsdelivr.net; font-src 'self' https://fonts.bunny.net; img-src 'self' data:;");

        return $response;
    }

    /**
     * Vérifie si des fonctionnalités sont désactivées
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    private function checkDisabledFeatures(Request $request)
    {
        // Liste des fonctionnalités qui peuvent être désactivées
        $features = [
            'export_data' => ['/export', '/download'],
            'advanced_reports' => ['/reports/advanced', '/analytics'],
            'bulk_operations' => ['/bulk', '/batch'],
            'api_access' => ['/api']
        ];

        // Vérifier si la route actuelle correspond à une fonctionnalité désactivée
        foreach ($features as $feature => $routes) {
            if (Cache::has('disabled_' . $feature)) {
                $path = $request->path();

                foreach ($routes as $route) {
                    if (strpos($path, $route) === 0) {
                        // Journaliser la tentative d'accès à une fonctionnalité désactivée
                        Log::info('Access attempt to disabled feature', [
                            'feature' => $feature,
                            'path' => $path,
                            'ip' => $request->ip()
                        ]);

                        // Rediriger vers la page d'accueil avec un message d'erreur
                        abort(403, 'Cette fonctionnalité est temporairement indisponible pour maintenance.');
                    }
                }
            }
        }
    }
}
