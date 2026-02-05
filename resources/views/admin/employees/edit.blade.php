@extends('layouts.admin')

@section('title', __('admin.edit_employee'))
@section('page_title', __('admin.edit_employee'))

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.employees.index') }}">{{ __('admin.employees') }}</a></li>
    <li class="breadcrumb-item active">{{ __('admin.edit') }}</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">{{ __('admin.edit_employee') }}</h3>
    </div>

    <form action="{{ route('admin.employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('admin.first_name') }} *</label>
                    <input type="text" name="first_name" class="form-control"
                           value="{{ old('first_name', $employee->first_name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('admin.last_name') }} *</label>
                    <input type="text" name="last_name" class="form-control"
                           value="{{ old('last_name', $employee->last_name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('admin.company') }} *</label>
                    <select name="company_id" class="form-select" required>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}"
                                @selected(old('company_id', $employee->company_id) == $company->id)>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('admin.email') }}</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $employee->email) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('admin.phone') }}</label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone', $employee->phone) }}">
                </div>
            </div>
        </div>

        <div class="card-footer d-flex gap-2">
            <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">
                {{ __('admin.cancel') }}
            </a>
            <button class="btn btn-primary">
                <i class="fas fa-save me-1"></i>{{ __('admin.save') }}
            </button>
        </div>
    </form>
</div>
@endsection
