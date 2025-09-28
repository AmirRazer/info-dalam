<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6);

        // DAFTAR GAMBAR CONTOH YANG AKAN DIPILIH ACAK
        $imagePlaceholders = [
            'placeholders/1.jpg',
            'placeholders/2.jpg',
            'placeholders/3.jpg',
            'placeholders/4.jpg',
            'placeholders/5.jpg',
        ];

        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'category_id' => Category::inRandomOrder()->first()->id,
            
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => fake()->paragraphs(10, true),
            
            // MEMBUAT GAMBAR DUMMY
            'featured_image' => fake()->randomElement($imagePlaceholders),

            // Baris untuk 'status' sudah kita hapus
        ];
    }
}