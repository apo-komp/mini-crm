@extends('layouts.admin')

@section('title', __('admin.edit_company'))
@section('page_title', __('admin.edit_company'))

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.companies.index') }}">{{ __('admin.companies') }}</a></li>
    <li class="breadcrumb-item active">{{ __('admin.edit') }}</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">{{ __('admin.edit_company') }}</h3>
    </div>

    <form action="{{ route('admin.companies.update', $company) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">{{ __('admin.name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $company->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('admin.email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $company->email) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('admin.website') }}</label>
                <input type="url" name="website" class="form-control" value="{{ old('website', $company->website) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('admin.logo') }} (min 100x100)</label>
                <input type="file" name="logo" class="form-control" accept="image/*">

                @if($company->logo)
                    <div class="mt-2">
                        <img src="{{ asset('storage/'.$company->logo) }}" alt="Logo"
                             style="width:80px;height:80px;object-fit:cover;border-radius:12px;">
                    </div>
                @endif
            </div>
        </div>

        <div class="card-footer d-flex gap-2">
            <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">
                {{ __('admin.cancel') }}
            </a>
            <button class="btn btn-primary">
                <i class="fas fa-save me-1"></i>{{ __('admin.save') }}
            </button>
        </div>
    </form>
</div>
@endsection
