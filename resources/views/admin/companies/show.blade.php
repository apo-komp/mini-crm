@extends('layouts.admin')

@section('title', __('admin.company_details'))
@section('page_title', __('admin.company_details'))

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.companies.index') }}">{{ __('admin.companies') }}</a></li>
    <li class="breadcrumb-item active">{{ __('admin.details') }}</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">{{ $company->name }}</h3>
        <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-pen me-1"></i>{{ __('admin.edit') }}
        </a>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <strong>{{ __('admin.logo') }}</strong><br>
                @if($company->logo)
                    <img src="{{ asset('storage/'.$company->logo) }}" alt="Logo"
                         style="width:120px;height:120px;object-fit:cover;border-radius:14px;">
                @else
                    <span class="text-muted">—</span>
                @endif
            </div>
            <div class="col-md-9">
                <p class="mb-2"><strong>{{ __('admin.email') }}:</strong> {{ $company->email ?? '—' }}</p>
                <p class="mb-2"><strong>{{ __('admin.website') }}:</strong>
                    @if($company->website)
                        <a href="{{ $company->website }}" target="_blank" rel="noopener">{{ $company->website }}</a>
                    @else
                        —
                    @endif
                </p>
                <p class="mb-0"><strong>{{ __('admin.created_at') }}:</strong> {{ $company->created_at }}</p>
            </div>
        </div>
    </div>

    <div class="card-footer">
        <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">
            {{ __('admin.back') }}
        </a>
    </div>
</div>
@endsection
