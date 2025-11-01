<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseContent;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les catégories
        $mathCategory = Category::where('name', 'Mathématiques')->first();
        $techCategory = Category::where('name', 'Technologie')->first();
        $scienceCategory = Category::where('name', 'Sciences')->first();

        // Récupérer quelques utilisateurs enseignants (en supposant que nous en avons)
        $teachers = User::whereHas('roles', function($query) {
            $query->where('name', 'teacher');
        })->take(3)->get();

        // Si pas d'enseignants, utiliser le premier utilisateur
        if ($teachers->isEmpty()) {
            $teachers = User::take(3)->get();
        }

        if ($teachers->isEmpty()) {
            // Créer un utilisateur de test si aucun n'existe
            $teacher = User::create([
                'name' => 'Professeur Test',
                'email' => 'teacher@test.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);
            $teachers = collect([$teacher]);
        }

        $courses = [
            [
                'title' => 'Algèbre Linéaire Avancée',
                'description' => 'Un cours complet sur l\'algèbre linéaire, les matrices, les espaces vectoriels et les transformations linéaires.',
                'price' => 89.99,
                'category_id' => $mathCategory->id ?? 1,
                'teacher_id' => $teachers->first()->id,
                'thumbnail' => 'courses/algebra-linear.jpg',
                'contents' => [
                    [
                        'type' => 'video',
                        'file_path' => 'courses/algebra/intro.mp4',
                        'file_type' => 'mp4',
                        'duration' => 1800, // 30 minutes
                        'is_preview' => true,
                        'position' => 1,
                    ],
                    [
                        'type' => 'document',
                        'file_path' => 'courses/algebra/chapter1.pdf',
                        'file_type' => 'pdf',
                        'duration' => null,
                        'is_preview' => false,
                        'position' => 2,
                    ],
                    [
                        'type' => 'video',
                        'file_path' => 'courses/algebra/matrices.mp4',
                        'file_type' => 'mp4',
                        'duration' => 2400, // 40 minutes
                        'is_preview' => false,
                        'position' => 3,
                    ],
                ]
            ],
            [
                'title' => 'Développement Web avec Laravel',
                'description' => 'Apprenez à créer des applications web modernes avec Laravel, PHP et les meilleures pratiques.',
                'price' => 129.99,
                'category_id' => $techCategory->id ?? 2,
                'teacher_id' => $teachers->skip(1)->first()->id ?? $teachers->first()->id,
                'thumbnail' => 'courses/laravel-web.jpg',
                'contents' => [
                    [
                        'type' => 'video',
                        'file_path' => 'courses/laravel/introduction.mp4',
                        'file_type' => 'mp4',
                        'duration' => 900, // 15 minutes
                        'is_preview' => true,
                        'position' => 1,
                    ],
                    [
                        'type' => 'video',
                        'file_path' => 'courses/laravel/installation.mp4',
                        'file_type' => 'mp4',
                        'duration' => 1200, // 20 minutes
                        'is_preview' => false,
                        'position' => 2,
                    ],
                    [
                        'type' => 'document',
                        'file_path' => 'courses/laravel/guide.pdf',
                        'file_type' => 'pdf',
                        'duration' => null,
                        'is_preview' => false,
                        'position' => 3,
                    ],
                    [
                        'type' => 'video',
                        'file_path' => 'courses/laravel/routing.mp4',
                        'file_type' => 'mp4',
                        'duration' => 3000, // 50 minutes
                        'is_preview' => false,
                        'position' => 4,
                    ],
                ]
            ],
            [
                'title' => 'Physique Quantique pour Débutants',
                'description' => 'Une introduction accessible à la physique quantique et ses applications modernes.',
                'price' => 79.99,
                'category_id' => $scienceCategory->id ?? 3,
                'teacher_id' => $teachers->skip(2)->first()->id ?? $teachers->first()->id,
                'thumbnail' => 'courses/quantum-physics.jpg',
                'contents' => [
                    [
                        'type' => 'video',
                        'file_path' => 'courses/quantum/overview.mp4',
                        'file_type' => 'mp4',
                        'duration' => 1500, // 25 minutes
                        'is_preview' => true,
                        'position' => 1,
                    ],
                    [
                        'type' => 'document',
                        'file_path' => 'courses/quantum/theory.pdf',
                        'file_type' => 'pdf',
                        'duration' => null,
                        'is_preview' => false,
                        'position' => 2,
                    ],
                    [
                        'type' => 'video',
                        'file_path' => 'courses/quantum/experiments.mp4',
                        'file_type' => 'mp4',
                        'duration' => 2700, // 45 minutes
                        'is_preview' => false,
                        'position' => 3,
                    ],
                ]
            ],
        ];

        foreach ($courses as $courseData) {
            // Extraire le contenu du cours
            $contents = $courseData['contents'];
            unset($courseData['contents']);

            // Créer le cours
            $course = Course::create($courseData);

            // Créer le contenu du cours
            foreach ($contents as $contentData) {
                $course->contents()->create($contentData);
            }
        }
    }
}
