@extends('layouts.public')

@section('title', 'Artikel')

@section('content')
<section class="hero py-5">
    <div class="container">
        <span class="badge bg-soft-primary text-primary mb-3">Arsip Konten</span>
        <h1 class="display-6 fw-semibold mb-2">Artikel</h1>
        <p class="text-muted mb-0">Kumpulan berita, informasi, dan publikasi terbaru.</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        @forelse($articles as $article)
            <div class="col-md-6 col-xl-4">
                @include('public._article-card', ['article' => $article])
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border mb-0">Belum ada artikel terbit.</div>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $articles->links() }}</div>
</section>
@endsection
