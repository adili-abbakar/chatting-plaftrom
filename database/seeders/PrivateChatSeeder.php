<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\PrivateChat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PrivateChatSeeder extends Seeder
{
    /**
     * Run the database seeds.  
     */
    public function run(): void
    {
        PrivateChat::factory()->count(10)->has(Message::factory()->count(5))->create();
    }
}
