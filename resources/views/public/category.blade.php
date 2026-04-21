@extends('layouts.public')

@section('title', 'Kategori: ' . $category->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <!-- Header Kategori -->
            <div class="mb-4">
                <h1 class="border-bottom pb-2">
                    <i class="fas fa-folder-open"></i> Kategori: {{ $category->name }}
                </h1>
                <p class="text-muted">Menampilkan {{ $news->total() }} berita dalam kategori {{ $category->name }}</p>
            </div>
            
            <!-- Daftar Berita -->
            @forelse($news as $item)
            <div class="card mb-3 shadow-sm">
                <div class="row g-0">
                    <div class="col-md-4">
                        @if($item->image && file_exists(public_path($item->image)))
                            <img src="{{ asset($item->image) }}" class="img-fluid rounded-start" style="height: 180px; width: 100%; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/400x180?text=No+Image" class="img-fluid rounded-start">
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->title }}</h5>
                            <p class="card-text">{{ Str::limit($item->content, 120) }}</p>
                            <a href="{{ route('news.show', $item->slug) }}" class="btn btn-sm btn-primary">Baca Selengkapnya →</a>
                        </div>
                        <div class="card-footer text-muted">
                            <small><i class="far fa-calendar"></i> {{ $item->created_at->format('d M Y') }}</small>
                            <small class="ms-3"><i class="far fa-eye"></i> {{ $item->views }} views</small>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada berita dalam kategori {{ $category->name }}.
            </div>
            @endforelse
            
            {{ $news->links() }}
        </div>
        
        <div class="col-md-4">
            <!-- Sidebar Kategori -->
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-folder"></i> Semua Kategori
                </div>
                <ul class="list-group list-group-flush">
                    @foreach($categories as $cat)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('category.news', $cat->slug) }}" class="text-decoration-none">
                            {{ $cat->name }}
                        </a>
                        <span class="badge bg-primary rounded-pill">{{ $cat->news_count }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection