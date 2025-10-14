@extends('layouts.app')

@section('title', $article->title . ' - ArticleHub')

@section('content')
<section class="articles-section" style="margin-top: 80px;">
    <div class="container">
        <div class="modal-content" style="position: relative; display: block; max-width: 900px; margin: 0 auto;">
            <div class="modal-header">
                <h2 id="modalTitle">{{ $article->title }}</h2>
                <a href="{{ route('articles.index') }}" class="modal-close" style="text-decoration: none;">✕</a>
            </div>
            <div class="modal-body">
                <div class="modal-meta">
                    <span class="modal-author">{{ $article->author }}</span>
                    <span class="modal-date">{{ $article->date->format('d F Y') }}</span>
                    <span class="modal-category">{{ $article->category }}</span>
                </div>
                <div class="modal-image">
                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
                </div>
                <div class="modal-text">
                    {{ $article->content }}
                </div>
                
                @if(auth()->check())
                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <a href="{{ route('articles.edit', $article) }}" class="cta-btn" style="text-decoration: none; display: inline-block; padding: 0.75rem 1.5rem;">
                        Edit Article
                    </a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cta-btn" style="background: #dc2626; border: none; cursor: pointer;">
                            Delete Article
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection