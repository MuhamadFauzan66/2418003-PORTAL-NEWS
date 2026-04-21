<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class NewsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Menampilkan daftar berita di halaman admin
    public function index()
    {
        $news = News::with('category')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    // Menampilkan form tambah berita
    public function create()
    {
        $categories = Category::all();
        return view('admin.news.create', compact('categories'));
    }

    // Menyimpan berita baru
    public function store(Request $request)
{
    // Validasi
    $request->validate([
        'title' => 'required|min:5|unique:news,title',
        'content' => 'required|min:20',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Siapkan data
    $data = $request->all();
    $data['slug'] = Str::slug($request->title);
    $data['user_id'] = auth()->id();
    $data['is_trending'] = $request->has('is_trending') ? true : false;

    // Upload gambar
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . str_replace(' ', '_', $image->getClientOriginalName());
        $image->move(public_path('images/news'), $imageName);
        $data['image'] = 'images/news/' . $imageName;
    }

    // Simpan ke database
    News::create($data);
    
    Alert::success('Sukses!', 'Berita berhasil ditambahkan.');
    return redirect()->route('news.index');
}

    // Menampilkan form edit berita
    public function edit($id)
    {
        $news = News::findOrFail($id);
        $categories = Category::all();
        return view('admin.news.edit', compact('news', 'categories'));
    }

    // Mengupdate berita
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);
        
        // Validasi
        $request->validate([
            'title' => 'required|min:5|unique:news,title,' . $id,
            'content' => 'required|min:20',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Siapkan data
        $data = $request->all();
        $data['slug'] = Str::slug($request->title);
        $data['is_trending'] = $request->has('is_trending') ? true : false;

        // Upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($news->image && file_exists(public_path($news->image))) {
                unlink(public_path($news->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . str_replace(' ', '_', $image->getClientOriginalName());
            $image->move(public_path('images/news'), $imageName);
            $data['image'] = 'images/news/' . $imageName;
        }

        // Update database
        $news->update($data);
        
        Alert::success('Sukses!', 'Berita berhasil diperbarui.');
        return redirect()->route('news.index');
    }

    // Menghapus berita
    public function destroy($id)
    {
        $news = News::findOrFail($id);
        
        // Hapus file gambar
        if ($news->image && file_exists(public_path($news->image))) {
            unlink(public_path($news->image));
        }
        
        $news->delete();
        
        Alert::success('Sukses!', 'Berita berhasil dihapus.');
        return redirect()->route('news.index');
    }
}