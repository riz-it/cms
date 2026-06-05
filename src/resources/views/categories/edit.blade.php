@extends('layouts.admin')

@section('title', 'Ubah Kategori')
@section('page-title', 'Ubah Kategori')
@section('breadcrumb-active', 'Ubah Kategori')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @method('PUT')
            @include('categories._form')
        </form>
    </div>
</div>
@endsection
