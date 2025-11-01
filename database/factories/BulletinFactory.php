<?php

namespace Database\Factories;

use App\Models\Bulletin;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

class BulletinFactory extends Factory
{
    protected $model = Bulletin::class;

    public function definition()
    {
        return [
            'student_id' => Student::factory(),
            'class_id' => SchoolClass::factory(),
            'school_year_id' => 1,
            'term' => $this->faker->randomElement(['1', '2', '3']),
            'academic_year' => $this->faker->year(),
            'issue_date' => $this->faker->date(),
            'average' => $this->faker->randomFloat(2, 8, 18),
            'rank' => $this->faker->numberBetween(1, 30),
            'teacher_comment' => $this->faker->sentence(),
            'principal_comment' => $this->faker->sentence(),
            'ai_comment' => null,
        ];
    }
}
