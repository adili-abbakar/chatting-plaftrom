<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Chat>
 */
class ChatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $randomNumber = random_int(1, 2);
        return [
            'name' => $randomNumber == 2 ? fake()->word() : null,
            'isPrivate' => $randomNumber == 2 ? false : true
        ];
    }
}
