@extends('layouts.admin')

@section('title', 'Create Permission')
@section('page-title', 'Create Permission')
@section('breadcrumb-active', 'Create Permission')
@section('breadcrumb-parent', 'Permissions')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('permissions.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Permission Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary w-md">Save</button>
                        <a href="{{ route('permissions.index') }}" class="btn btn-secondary w-md">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
