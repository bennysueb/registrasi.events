<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;


class NewsController extends Controller
{
    public function index()
    {
        // Ambil 1 berita utama (paling baru & featured)
        $featuredPost = Post::where('published_at', '<=', now())
            ->whereJsonContains('visibility_options', 'featured')
            ->latest('published_at')->first();

        // Ambil 5 berita terbaru (selain berita utama)
        $latestPosts = Post::where('published_at', '<=', now())
            ->when($featuredPost, fn($q) => $q->where('id', '!=', $featuredPost->id))
            ->latest('published_at')->take(5)->get();

        // Ambil semua kategori yang memiliki berita
        $categoriesWithPosts = Category::whereHas('posts', fn($q) => $q->where('published_at', '<=', now()))
            ->with(['posts' => fn($q) => $q->where('published_at', '<=', now())->latest()->take(4)])
            ->get();

        return view('news.index', compact('featuredPost', 'latestPosts', 'categoriesWithPosts'));
    }

    public function show(Post $post)
    {
        if (!$post->published_at || $post->published_at->isFuture()) {
            abort(404);
        }

        // Ambil berita terbaru untuk sidebar (Recent Posts)
        $recentPosts = Post::where('published_at', '<=', now())
            ->where('id', '!=', $post->id) // Jangan tampilkan post yang sedang dibuka
            ->latest('published_at')
            ->take(5)
            ->get();

        // Ambil berita terkait (You May Also Like)
        // Berita terkait bisa berdasarkan kategori yang sama
        $relatedPosts = Post::where('published_at', '<=', now())
            ->where('id', '!=', $post->id) // Jangan tampilkan post yang sedang dibuka
            ->where('category_id', $post->category_id)
            ->inRandomOrder() // Acak hasilnya
            ->take(4) // Ambil 4 berita terkait
            ->get();

        // Ambil kategori untuk sidebar (untuk daftar kategori)
        $categories = Category::withCount(['posts' => fn($q) => $q->where('published_at', '<=', now())])
            ->orderBy('posts_count', 'desc')
            ->get();

        // Ambil recommended posts (misalnya, yang memiliki flag 'recommended')
        $recommendedPosts = Post::where('published_at', '<=', now())
            ->whereJsonContains('visibility_options', 'recommended')
            ->where('id', '!=', $post->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('news.show', compact('post', 'recentPosts', 'relatedPosts', 'categories', 'recommendedPosts'));
    }
}
