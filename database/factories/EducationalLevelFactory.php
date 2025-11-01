<?php

namespace Database\Factories;

use App\Models\EducationalLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

class EducationalLevelFactory extends Factory
{
    protected $model = EducationalLevel::class;

    public function definition()
    {
        return [
            'name' => $this->faker->unique()->word(),
        ];
    }
}
