@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-soft-primary text-primary mb-3">Portal Informasi</span>
                <h1 class="display-5 fw-semibold mb-3 hero-title">{{ $companyName ?? 'CMS' }}</h1>
                <p class="lead text-muted mb-4">Temukan berita, artikel, dan informasi terbaru yang diterbitkan oleh {{ $companyName ?? 'CMS' }}.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('public.articles') }}" class="btn btn-primary">Baca Artikel</a>
                    @if($categories->isNotEmpty())
                        <a href="#kategori" class="btn btn-outline-secondary">Lihat Kategori</a>
                    @endif
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-panel">
                    <div class="text-muted small mb-2">Informasi Perusahaan</div>
                    <h2 class="h5 mb-3">{{ $companyName ?? 'CMS' }}</h2>
                    <div class="d-flex gap-2 mb-2">
                        <i class="bx bx-map text-primary"></i>
                        <span>{{ \App\Models\Setting::getValue('company_address', 'Alamat perusahaan belum diatur.') }}</span>
                    </div>
                    <div class="d-flex gap-2 mb-2">
                        <i class="bx bx-phone text-primary"></i>
                        <span>{{ \App\Models\Setting::getValue('company_phone', '-') }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <i class="bx bx-envelope text-primary"></i>
                        <span>{{ \App\Models\Setting::getValue('company_email', '-') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4 mb-1 section-heading">Artikel Terbaru</h2>
            <p class="text-muted mb-0">Publikasi terbaru yang sudah tersedia untuk pembaca.</p>
        </div>
        <a href="{{ route('public.articles') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>

    @if($articles->isNotEmpty())
        @php($featuredArticle = $articles->first())
        <article class="featured-article shadow-sm mb-4">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-6">
                    <a href="{{ route('public.articles.show', $featuredArticle->slug) }}" class="article-thumbnail d-block h-100">
                        @if($featuredArticle->featuredMedia?->url)
                            <img src="{{ $featuredArticle->featuredMedia->url }}" alt="{{ $featuredArticle->title }}">
                        @else
                            <span class="article-thumbnail-placeholder">
                                <i class="bx bx-news"></i>
                            </span>
                        @endif
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3 small text-muted">
                            @if($featuredArticle->category)
                                <a href="{{ route('public.categories.show', $featuredArticle->category->slug) }}" class="badge bg-soft-primary text-primary">
                                    {{ $featuredArticle->category->name }}
                                </a>
                            @endif
                            @if($featuredArticle->published_at)
                                <span>{{ $featuredArticle->published_at->format('d M Y') }}</span>
                            @endif
                        </div>
                        <h3 class="h3 mb-3">
                            <a href="{{ route('public.articles.show', $featuredArticle->slug) }}" class="article-card-title">
                                {{ $featuredArticle->title }}
                            </a>
                        </h3>
                        <p class="text-muted mb-4">{{ $featuredArticle->excerpt }}</p>
                        <div>
                            <a href="{{ route('public.articles.show', $featuredArticle->slug) }}" class="btn btn-primary">Baca Artikel</a>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    @endif

    <div class="row g-4">
        @forelse($articles->skip(1) as $article)
            <div class="col-md-6 col-xl-4">
                @include('public._article-card', ['article' => $article])
            </div>
        @empty
            @if($articles->isEmpty())
                <div class="col-12">
                    <div class="alert alert-light border mb-0">Belum ada artikel terbit.</div>
                </div>
            @endif
        @endforelse
    </div>
</section>

<section class="landing-band py-5" id="kategori">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <h2 class="h5 mb-1 section-heading">Kategori</h2>
                <p class="text-muted mb-0">Jelajahi konten berdasarkan topik.</p>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @forelse($categories as $category)
                <a href="{{ route('public.categories.show', $category->slug) }}" class="btn btn-sm category-pill">{{ $category->name }}</a>
            @empty
                <span class="text-muted">Belum ada kategori aktif.</span>
            @endforelse
        </div>
    </div>
</section>
@endsection
