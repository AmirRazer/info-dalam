<?php

namespace Database\Seeders;

use App\Models\Post; // <-- Jangan lupa import model Post
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gunakan PostFactory untuk membuat 50 data post palsu
        Post::factory()->count(50)->create();
    }
}