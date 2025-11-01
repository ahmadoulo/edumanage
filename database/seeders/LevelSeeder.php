<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Level;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            [
                'name' => 'Primaire',
                'description' => 'Niveau d\'enseignement primaire',
                'order' => 1,
            ],
            [
                'name' => 'Collège',
                'description' => 'Niveau d\'enseignement secondaire (collège)',
                'order' => 2,
            ],
            [
                'name' => 'Lycée',
                'description' => 'Niveau d\'enseignement secondaire (lycée)',
                'order' => 3,
            ],
        ];

        foreach ($levels as $level) {
            Level::create($level);
        }
    }
}
