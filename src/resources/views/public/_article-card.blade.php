<article class="card article-card shadow-sm border-0">
    <a href="{{ route('public.articles.show', $article->slug) }}" class="article-thumbnail d-block">
        @if($article->featuredMedia?->url)
            <img src="{{ $article->featuredMedia->url }}" class="card-img-top" alt="{{ $article->title }}">
        @else
            <span class="article-thumbnail-placeholder">
                <i class="bx bx-news"></i>
            </span>
        @endif
    </a>
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2 small text-muted">
            @if($article->category)
                <a href="{{ route('public.categories.show', $article->category->slug) }}" class="badge bg-soft-primary text-primary">
                    {{ $article->category->name }}
                </a>
            @endif
            @if($article->published_at)
                <span>{{ $article->published_at->format('d M Y') }}</span>
            @endif
        </div>
        <h2 class="h5 mb-2">
            <a href="{{ route('public.articles.show', $article->slug) }}" class="article-card-title">
                {{ $article->title }}
            </a>
        </h2>
        <p class="text-muted mb-3">{{ $article->excerpt }}</p>
        <a href="{{ route('public.articles.show', $article->slug) }}" class="article-read-link">Baca artikel</a>
    </div>
</article>
