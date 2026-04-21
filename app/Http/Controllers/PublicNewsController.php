<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;

class PublicNewsController extends Controller
{
    // Halaman utama (homepage)
    public function index()
    {
        // Ambil 9 berita terbaru untuk ditampilkan di homepage
        $latestNews = News::with('category')->latest()->paginate(9);
        
        // Ambil 5 berita trending (jika ada, berdasarkan views terbanyak)
        $trendingNews = News::with('category')->orderBy('views', 'desc')->take(5)->get();
        
        // Ambil semua kategori untuk sidebar
        $categories = Category::withCount('news')->get();
        
        return view('public.home', compact('latestNews', 'trendingNews', 'categories'));
    }
    
    // Halaman detail berita
    public function show($slug)
    {
        $news = News::with(['category', 'user'])->where('slug', $slug)->firstOrFail();
        
        // Tambah jumlah views
        $news->increment('views');
        
        // Ambil berita terkait (kategori sama)
        $relatedNews = News::where('category_id', $news->category_id)
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(3)
            ->get();
        
        return view('public.show', compact('news', 'relatedNews'));
    }
    
    // Halaman berita berdasarkan kategori
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $news = News::where('category_id', $category->id)->latest()->paginate(9);
        $categories = Category::withCount('news')->get();
        
        return view('public.category', compact('category', 'news', 'categories'));
    }
}