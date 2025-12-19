<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create test users
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@gmail.com',
            'password' => Hash::make('123'),
        ]);

        $user2 = User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123'),
        ]);

        // Create sample posts
        Post::create([
            'user_id' => $user1->id,
            'content' => 'Hello everyone! This is my first post on this platform. Excited to be here!',
        ]);

        Post::create([
            'user_id' => $user2->id,
            'content' => 'Just finished an amazing book. Has anyone read "The Great Gatsby"? Would love to discuss!',
        ]);

        Post::create([
            'user_id' => $user1->id,
            'content' => 'Beautiful weather today! Perfect for a walk in the park. 🌞',
        ]);

        Post::create([
            'user_id' => $user2->id,
            'content' => 'Working on a new project. Can\'t wait to share it with you all soon!',
        ]);

        Post::create([
            'user_id' => $user1->id,
            'content' => 'Does anyone have recommendations for a good coffee shop downtown?',
        ]);
    }
}