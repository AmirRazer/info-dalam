<?php

namespace App\Http\Controllers;

use App\Models\Post; // <-- Jangan lupa tambahkan ini
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman depan (homepage) dengan daftar postingan.
     */
    // app/Http/Controllers/HomeController.php

    // app/Http/Controllers/HomeController.php

public function index()
            {
                // Ambil 6 postingan terbaru untuk bagian utama
                $latestPosts = Post::with('user', 'category') // Langsung ambil data tanpa filter status
                             ->latest()
                             ->paginate(6);

        $carouselPosts = Post::with('user') // Langsung ambil data tanpa filter status
                               ->latest()
                               ->take(5)
                               ->get();
                
                return view('frontend.home', [
                    'latestPosts' => $latestPosts,
                    'carouselPosts' => $carouselPosts, // Kirim data carousel ke view
                ]);
            }

    /**
     * Menampilkan halaman detail untuk satu postingan.
     * (Kita tambahkan juga method show di sini untuk langkah selanjutnya)
     */
    public function show(Post $post)
    {
        // Pastikan hanya post yang sudah di-publish yang bisa diakses
        if ($post->status !== 'published') {
            abort(404);
        }
        
        return view('frontend.post-detail', compact('post'));
    }
}