<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class PostController extends Controller
{
    public function index()
    {
        // Ambil post beserta relasi user dan category untuk efisiensi query
        $posts = Post::with('user', 'category')->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        // Ambil semua kategori untuk ditampilkan di form
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

   // app/Http/Controllers/PostController.php

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi gambar
        ]);

        $data = [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'category_id' => $validated['category_id'],
            'content' => $validated['content'],
            'user_id' => auth()->id(),
        ];

        // Cek jika ada file gambar yang diunggah
        if ($request->hasFile('featured_image')) {
            // Simpan gambar dan dapatkan path-nya
            $path = $request->file('featured_image')->store('post-images', 'public');
            $data['featured_image'] = $path;
        }

        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'category_id' => $validated['category_id'],
            'content' => $validated['content'],
        ];

        if ($request->hasFile('featured_image')) {
            // Hapus gambar lama jika ada
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }

            // Simpan gambar baru
            $path = $request->file('featured_image')->store('post-images', 'public');
            $data['featured_image'] = $path;
        }

        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        // Hapus gambar jika ada
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}