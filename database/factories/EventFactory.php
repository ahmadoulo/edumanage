<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition()
    {
        return [
            'school_id' => fn() => \App\Models\School::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'start_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'end_date' => $this->faker->dateTimeBetween('+1 day', '+2 months'),
            'location' => $this->faker->address,
            'created_by' => fn() => \App\Models\User::factory(),
            'is_public' => $this->faker->boolean(70),
        ];
    }
}
