<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    \App\Models\Article::insert([
        [
            'user_id' => 1,
            'category_id' => 1,
            'title' => 'Belajar Laravel untuk Pemula',
            'slug' => 'belajar-laravel-untuk-pemula',
            'content' => 'Ini adalah artikel pertama tentang Laravel.',
            'thumbnail' => null,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'user_id' => 1,
            'category_id' => 2,
            'title' => 'Dasar-dasar PHP',
            'slug' => 'dasar-dasar-php',
            'content' => 'Artikel ini membahas dasar PHP.',
            'thumbnail' => null,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'user_id' => 1,
            'category_id' => 3,
            'title' => 'Pengenalan Database',
            'slug' => 'pengenalan-database',
            'content' => 'Artikel tentang konsep dasar database.',
            'thumbnail' => null,
            'status' => 'draft',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    }
}
