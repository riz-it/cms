@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('page-title', 'Tambah Artikel')
@section('breadcrumb-active', 'Tambah Artikel')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @include('articles._form')
        </form>
    </div>
</div>
@endsection
