@extends('layouts.admin')

@section('title', 'Artikel')
@section('page-title', 'Artikel')
@section('breadcrumb-active', 'Artikel')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">Daftar Artikel</h4>
        @can('article-create')
            <a href="{{ route('articles.create') }}" class="btn btn-primary btn-sm">Tambah Artikel</a>
        @endcan
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form class="row g-2 mb-3">
            <div class="col-md-4"><input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Cari judul"></div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-light w-100">Filter</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Published</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td>{{ $article->title }}</td>
                            <td>{{ $article->category?->name ?? '-' }}</td>
                            <td><span class="badge {{ $article->status === 'published' ? 'bg-success' : 'bg-secondary' }}">{{ $article->status }}</span></td>
                            <td>{{ optional($article->published_at)->format('d M Y H:i') ?? '-' }}</td>
                            <td class="text-end">
                                @can('article-edit')
                                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-soft-primary btn-sm">Ubah</a>
                                @endcan
                                @can('article-delete')
                                    <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-soft-danger btn-sm" onclick="return confirm('Hapus artikel ini?')">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada artikel</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $articles->links() }}
    </div>
</div>
@endsection
