<?php

namespace Database\Factories;

use App\Models\BulletinDetail;
use App\Models\Bulletin;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

class BulletinDetailFactory extends Factory
{
    protected $model = BulletinDetail::class;

    public function definition()
    {
        return [
            'bulletin_id' => Bulletin::factory(),
            'subject_id' => Subject::factory(),
            'grade' => $this->faker->numberBetween(8, 20),
            'coefficient' => $this->faker->numberBetween(1, 5),
            'weighted_grade' => $this->faker->numberBetween(8, 20),
            'teacher_comment' => $this->faker->sentence(),
        ];
    }
}
