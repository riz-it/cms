@extends('layouts.admin')

@section('title', 'Ubah Artikel')
@section('page-title', 'Ubah Artikel')
@section('breadcrumb-active', 'Ubah Artikel')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('articles._form')
        </form>
    </div>
</div>
@endsection
