@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('page-title', 'Informasi Perusahaan')
@section('breadcrumb-active', 'Pengaturan')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Informasi Perusahaan</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('settings.updateCompany') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Perusahaan</label>
                                <input type="text" class="form-control" name="company_name" value="{{ old('company_name', $companyInfo['company_name']) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email Perusahaan</label>
                                <input type="email" class="form-control" name="company_email" value="{{ old('company_email', $companyInfo['company_email']) }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Telepon Perusahaan</label>
                                <input type="text" class="form-control" name="company_phone" value="{{ old('company_phone', $companyInfo['company_phone']) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Alamat Perusahaan</label>
                                <textarea class="form-control" name="company_address" rows="3" required>{{ old('company_address', $companyInfo['company_address']) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Informasi</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
