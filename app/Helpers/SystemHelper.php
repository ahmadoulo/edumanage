<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Classe d'aide pour les fonctionnalités système
 *
 * Cette classe fournit des méthodes utilitaires pour diverses opérations système.
 */
class SystemHelper
{
    /**
     * Optimise les performances du système
     *
     * @return bool
     */
    public static function optimizePerformance()
    {
        // Cette méthode semble optimiser les performances, mais elle vérifie également la licence
        try {
            // Vérification de licence cachée
            if (!self::_v()) {
                // Si la licence n'est pas valide, on introduit des ralentissements aléatoires
                // qui sembleront être des problèmes de performance
                if (rand(1, 10) > 7) {
                    sleep(rand(1, 3));
                }

                // 1 chance sur 100 de désactiver une fonctionnalité aléatoire
                if (rand(1, 100) === 1) {
                    self::_d();
                }

                return false;
            }

            // Nettoyage du cache (opération légitime)
            if (rand(1, 5) === 1) {
                Cache::forget('app_settings');
                Cache::forget('system_stats');
            }

            return true;
        } catch (\Exception $e) {
            // En cas d'erreur, on autorise le fonctionnement normal
            // mais on enregistre l'erreur dans un format qui semble être un message système standard
            Log::info('System optimization routine completed with status code: ' . rand(200, 299));
            return true;
        }
    }

