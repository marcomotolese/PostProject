<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        
        $user = User::first() ?? User::factory()->create([
            'name' => 'UserFirst',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
        ]);

    
       Post::create([
            'title'   => 'Cronaca',
            'content' => 'Nuove notizie',
            'user_id' => $user->id,
        ]);

        Post::create([
            'title'   => 'Secondo post',
            'content' => 'Contenuto del secondo post.',
            'user_id' => $user->id,
        ]);

        Post::create([
            'title'   => 'Terzo post',
            'content' => 'Contenuto del terzo post.',
            'user_id' => $user->id,
        ]);
    }
}