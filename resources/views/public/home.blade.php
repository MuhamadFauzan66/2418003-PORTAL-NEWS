@extends('layouts.public')

@section('title', 'Home - Portal Berita')

@section('content')

<style>

/* GLOBAL */
body {
    background: #f8fafc;
}

/* HERO */
.hero {
    background: linear-gradient(120deg, #1e293b, #2563eb);
    color: white;
    border-radius: 20px;
    padding: 60px 40px;
    margin-bottom: 40px;
}

.hero h1 {
    font-size: 2.8rem;
    font-weight: bold;
}

.hero p {
    opacity: 0.9;
}

/* HEADLINE */
.headline-card {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    height: 400px;
}

.headline-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.headline-overlay {
    position: absolute;
    bottom: 0;
    padding: 20px;
    width: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    color: white;
}

/* CARD */
.news-card {
    border-radius: 15px;
    overflow: hidden;
    background: white;
    transition: 0.3s;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.news-card:hover {
    transform: translateY(-6px);
}

/* IMAGE */
.news-img {
    height: 200px;
    object-fit: cover;
    width: 100%;
}

/* BADGE */
.badge-cat {
    background: #2563eb;
    color: white;
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 12px;
}

/* BUTTON */
.btn-read {
    background: #2563eb;
    color: white;
    border-radius: 20px;
    padding: 6px 15px;
}

.btn-read:hover {
    background: #1d4ed8;
    color: white;
}

/* SIDEBAR */
.sidebar {
    border-radius: 15px;
    overflow: hidden;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.sidebar-header {
    background: #1e293b;
    color: white;
    padding: 15px;
    font-weight: bold;
}

.sidebar-item {
    padding: 12px 15px;
    transition: 0.2s;
}

.sidebar-item:hover {
    background: #f1f5f9;
    transform: translateX(5px);
}

/* TRENDING */
.trending-small {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.trending-small img {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 10px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .hero {
        padding: 30px;
    }

    .headline-card {
        height: 250px;
    }
}

</style>

<div class="container">

    <!-- HERO -->
    <div class="hero text-center">
        <h1>📰 Portal Berita Indonesia</h1>
        <p>Informasi cepat, akurat, dan terpercaya setiap hari</p>
    </div>

    <!-- HEADLINE -->
    @if($latestNews->count() > 0)
    <div class="headline-card mb-5">
        <img src="{{ $latestNews[0]->image ? asset($latestNews[0]->image) : 'https://via.placeholder.com/800x400' }}">
        <div class="headline-overlay">
            <span class="badge-cat">{{ $latestNews[0]->category->name }}</span>
            <h3>{{ $latestNews[0]->title }}</h3>
            <a href="{{ route('news.show', $latestNews[0]->slug) }}" class="btn btn-read btn-sm mt-2">Baca Berita</a>
        </div>
    </div>
    @endif

    <div class="row">

        <!-- MAIN -->
        <div class="col-md-8">

            <h4 class="mb-4 fw-bold">🕒 Berita Terbaru</h4>

            @foreach($latestNews->skip(1) as $news)
            <div class="news-card mb-3">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ $news->image ? asset($news->image) : 'https://via.placeholder.com/400x200' }}" class="news-img">
                    </div>
                    <div class="col-md-8">
                        <div class="p-3">
                            <span class="badge-cat">{{ $news->category->name }}</span>
                            <h5 class="mt-2">{{ $news->title }}</h5>
                            <p class="text-muted">{{ Str::limit($news->content, 120) }}</p>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('news.show', $news->slug) }}" class="btn btn-read btn-sm">
                                    Baca Selengkapnya
                                </a>
                                <small class="text-muted">
                                    👁 {{ $news->views }}
                                </small>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            {{ $latestNews->links() }}

        </div>

        <!-- SIDEBAR -->
        <div class="col-md-4">

            <!-- TRENDING -->
            <div class="sidebar mb-4">
                <div class="sidebar-header">
                    🔥 Trending
                </div>

                <div class="p-3">
                    @foreach($trendingNews as $news)
                    <div class="trending-small">
                        <img src="{{ $news->image ? asset($news->image) : 'https://via.placeholder.com/100x80' }}">
                        <div>
                            <a href="{{ route('news.show', $news->slug) }}">
                                {{ Str::limit($news->title, 40) }}
                            </a>
                            <br>
                            <small class="text-muted">👁 {{ $news->views }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- KATEGORI -->
            <div class="sidebar mb-4">
                <div class="sidebar-header">
                    📂 Kategori
                </div>

                @foreach($categories as $category)
                <div class="sidebar-item d-flex justify-content-between">
                    <a href="{{ route('category.news', $category->slug) }}">
                        {{ $category->name }}
                    </a>
                    <span class="badge bg-primary">{{ $category->news_count }}</span>
                </div>
                @endforeach
            </div>

            <!-- INFO -->
            <div class="sidebar">
                <div class="sidebar-header">
                    ℹ️ Statistik
                </div>

                <div class="p-3 text-center">
                    <h2>{{ $latestNews->total() }}</h2>
                    <p>Total Berita</p>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection