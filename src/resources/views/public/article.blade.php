@extends('layouts.public')

@section('title', $article->title)

@section('content')
<article class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            @if($article->category)
                <a href="{{ route('public.categories.show', $article->category->slug) }}" class="badge bg-soft-primary text-primary mb-3">
                    {{ $article->category->name }}
                </a>
            @endif
            <h1 class="display-6 fw-semibold">{{ $article->title }}</h1>
            <p class="text-muted mb-4">
                {{ optional($article->published_at)->format('d M Y') }}
                @if($article->author)
                    oleh {{ $article->author->name }}
                @endif
            </p>
            @if($article->featuredMedia?->url)
                <figure class="article-detail-thumbnail mx-auto mb-4">
                    <img src="{{ $article->featuredMedia->url }}" alt="{{ $article->title }}">
                </figure>
            @endif
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="article-content">
                        {!! $article->content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</article>
@endsection
