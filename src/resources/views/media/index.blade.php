@extends('layouts.admin')

@section('title', 'Media Library')
@section('page-title', 'Media Library')
@section('breadcrumb-active', 'Media Library')

@section('content')
<div class="row">
    <div class="col-lg-4">
        @can('media-create')
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">Upload Media</h4></div>
                <div class="card-body">
                    <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">File</label>
                            <input type="file" name="file" class="form-control" required>
                            <small class="text-muted">jpg, png, webp, gif, pdf, doc, xls. Maks 10MB.</small>
                        </div>
                        <button class="btn btn-primary">Upload</button>
                    </form>
                </div>
            </div>
        @endcan
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Daftar Media</h4></div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="row g-3">
                    @forelse($mediaItems as $media)
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="fw-semibold text-truncate">{{ $media->original_name }}</div>
                                <div class="text-muted small">{{ $media->mime_type }} · {{ number_format($media->size / 1024, 1) }} KB</div>
                                @if($media->url)
                                    <input type="text" class="form-control form-control-sm mt-2" value="{{ $media->url }}" readonly>
                                @endif
                                @can('media-delete')
                                    <form action="{{ route('media.destroy', $media) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-soft-danger btn-sm" onclick="return confirm('Hapus media ini?')">Hapus</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-light border mb-0">Belum ada media.</div>
                        </div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $mediaItems->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
