@extends('layouts.admin')

@section('title', __('admin.employees'))
@section('page_title', __('admin.employees'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">{{ __('admin.employees') }}</li>
@endsection

@php
    $currentSort = $sort ?? 'created_at';
    $currentDir = $dir ?? 'desc';

    $sortDirFor = function (string $col) use ($currentSort, $currentDir): string {
        if ($currentSort !== $col) return 'asc';
        return $currentDir === 'asc' ? 'desc' : 'asc';
    };

    $sortIconFor = function (string $col) use ($currentSort, $currentDir): string {
        if ($currentSort !== $col) return 'fa-sort text-muted';
        return $currentDir === 'asc' ? 'fa-sort-up' : 'fa-sort-down';
    };

    $sortLink = function (string $col) use ($q, $sortDirFor) {
        return request()->fullUrlWithQuery([
            'sort' => $col,
            'dir'  => $sortDirFor($col),
        ]);
    };
@endphp

@section('content')
<div class="card">
    <div class="card-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <h3 class="card-title mb-0">{{ __('admin.employees') }}</h3>
            @if(!empty($q))
                <span class="badge text-bg-light">
                    {{ __('admin.search') }}: <span class="fw-semibold">{{ $q }}</span>
                </span>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('admin.employees.index') }}" class="d-flex align-items-center gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $q ?? '' }}"
                    class="form-control form-control-sm"
                    style="min-width: 240px;"
                    placeholder="{{ __('admin.search_placeholder_employees') }}"
                >
                <button class="btn btn-outline-secondary btn-sm" type="submit">
                    <i class="fas fa-search me-1"></i>{{ __('admin.search') }}
                </button>

                @if(!empty($q) || request()->has('sort') || request()->has('dir'))
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-times me-1"></i>{{ __('admin.clear') }}
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>{{ __('admin.create') }}
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>
                        <a class="text-decoration-none text-reset" href="{{ $sortLink('first_name') }}">
                            {{ __('admin.first_name') }}
                            <i class="fas {{ $sortIconFor('first_name') }} ms-1"></i>
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-reset" href="{{ $sortLink('last_name') }}">
                            {{ __('admin.last_name') }}
                            <i class="fas {{ $sortIconFor('last_name') }} ms-1"></i>
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-reset" href="{{ $sortLink('company') }}">
                            {{ __('admin.company') }}
                            <i class="fas {{ $sortIconFor('company') }} ms-1"></i>
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-reset" href="{{ $sortLink('email') }}">
                            {{ __('admin.email') }}
                            <i class="fas {{ $sortIconFor('email') }} ms-1"></i>
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-reset" href="{{ $sortLink('phone') }}">
                            {{ __('admin.phone') }}
                            <i class="fas {{ $sortIconFor('phone') }} ms-1"></i>
                        </a>
                    </th>

                    <th class="text-end" style="width:180px;">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                    <tr>
                        <td class="fw-semibold">{{ $employee->first_name }}</td>
                        <td class="fw-semibold">{{ $employee->last_name }}</td>
                        <td>
                            @if($employee->company)
                                <span class="badge text-bg-light">{{ $employee->company->name }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $employee->email ?? '—' }}</td>
                        <td>{{ $employee->phone ?? '—' }}</td>

                        <td class="text-end">
                            <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.employees.destroy', $employee) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('{{ __('admin.confirm_delete') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            {{ __('admin.no_records') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <div class="text-muted small">
            @if($employees->total() > 0)
                {{ __('admin.showing') }}
                <span class="fw-semibold">{{ $employees->firstItem() }}</span>
                {{ __('admin.to') }}
                <span class="fw-semibold">{{ $employees->lastItem() }}</span>
                {{ __('admin.of') }}
                <span class="fw-semibold">{{ $employees->total() }}</span>
            @endif
        </div>

        <div>
            {{ $employees->links() }}
        </div>
    </div>
</div>
@endsection
