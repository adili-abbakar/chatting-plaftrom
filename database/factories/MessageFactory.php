<?php

namespace Database\Factories;

use App\Models\Chat;
use App\Models\GroupChat;
use App\Models\PrivateChat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'body' => fake()->text(500),
            'user_id' => (User::inRandomOrder()->first()->id || User::factory()->create()->id),
            'chat_id' => Chat::inRandomOrder()->first()->id || Chat::factory()->create()
        ];
    }
}
