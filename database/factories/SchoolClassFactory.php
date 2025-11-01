<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'educational_level_id' => \App\Models\EducationalLevel::factory(),
            'school_year_id' => \App\Models\SchoolYear::factory(),
            'school_id' => \App\Models\School::factory(),
            'description' => $this->faker->sentence(),
        ];
    }
}
