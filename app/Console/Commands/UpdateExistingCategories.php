<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;
use App\Models\Level;

class UpdateExistingCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'categories:update-levels';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update existing categories to assign them to appropriate levels';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Mise à jour des catégories existantes...');

        // Récupérer le niveau "Primaire" par défaut
        $primaryLevel = Level::where('name', 'Primaire')->first();
        
        if (!$primaryLevel) {
            $this->error('Le niveau "Primaire" n\'existe pas. Veuillez d\'abord exécuter le seeder LevelSeeder.');
            return;
        }

        // Récupérer les catégories sans niveau
        $categoriesWithoutLevel = Category::whereNull('level_id')->get();

        if ($categoriesWithoutLevel->isEmpty()) {
            $this->info('Toutes les catégories ont déjà un niveau associé.');
            return;
        }

        $this->info("Catégories trouvées sans niveau : " . $categoriesWithoutLevel->count());

        // Suggestions d'assignation automatique basées sur les noms
        $levelAssignments = [
            'Primaire' => ['éveil', 'calcul', 'lecture', 'écriture', 'français élémentaire', 'arabe élémentaire'],
            'Collège' => ['mathématiques', 'physique', 'svt', 'sciences', 'français', 'arabe', 'histoire', 'géographie', 'anglais'],
            'Lycée' => ['philosophie', 'économie', 'informatique', 'physique-chimie', 'terminale', 'baccalauréat']
        ];

        foreach ($categoriesWithoutLevel as $category) {
            $assignedLevel = null;
            
            // Essayer d'assigner automatiquement basé sur le nom
            foreach ($levelAssignments as $levelName => $keywords) {
                foreach ($keywords as $keyword) {
                    if (stripos($category->name, $keyword) !== false) {
                        $assignedLevel = Level::where('name', $levelName)->first();
                        break 2; // Sortir des deux boucles
                    }
                }
            }

            // Si aucune assignation automatique, utiliser le niveau primaire par défaut
            if (!$assignedLevel) {
                $assignedLevel = $primaryLevel;
            }

            // Mettre à jour la catégorie
            $category->level_id = $assignedLevel->id;
            $category->save();

            $this->info("Catégorie '{$category->name}' assignée au niveau '{$assignedLevel->name}'");
        }

        $this->info('Mise à jour terminée avec succès !');
    }
}
