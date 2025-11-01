<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Level;
use App\Models\Category;

class LevelCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les niveaux
        $primaire = Level::where('name', 'Primaire')->first();
        $college = Level::where('name', 'Collège')->first();
        $lycee = Level::where('name', 'Lycée')->first();

        // Catégories pour le primaire
        $primaryCategories = [
            ['name' => 'Éveil', 'description' => 'Matières d\'éveil pour le primaire'],
            ['name' => 'Calcul', 'description' => 'Mathématiques de base'],
            ['name' => 'Lecture', 'description' => 'Apprentissage de la lecture'],
            ['name' => 'Écriture', 'description' => 'Apprentissage de l\'écriture'],
            ['name' => 'Français', 'description' => 'Français élémentaire'],
            ['name' => 'Arabe', 'description' => 'Arabe élémentaire'],
        ];

        // Catégories pour le collège
        $collegeCategories = [
            ['name' => 'Mathématiques', 'description' => 'Mathématiques niveau collège'],
            ['name' => 'Physique', 'description' => 'Physique niveau collège'],
            ['name' => 'Sciences de la Vie et de la Terre (SVT)', 'description' => 'SVT niveau collège'],
            ['name' => 'Français', 'description' => 'Français niveau collège'],
            ['name' => 'Arabe', 'description' => 'Arabe niveau collège'],
            ['name' => 'Histoire-Géographie', 'description' => 'Histoire et géographie niveau collège'],
            ['name' => 'Anglais', 'description' => 'Anglais niveau collège'],
        ];

        // Catégories pour le lycée
        $lyceeCategories = [
            ['name' => 'Philosophie', 'description' => 'Philosophie niveau lycée'],
            ['name' => 'Économie', 'description' => 'Sciences économiques'],
            ['name' => 'Informatique', 'description' => 'Informatique niveau lycée'],
            ['name' => 'Mathématiques', 'description' => 'Mathématiques niveau lycée'],
            ['name' => 'Physique-Chimie', 'description' => 'Physique et chimie niveau lycée'],
            ['name' => 'Sciences de la Vie et de la Terre (SVT)', 'description' => 'SVT niveau lycée'],
            ['name' => 'Français', 'description' => 'Français niveau lycée'],
            ['name' => 'Arabe', 'description' => 'Arabe niveau lycée'],
            ['name' => 'Histoire-Géographie', 'description' => 'Histoire et géographie niveau lycée'],
            ['name' => 'Anglais', 'description' => 'Anglais niveau lycée'],
        ];

        // Créer les catégories pour chaque niveau
        foreach ($primaryCategories as $category) {
            Category::create(array_merge($category, ['level_id' => $primaire->id]));
        }

        foreach ($collegeCategories as $category) {
            Category::create(array_merge($category, ['level_id' => $college->id]));
        }

        foreach ($lyceeCategories as $category) {
            Category::create(array_merge($category, ['level_id' => $lycee->id]));
        }
    }
}
