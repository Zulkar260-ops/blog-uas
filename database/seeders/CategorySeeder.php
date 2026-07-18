<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       \App\Models\Category::insert([
        [
            'user_id' => 1,
            'name' => 'Laravel',
            'slug' => 'laravel',
            'description' => 'Artikel tentang Laravel',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'user_id' => 1,
            'name' => 'PHP',
            'slug' => 'php',
            'description' => 'Artikel tentang PHP',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'user_id' => 1,
            'name' => 'Database',
            'slug' => 'database',
            'description' => 'Artikel tentang Database',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    }
}