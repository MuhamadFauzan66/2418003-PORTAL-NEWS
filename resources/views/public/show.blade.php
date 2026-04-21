@extends('layouts.public')

@section('title', $news->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('category.news', $news->category->slug) }}">{{ $news->category->name }}</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($news->title, 30) }}</li>
                </ol>
            </nav>
            
            <div class="card shadow-sm">
                @if($news->image && file_exists(public_path($news->image)))
                    <img src="{{ asset($news->image) }}" class="card-img-top" alt="{{ $news->title }}">
                @endif
                <div class="card-body">
                    <h1 class="card-title h2">{{ $news->title }}</h1>
                    <div class="text-muted mb-3">
                        <small><i class="far fa-user"></i> {{ $news->user->name ?? 'Admin' }}</small>
                        <small class="ms-3"><i class="far fa-calendar-alt"></i> {{ $news->created_at->format('d M Y, H:i') }}</small>
                        <small class="ms-3"><i class="far fa-eye"></i> {{ $news->views }} views</small>
                    </div>
                    <div class="card-text">
                        {!! nl2br(e($news->content)) !!}
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-link"></i> Berita Terkait
                </div>
                <div class="list-group list-group-flush">
                    @forelse($relatedNews as $related)
                    <a href="{{ route('news.show', $related->slug) }}" class="list-group-item list-group-item-action">
                        <small class="text-muted">{{ $related->category->name }}</small>
                        <h6 class="mb-1">{{ Str::limit($related->title, 50) }}</h6>
                    </a>
                    @empty
                    <div class="list-group-item">Tidak ada berita terkait</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection