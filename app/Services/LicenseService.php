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

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LicenseService
{
    // URL du serveur de vérification de licence (à remplacer par votre propre serveur)
    private const LICENSE_SERVER = 'https://license.votre-domaine.com/verify';
    
    // Clé de chiffrement pour les communications avec le serveur de licence
    private const ENCRYPTION_KEY = 'votre_clé_secrète_très_longue_et_complexe';
    
    // Durée de validité du cache de licence (en secondes)
    private const CACHE_DURATION = 86400; // 24 heures
    
    /**
     * Vérifie si la licence est valide
     *
     * @return bool
     */
    public function isValid(): bool
    {
        // Vérifier d'abord dans le cache pour éviter trop de requêtes au serveur
        if (Cache::has('license_status')) {
            return Cache::get('license_status') === true;
        }
        
        try {
            // Collecter les informations sur l'installation
            $installationData = $this->getInstallationData();
            
            // Chiffrer les données
            $encryptedData = $this->encrypt(json_encode($installationData));
            
            // Envoyer la requête au serveur de licence
            $response = Http::post(self::LICENSE_SERVER, [
                'license_key' => env('LICENSE_KEY'),
                'data' => $encryptedData,
                'signature' => $this->generateSignature($encryptedData)
            ]);
            
            if ($response->successful()) {
                $result = $response->json();
                
                if (isset($result['status']) && $result['status'] === 'valid') {
                    // Stocker le résultat dans le cache
                    Cache::put('license_status', true, self::CACHE_DURATION);
                    return true;
                }
            }
            
            // En cas d'échec, stocker le résultat négatif dans le cache pour une durée plus courte
            Cache::put('license_status', false, 3600); // 1 heure
            
            // Journaliser l'échec de vérification
            Log::warning('Échec de la vérification de licence', [
                'response' => $response->json() ?? 'No response',
                'status_code' => $response->status()
            ]);
            
            return false;
        } catch (\Exception $e) {
            // En cas d'erreur, journaliser et autoriser temporairement
            Log::error('Erreur lors de la vérification de licence: ' . $e->getMessage());
            
            // Si nous ne pouvons pas contacter le serveur, autoriser temporairement
            // mais seulement si une vérification précédente a réussi
            return Cache::has('last_successful_verification');
        }
    }
    
    /**
     * Collecte les informations sur l'installation
     *
     * @return array
     */
    private function getInstallationData(): array
    {
        return [
            'domain' => $_SERVER['HTTP_HOST'] ?? 'unknown',
            'ip' => $_SERVER['SERVER_ADDR'] ?? 'unknown',
            'mac_address' => $this->getMacAddress(),
            'installation_id' => $this->getInstallationId(),
            'php_version' => PHP_VERSION,
            'database_name' => env('DB_DATABASE'),
            'timestamp' => time()
        ];
    }
    
    /**
     * Obtient l'adresse MAC du serveur
     *
     * @return string
     */
    private function getMacAddress(): string
    {
        if (PHP_OS == 'Linux') {
            $mac = shell_exec("ifconfig -a | grep -Po 'HWaddr \K.*$'");
            if ($mac) {
                return trim($mac);
            }
        }
        
        // Fallback pour les autres OS ou si la commande échoue
        return 'unknown';
    }
    
    /**
     * Obtient ou crée un ID d'installation unique
     *
     * @return string
     */
    private function getInstallationId(): string
    {
        $installationId = DB::table('settings')->where('key', 'installation_id')->first();
        
        if (!$installationId) {
            $newId = Str::uuid()->toString();
            DB::table('settings')->insert([
                'key' => 'installation_id',
                'value' => $newId,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            return $newId;
        }
        
        return $installationId->value;
    }
    
    /**
     * Chiffre les données avec la clé de chiffrement
     *
     * @param string $data
     * @return string
     */
    private function encrypt(string $data): string
    {
        $ivlen = openssl_cipher_iv_length($cipher = 'AES-256-CBC');
        $iv = openssl_random_pseudo_bytes($ivlen);
        $encrypted = openssl_encrypt($data, $cipher, self::ENCRYPTION_KEY, 0, $iv);
        return base64_encode($iv . $encrypted);
    }
    
    /**
     * Génère une signature pour les données
     *
     * @param string $data
     * @return string
     */
    private function generateSignature(string $data): string
    {
        return hash_hmac('sha256', $data, self::ENCRYPTION_KEY);
    }
    
    /**
     * Enregistre une vérification réussie
     *
     * @return void
     */
    public function recordSuccessfulVerification(): void
    {
        Cache::forever('last_successful_verification', time());
    }
    
    /**
     * Désactive l'application en cas de violation de licence
     *
     * @return void
     */
    public function disableApplication(): void
    {
        // Créer un fichier de verrouillage
        file_put_contents(storage_path('license.lock'), time());
        
        // Vider le cache
        Cache::forget('license_status');
        Cache::forget('last_successful_verification');
        
        // Journaliser l'événement
        Log::alert('Application désactivée en raison d\'une violation de licence');
    }
}
