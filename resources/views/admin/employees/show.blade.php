@extends('layouts.admin')

@section('title', __('admin.employee_details'))
@section('page_title', __('admin.employee_details'))

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.employees.index') }}">{{ __('admin.employees') }}</a></li>
    <li class="breadcrumb-item active">{{ __('admin.details') }}</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">{{ $employee->first_name }} {{ $employee->last_name }}</h3>
        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-pen me-1"></i>{{ __('admin.edit') }}
        </a>
    </div>

    <div class="card-body">
        <p class="mb-2"><strong>{{ __('admin.company') }}:</strong> {{ $employee->company?->name ?? '—' }}</p>
        <p class="mb-2"><strong>{{ __('admin.email') }}:</strong> {{ $employee->email ?? '—' }}</p>
        <p class="mb-2"><strong>{{ __('admin.phone') }}:</strong> {{ $employee->phone ?? '—' }}</p>
        <p class="mb-0"><strong>{{ __('admin.created_at') }}:</strong> {{ $employee->created_at }}</p>
    </div>

    <div class="card-footer">
        <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">
            {{ __('admin.back') }}
        </a>
    </div>
</div>
@endsection
