<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin PiyPlay',
            'email' => 'admin@piyplay.test',
            'password' => 'admin12345',
            'role' => 'admin',
        ]);

        User::forceCreate([
            'name' => 'User Uji',
            'email' => 'user@piyplay.test',
            'password' => 'user12345',
            'role' => 'user',
        ]);

        $kategori = [];
        foreach (['Petualangan 3D', 'Horor', 'Puzzle'] as $nama) {
            $kategori[$nama] = Category::forceCreate([
                'name' => $nama,
                'slug' => Str::slug($nama),
            ]);
        }

        Game::forceCreate([
            'category_id' => $kategori['Petualangan 3D']->id,
            'user_id' => $admin->id,
            'title' => 'Escape School',
            'slug' => 'escape-school',
            'description' => 'Game 3D petualangan keluar dari sekolah.',
            'itch_url' => 'https://juanpraba.itch.io/escape-school',
            'github_url' => 'https://github.com/luthfianapia2/Escape-school-8',
            'status' => 'rilis',
            'release_date' => now()->toDateString(),
        ]);

        Game::forceCreate([
            'category_id' => $kategori['Puzzle']->id,
            'user_id' => $admin->id,
            'title' => '99 Math Masters',
            'slug' => '99-math-masters',
            'description' => 'Game teka-teki matematika.',
            'status' => 'segera',
        ]);
    }
}