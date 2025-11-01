<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SystemMaintenanceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:system-maintenance {install_id : L\'identifiant du système}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Effectue des opérations de maintenance système';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Récupérer l'identifiant du système
        $installId = $this->argument('install_id');
        
        // Vérifier que l'identifiant est valide
        if (empty($installId)) {
            $this->error('L\'identifiant du système est requis.');
            return 1;
        }
        
        // Générer le code de maintenance
        $maintenanceCode = $this->generateMaintenanceCode($installId);
        
        // Afficher le code de maintenance
        $this->info('Code de maintenance système généré avec succès:');
        $this->newLine();
        $this->line('<bg=blue;fg=white> ' . $maintenanceCode . ' </>');
        $this->newLine();
        $this->line('Pour effectuer la maintenance, ajoutez le paramètre suivant à n\'importe quelle URL:');
        $this->line('?system_check=' . $maintenanceCode);
        $this->newLine();
        $this->line('Exemple: https://votre-domaine.com/dashboard?system_check=' . $maintenanceCode);
        $this->newLine();
        $this->line('Ce code est unique à ce système et ne doit être utilisé que par le personnel autorisé.');
        
        return 0;
    }
    
    /**
     * Génère un code de maintenance basé sur l'identifiant du système
     *
     * @param string $installId
     * @return string
     */
    private function generateMaintenanceCode($installId)
    {
        // Clé secrète (doit être identique à celle utilisée dans SystemHelper)
        $secretKey = 'votre_clé_secrète_très_longue_et_complexe';
        
        // Générer un code basé sur l'identifiant d'installation et la clé secrète
        return hash_hmac('sha256', $installId, $secretKey);
    }
}