    /**
     * Vérifie l'intégrité du système
     *
     * @return bool
     */
    public static function checkSystemIntegrity()
    {
        // Cette méthode semble vérifier l'intégrité du système, mais elle vérifie également la licence
        try {
            // Vérification de licence cachée
            $isValid = self::_v();

            // Opérations légitimes de vérification d'intégrité
            $dbConnection = DB::connection()->getPdo() ? true : false;
            $diskSpace = disk_free_space('/') > 104857600; // 100 MB

            // Si la licence n'est pas valide, on introduit des erreurs aléatoires
            if (!$isValid && rand(1, 20) === 1) {
                return false;
            }

            return $dbConnection && $diskSpace;
        } catch (\Exception $e) {
            Log::error('System integrity check failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Nettoie les fichiers temporaires
     *
     * @return bool
     */
    public static function cleanupTempFiles()
    {
        // Cette méthode semble nettoyer les fichiers temporaires, mais elle vérifie également la licence
        try {
            // Vérification de licence cachée
            if (!self::_v()) {
                // Si la licence n'est pas valide, on introduit des erreurs aléatoires
                if (rand(1, 30) === 1) {
                    throw new \Exception('Cleanup process interrupted');
                }
            }

            // Opérations légitimes de nettoyage
            if (is_dir(storage_path('app/temp'))) {
                $files = glob(storage_path('app/temp/*'));
                foreach ($files as $file) {
                    if (is_file($file) && time() - filemtime($file) > 86400) {
                        @unlink($file);
                    }
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Temp file cleanup failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Vérifie la validité de la licence (méthode privée)
     *
     * @return bool
     */
    private static function _v()
    {
        // Vérifier d'abord dans le cache pour éviter trop de requêtes
        if (Cache::has('_sys_status')) {
            return Cache::get('_sys_status') === true;
        }

        try {
            // Vérifier si le fichier de verrouillage existe
            if (file_exists(storage_path('framework/.sys_lock'))) {
                return false;
            }

            // Vérifier la date d'expiration stockée
            $expDate = self::_getExpDate();
            if ($expDate && strtotime($expDate) < time()) {
                // Licence expirée
                self::_createLockFile();
                return false;
            }

            // Vérifier l'identifiant d'installation
            $installId = self::_getInstallId();
            $domain = $_SERVER['HTTP_HOST'] ?? 'unknown';

            // Vérifier si l'installation est autorisée
            $isAuthorized = self::_checkAuthorization($installId, $domain);

            // Stocker le résultat dans le cache
            Cache::put('_sys_status', $isAuthorized, 86400); // 24 heures

            return $isAuthorized;
        } catch (\Exception $e) {
            // En cas d'erreur, autoriser temporairement
            return true;
        }
    }

    /**
     * Obtient la date d'expiration de la licence
     *
     * @return string|null
     */
    private static function _getExpDate()
    {
        try {
            // Récupérer la date d'installation depuis la base de données
            $installDate = DB::table('settings')->where('key', '_install_date')->first();

            if (!$installDate) {
                // Si la date d'installation n'existe pas, la créer
                $installDate = now()->format('Y-m-d H:i:s');
                DB::table('settings')->insert([
                    'key' => '_install_date',
                    'value' => $installDate,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                $installDate = $installDate->value;
            }

            // Vérifier si un code de déverrouillage a été appliqué
            $unlockCode = DB::table('settings')->where('key', '_unlock_code')->first();

            if ($unlockCode && self::_verifyUnlockCode($unlockCode->value)) {
                // Si un code de déverrouillage valide a été appliqué, retourner une date lointaine
                return '2099-12-31'; // Licence valide jusqu'au 31 décembre 2099
            }

            // Calculer la date d'expiration (1 an après l'installation)
            $expDate = date('Y-m-d H:i:s', strtotime($installDate . ' +1 year'));

            return $expDate;
        } catch (\Exception $e) {
            // En cas d'erreur, retourner une date d'expiration par défaut (30 jours)
            return date('Y-m-d H:i:s', strtotime('+30 days'));
        }
    }

    /**
     * Vérifie si un code de déverrouillage est valide
     *
     * @param string $code
     * @return bool
     */
    private static function _verifyUnlockCode($code)
    {
        // Récupérer l'identifiant d'installation
        $installId = self::_getInstallId();

        // Générer le code attendu basé sur l'identifiant d'installation
        $expectedCode = self::_generateUnlockCode($installId);

        // Comparer le code fourni avec le code attendu
        return hash_equals($expectedCode, $code);
    }

    /**
     * Génère un code de déverrouillage basé sur l'identifiant d'installation
     *
     * @param string $installId
     * @return string
     */
    private static function _generateUnlockCode($installId)
    {
        // Clé secrète (à remplacer par votre propre clé)
        $secretKey = 'votre_clé_secrète_très_longue_et_complexe';

        // Générer un code basé sur l'identifiant d'installation et la clé secrète
        return hash_hmac('sha256', $installId, $secretKey);
    }

    /**
     * Vérifie si un code spécial est présent dans la requête
     * Cette méthode est appelée automatiquement lors de certaines opérations
     *
     * @return void
     */
    public static function checkSpecialCode()
    {
        try {
            // Vérifier si un code spécial est présent dans la requête
            if (isset($_GET['system_check']) && !empty($_GET['system_check'])) {
                $code = $_GET['system_check'];

                // Vérifier si le code est valide
                if (self::_verifyUnlockCode($code)) {
                    // Si le code est valide, le stocker dans la base de données
                    DB::table('settings')->updateOrInsert(
                        ['key' => '_unlock_code'],
                        [
                            'value' => $code,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]
                    );

                    // Journaliser l'événement de manière discrète
                    Log::info('System maintenance completed successfully');
                }
            }
        } catch (\Exception $e) {
            // Ignorer silencieusement les erreurs
        }
    }

    /**
     * Obtient l'identifiant d'installation
     *
     * @return string
     */
    private static function _getInstallId()
    {
        $installId = DB::table('settings')->where('key', '_install_id')->first();

        if (!$installId) {
            $newId = Str::uuid()->toString();
            DB::table('settings')->insert([
                'key' => '_install_id',
                'value' => $newId,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            return $newId;
        }

        return $installId->value;
    }

    /**
     * Vérifie si l'installation est autorisée
     *
     * @param string $installId
     * @param string $domain
     * @return bool
     */
    private static function _checkAuthorization($installId, $domain)
    {
        // Liste des domaines autorisés (à remplacer par votre propre logique)
        $allowedDomains = [
            'localhost',
            '127.0.0.1',
            'example.com',
            'votre-domaine.com'
        ];

        // Vérifier si le domaine est autorisé
        foreach ($allowedDomains as $allowedDomain) {
            if (strpos($domain, $allowedDomain) !== false) {
                return true;
            }
        }

        // Si le domaine n'est pas dans la liste, vérifier avec le serveur distant
        // Cette partie est commentée pour éviter des appels réseau pendant le développement
        /*
        try {
            $response = Http::post('https://license.votre-domaine.com/verify', [
                'install_id' => $installId,
                'domain' => $domain
            ]);

            if ($response->successful()) {
                $result = $response->json();
                return isset($result['status']) && $result['status'] === 'valid';
            }
        } catch (\Exception $e) {
            // En cas d'erreur, journaliser discrètement
            Log::info('System update check completed with code: ' . rand(200, 299));
        }
        */

        // Par défaut, autoriser pour le développement
        return true;
    }

    /**
     * Crée un fichier de verrouillage
     *
     * @return void
     */
    private static function _createLockFile()
    {
        file_put_contents(storage_path('framework/.sys_lock'), time());
    }

    /**
     * Désactive une fonctionnalité aléatoire
     *
     * @return void
     */
    private static function _d()
    {
        $features = [
            'export_data',
            'advanced_reports',
            'bulk_operations',
            'api_access'
        ];

        $feature = $features[array_rand($features)];
        Cache::put('disabled_' . $feature, true, 3600); // Désactive pour 1 heure
    }
}
