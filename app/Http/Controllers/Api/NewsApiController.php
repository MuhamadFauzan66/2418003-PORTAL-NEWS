<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsApiController extends Controller
{
    // ✅ GET semua berita
    public function index()
    {
        $news = News::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    // ✅ GET detail berita
    public function show($id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    // ✅ POST tambah berita
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $news = News::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content
        ]);

        return response()->json([
            'success' => true,
            'data' => $news
        ], 201);
    }

    // ✅ PUT update berita
    public function update(Request $request, $id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        $news->update([
            'title' => $request->title ?? $news->title,
            'slug' => $request->title ? Str::slug($request->title) : $news->slug,
            'content' => $request->content ?? $news->content
        ]);

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    // ✅ DELETE berita
    public function destroy($id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        $news->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus'
        ]);
    }
}