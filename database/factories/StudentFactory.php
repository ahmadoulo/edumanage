<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition()
    {
        $user = \App\Models\User::factory()->create();
        $class = \App\Models\SchoolClass::factory()->create();
        return [
            'user_id' => $user->id,
            'class_id' => $class->id,
            'school_id' => $class->school_id,
            'birth_date' => $this->faker->date('Y-m-d', '-10 years'), // Ensure valid birth_date
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'matricule' => strtoupper($this->faker->lexify('???')) . '-' . date('Y') . '-0001-' . $this->faker->unique()->numberBetween(100, 999),
        ];
    }
}
