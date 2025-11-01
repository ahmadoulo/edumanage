<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Mathématiques',
                'description' => 'Cours de mathématiques, algèbre, géométrie et calcul',
            ],
            [
                'name' => 'Technologie',
                'description' => 'Cours de programmation, développement web, applications mobiles',
            ],
            [
                'name' => 'Sciences',
                'description' => 'Physique, chimie, biologie et sciences naturelles',
            ],
            [
                'name' => 'Langues',
                'description' => 'Apprentissage des langues étrangères',
            ],
            [
                'name' => 'Business',
                'description' => 'Entrepreneuriat, marketing, gestion et finance',
            ],
            [
                'name' => 'Arts & Design',
                'description' => 'Graphisme, photographie, design et arts créatifs',
            ],
            [
                'name' => 'Santé & Bien-être',
                'description' => 'Fitness, nutrition, méditation et développement personnel',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
