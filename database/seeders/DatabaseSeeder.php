<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Posts;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'username' => 'Ini admin',
            'email' => 'admin@example.com',
            'password' => 'admin123',
        ]);

        Posts::create([
            'title' => 'Judul Berita 1',
            'content' => 'Isi berita 1',
            'user_id' => 1,
        ]);

        Posts::create([
            'title' => 'Judul Berita 2',
            'content' => 'Isi berita 2',
            'user_id' => 1,
        ]);

    }
}
