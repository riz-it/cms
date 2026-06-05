@extends('layouts.public')

@section('title', $category->name)

@section('content')
<section class="container py-5">
    <h1 class="h3 mb-2">{{ $category->name }}</h1>
    @if($category->description)
        <p class="text-muted mb-4">{{ $category->description }}</p>
    @endif
    <div class="row g-4">
        @forelse($articles as $article)
            <div class="col-md-6 col-xl-4">
                @include('public._article-card', ['article' => $article])
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border mb-0">Belum ada artikel dalam kategori ini.</div>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $articles->links() }}</div>
</section>
@endsection
