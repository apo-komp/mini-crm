@extends('layouts.admin')

@section('title', __('admin.companies'))
@section('page_title', __('admin.companies'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">{{ __('admin.companies') }}</li>
@endsection

@php
    // helpers for sortable links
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
            <h3 class="card-title mb-0">{{ __('admin.companies') }}</h3>
            @if(!empty($q))
                <span class="badge text-bg-light">
                    {{ __('admin.search') }}: <span class="fw-semibold">{{ $q }}</span>
                </span>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('admin.companies.index') }}" class="d-flex align-items-center gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $q ?? '' }}"
                    class="form-control form-control-sm"
                    style="min-width: 220px;"
                    placeholder="{{ __('admin.search_placeholder_companies') }}"
                >
                <button class="btn btn-outline-secondary btn-sm" type="submit">
                    <i class="fas fa-search me-1"></i>{{ __('admin.search') }}
                </button>

                @if(!empty($q) || request()->has('sort') || request()->has('dir'))
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-times me-1"></i>{{ __('admin.clear') }}
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.companies.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>{{ __('admin.create') }}
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:90px;">{{ __('admin.logo') }}</th>

                    <th>
                        <a class="text-decoration-none text-reset" href="{{ $sortLink('name') }}">
                            {{ __('admin.name') }}
                            <i class="fas {{ $sortIconFor('name') }} ms-1"></i>
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-reset" href="{{ $sortLink('email') }}">
                            {{ __('admin.email') }}
                            <i class="fas {{ $sortIconFor('email') }} ms-1"></i>
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-reset" href="{{ $sortLink('website') }}">
                            {{ __('admin.website') }}
                            <i class="fas {{ $sortIconFor('website') }} ms-1"></i>
                        </a>
                    </th>

                    <th class="text-end" style="width:180px;">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                    <tr>
                        <td>
                            @if($company->logo)
                                <img src="{{ asset('storage/'.$company->logo) }}"
                                     alt="Logo"
                                     style="width:60px;height:60px;object-fit:cover;border-radius:10px;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <td class="fw-semibold">{{ $company->name }}</td>

                        <td>{{ $company->email ?? '—' }}</td>

                        <td>
                            @if($company->website)
                                <a href="{{ $company->website }}" target="_blank" rel="noopener">
                                    {{ $company->website }}
                                </a>
                            @else
                                —
                            @endif
                        </td>

                        <td class="text-end">
                            <a href="{{ route('admin.companies.show', $company) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>

                            <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-pen"></i>
                            </a>

                            <form action="{{ route('admin.companies.destroy', $company) }}"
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
                        <td colspan="5" class="text-center text-muted py-4">
                            {{ __('admin.no_records') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <div class="text-muted small">
            @if($companies->total() > 0)
                {{ __('admin.showing') }}
                <span class="fw-semibold">{{ $companies->firstItem() }}</span>
                {{ __('admin.to') }}
                <span class="fw-semibold">{{ $companies->lastItem() }}</span>
                {{ __('admin.of') }}
                <span class="fw-semibold">{{ $companies->total() }}</span>
            @endif
        </div>

        <div>
            {{ $companies->links() }}
        </div>
    </div>
</div>
@endsection
