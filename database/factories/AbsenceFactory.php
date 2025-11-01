<?php

namespace Database\Factories;

use App\Models\Absence;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbsenceFactory extends Factory
{
    protected $model = Absence::class;

    public function definition()
    {
        $student = \App\Models\Student::factory()->create([
            'birth_date' => $this->faker->date('Y-m-d', '-10 years'), // Ensure valid birth_date
        ]);
        $subject = \App\Models\Subject::factory()->create();
        return [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'date' => $this->faker->date(),
            'start_time' => '08:00',
            'end_time' => '09:00',
            'reason' => $this->faker->optional()->sentence(),
        ];
    }
}
