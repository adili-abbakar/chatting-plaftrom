<?php

namespace Database\Seeders;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class ChatUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    private function randomUsers()
    {
        $users = User::inRandomOrder()->get();

        if (count($users) <= 3) {
            User::factory()->count(3)->create();
        }

        return ['users' => $users];
    }

    public function run(): void
    {
        $chats = Chat::inRandomOrder()->get();
        $users = $this->randomUsers()['users'];

        for ($i = 0; $i < count($chats); $i++) {
            if ($chats[$i]->isPrivate) {
                $chats[$i]->users()->attach([$users[0]->id, $users[1]->id]);
            } else {
                $chats[$i]->users()->attach([$users[0]->id, $users[1]->id, $users[2]->id,]);
            }
        }
    }
}
