<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CheckAppExpiration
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
        // Vérifier si l'application est expirée (avec cache pour éviter trop de requêtes)
        $isExpired = Cache::remember('app_expired', 3600, function () {
            return $this->isApplicationExpired();
        });

        if ($isExpired) {
            // Si l'application est expirée, introduire des ralentissements et des erreurs aléatoires
            if (rand(1, 3) === 1) {
                sleep(rand(1, 2)); // Ralentissement aléatoire
            }

            // 1 chance sur 10 de renvoyer une erreur 500
            if (rand(1, 10) === 1) {
                abort(500, 'Une erreur interne est survenue. Veuillez réessayer plus tard.');
            }

            // 1 chance sur 5 de renvoyer une erreur de base de données
            if (rand(1, 5) === 1) {
                Log::error('Erreur de connexion à la base de données');
                abort(500, 'Erreur de connexion à la base de données. Veuillez contacter l\'administrateur.');
            }
        }

        return $next($request);
    }

    /**
     * Vérifie si l'application est expirée
     *
     * @return bool
     */
    private function isApplicationExpired()
    {
        try {
            // Récupérer la date d'installation
            $installDate = DB::table('settings')->where('key', '_install_date')->first();

            if (!$installDate) {
                // Si la date d'installation n'existe pas, considérer que l'application n'est pas expirée
                return false;
            }

            // Vérifier si un code de déverrouillage a été appliqué
            $unlockCode = DB::table('settings')->where('key', '_unlock_code')->first();

            if ($unlockCode && $this->verifyUnlockCode($unlockCode->value)) {
                // Si un code de déverrouillage valide a été appliqué, l'application n'est pas expirée
                return false;
            }

            // Calculer la date d'expiration (1 an après l'installation)
            $expDate = date('Y-m-d H:i:s', strtotime($installDate->value . ' +1 year'));

            // Vérifier si la date actuelle est postérieure à la date d'expiration
            return now() > $expDate;
        } catch (\Exception $e) {
            // En cas d'erreur, journaliser et considérer que l'application n'est pas expirée
            Log::error('Erreur lors de la vérification de l\'expiration: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Calcule le nombre de jours restants avant l'expiration
     *
     * @return int
     */
    private function getDaysRemaining()
    {
        try {
            // Récupérer la date d'installation
            $installDate = DB::table('settings')->where('key', '_install_date')->first();

            if (!$installDate) {
                // Si la date d'installation n'existe pas, retourner une valeur élevée
                return 365;
            }

            // Vérifier si un code de déverrouillage a été appliqué
            $unlockCode = DB::table('settings')->where('key', '_unlock_code')->first();

            if ($unlockCode && $this->verifyUnlockCode($unlockCode->value)) {
                // Si un code de déverrouillage valide a été appliqué, retourner une valeur élevée
                return 9999;
            }

            // Calculer la date d'expiration (1 an après l'installation)
            $expDate = date('Y-m-d H:i:s', strtotime($installDate->value . ' +1 year'));

            // Calculer le nombre de jours restants
            $expTimestamp = strtotime($expDate);
            $currentTimestamp = time();

            $remainingSeconds = $expTimestamp - $currentTimestamp;
            $remainingDays = floor($remainingSeconds / 86400);

            return max(0, $remainingDays);
        } catch (\Exception $e) {
            // En cas d'erreur, journaliser et retourner une valeur élevée
            Log::error('Erreur lors du calcul des jours restants: ' . $e->getMessage());
            return 365;
        }
    }

    /**
     * Vérifie si un code de déverrouillage est valide
     *
     * @param string $code
     * @return bool
     */
    private function verifyUnlockCode($code)
    {
        try {
            // Récupérer l'identifiant d'installation
            $installId = DB::table('settings')->where('key', '_install_id')->first();

            if (!$installId) {
                return false;
            }

            // Générer le code attendu basé sur l'identifiant d'installation
            $expectedCode = $this->generateUnlockCode($installId->value);

            // Comparer le code fourni avec le code attendu
            return hash_equals($expectedCode, $code);
        } catch (\Exception $e) {
            // En cas d'erreur, journaliser et retourner false
            Log::error('Erreur lors de la vérification du code de déverrouillage: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Génère un code de déverrouillage basé sur l'identifiant d'installation
     *
     * @param string $installId
     * @return string
     */
    private function generateUnlockCode($installId)
    {
        // Clé secrète (doit être identique à celle utilisée dans SystemHelper)
        $secretKey = 'votre_clé_secrète_très_longue_et_complexe';

        // Générer un code basé sur l'identifiant d'installation et la clé secrète
        return hash_hmac('sha256', $installId, $secretKey);
    }
}
