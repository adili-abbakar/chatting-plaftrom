<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PrivateChat>
 */
class PrivateChatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    private function users()
    {
        $users = User::get();

        if (count($users) < 2) {
            $users = User::factory()->create(2);
        }

        return ['sender' => $users[0]->id,  'reciever' => $users[1]->id];
    }

    public function definition(): array
    {

        return [
            'sender_id' => (int)$this->users()['sender'],
            'reciever_id' => (int)$this->users()['reciever'],
        ];
    }
}
