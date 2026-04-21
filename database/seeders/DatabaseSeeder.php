<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\News;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create categories
        $categories = [
            ['name' => 'Teknologi', 'slug' => 'teknologi', 'description' => 'Berita seputar teknologi terbaru'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Berita olahraga terkini'],
            ['name' => 'Politik', 'slug' => 'politik', 'description' => 'Berita politik nasional'],
            ['name' => 'Ekonomi', 'slug' => 'ekonomi', 'description' => 'Berita ekonomi dan bisnis'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan', 'description' => 'Tips dan berita kesehatan'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create dummy news (10 articles)
        $newsData = [
            ['title' => 'Laravel 11 Resmi Dirilis', 'content' => 'Laravel 11 hadir dengan berbagai fitur baru...'],
            ['title' => 'Timnas Indonesia Menang Besar', 'content' => 'Kemenangan telak diraih Timnas Indonesia...'],
            ['title' => 'Pemilu 2024 Semakin Dekat', 'content' => 'Persiapan pemilu semakin matang...'],
            ['title' => 'Inflasi Terkendali', 'content' => 'Angka inflasi menunjukkan tren menurun...'],
            ['title' => 'Cara Menjaga Kesehatan di Musim Hujan', 'content' => 'Tips mudah menjaga kesehatan...'],
        ];

        for ($i = 0; $i < 10; $i++) {
            $newsIdx = $i % count($newsData);
            News::create([
                'title' => $newsData[$newsIdx]['title'] . ' ' . ($i + 1),
                'slug' => \Str::slug($newsData[$newsIdx]['title'] . '-' . ($i + 1)),
                'content' => $newsData[$newsIdx]['content'] . ' ' . str_repeat('Lorem ipsum dolor sit amet. ', 20),
                'category_id' => rand(1, 5),
                'user_id' => 1,
                'is_trending' => rand(0, 1),
                'views' => rand(0, 1000),
            ]);
        }
    }
}