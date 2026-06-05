@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'CMS Dashboard')
@section('breadcrumb-active', 'Dashboard')

@section('content')
<div class="row">
    @foreach([
        ['label' => 'Total Artikel', 'value' => $totalArticles, 'icon' => 'bx bx-news'],
        ['label' => 'Published', 'value' => $publishedArticles, 'icon' => 'bx bx-check-circle'],
        ['label' => 'Draft', 'value' => $draftArticles, 'icon' => 'bx bx-edit'],
        ['label' => 'Kategori Aktif', 'value' => $activeCategories, 'icon' => 'bx bx-purchase-tag'],
    ] as $metric)
        <div class="col-xl-3 col-md-6">
            <div class="card card-h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <span class="text-muted mb-2 lh-1 d-block">{{ $metric['label'] }}</span>
                            <h4 class="mb-0">{{ number_format($metric['value'], 0, ',', '.') }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-primary text-white rounded-circle font-size-24">
                                <i class="{{ $metric['icon'] }}"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-transparent">
                <h4 class="card-title mb-0">Artikel Terbaru</h4>
                @can('article-create')
                    <a href="{{ route('articles.create') }}" class="btn btn-primary btn-sm">Tambah Artikel</a>
                @endcan
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentArticles as $article)
                                <tr>
                                    <td>{{ $article->title }}</td>
                                    <td>{{ $article->category?->name ?? '-' }}</td>
                                    <td><span class="badge {{ $article->status === 'published' ? 'bg-success' : 'bg-secondary' }}">{{ $article->status }}</span></td>
                                    <td>{{ $article->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada artikel</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-transparent">
                <h4 class="card-title mb-0">Media Terbaru</h4>
                @can('media-create')
                    <a href="{{ route('media.index') }}" class="btn btn-light btn-sm">Upload</a>
                @endcan
            </div>
            <div class="card-body">
                @forelse($recentMedia as $media)
                    <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                        <div class="avatar-xs me-3">
                            <span class="avatar-title rounded bg-soft-primary text-primary">
                                <i class="bx bx-file"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="text-truncate">{{ $media->original_name }}</div>
                            <small class="text-muted">{{ number_format($media->size / 1024, 1) }} KB</small>
                        </div>
                    </div>
                @empty
                    <div class="text-muted">Belum ada media.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
