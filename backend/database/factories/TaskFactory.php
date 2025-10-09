<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->sentence(2)),
            'is_completed' => fake()->boolean(20),
            'user_id' => User::inRandomOrder()->first()->id ?? rand(0,45)
        ];
    }

    public function completed() {
        return $this->state([
            'is_completed' => true
        ]);
    }

    public function pending() {
        return $this->state([
            'is_completed' => false
        ]);
    }
}
