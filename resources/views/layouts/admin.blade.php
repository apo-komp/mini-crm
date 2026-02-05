<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('admin.panel'))</title>

    @if (!app()->runningUnitTests())
     @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @endif

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    {{-- HEADER --}}
    <nav class="app-header navbar navbar-expand bg-body border-bottom px-2">
        <div class="container-fluid">

            {{-- Left: sidebar toggle --}}
            <ul class="navbar-nav me-2 flex-shrink-0">
                <li class="nav-item">
                    <a class="nav-link" href="#" role="button" data-lte-toggle="sidebar" aria-label="Toggle sidebar">
                        <i class="fa-solid fa-bars"></i>
                    </a>
                </li>
            </ul>

            {{-- Brand (truncates on small screens, won't push burger out) --}}
            <a class="navbar-brand fw-bold text-truncate me-2"
               style="max-width: 220px;"
               href="{{ route('admin.companies.index') }}">
                {{ __('admin.panel') }}
            </a>

            {{-- Right --}}
            <ul class="navbar-nav ms-auto align-items-center gap-2 flex-shrink-0">

                {{-- Language switcher (always visible) --}}
                <li class="nav-item">
                    <form method="POST" action="{{ route('lang.switch', app()->getLocale() === 'en' ? 'el' : 'en') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            {{ app()->getLocale() === 'en' ? 'EL' : 'EN' }}
                        </button>
                    </form>
                </li>

                <li class="nav-item d-none d-sm-flex align-items-center">
                    <span class="text-secondary small">
                        {{ auth()->user()->email ?? '' }}
                    </span>
                </li>

                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fa-solid fa-right-from-bracket me-1"></i>{{ __('admin.logout') }}
                        </button>
                    </form>
                </li>

                {{-- Control Sidebar toggle (RIGHT) --}}
                <li class="nav-item">
                    <a class="nav-link" href="#" role="button"
                       data-lte-toggle="control-sidebar" data-lte-slide="true"
                       aria-label="Toggle control sidebar">
                        <i class="fa-solid fa-sliders"></i>
                    </a>
                </li>
            </ul>

        </div>
    </nav>

    {{-- SIDEBAR (LEFT) --}}
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('admin.companies.index') }}" class="brand-link text-decoration-none">
                <span class="brand-text fw-bold">{{ __('admin.panel') }}</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="menu">

                    <li class="nav-item">
                        <a href="{{ route('admin.companies.index') }}"
                           class="nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}">
                            <i class="nav-icon fa-solid fa-building"></i>
                            <p>{{ __('admin.companies') }}</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.employees.index') }}"
                           class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                            <i class="nav-icon fa-solid fa-users"></i>
                            <p>{{ __('admin.employees') }}</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="app-main">

        {{-- Content Header --}}
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h3 class="mb-0">@yield('page_title', __('admin.dashboard'))</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end mb-0">
                            @yield('breadcrumbs')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="app-content">
            <div class="container-fluid pb-4">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>{{ __('admin.validation_error') }}</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>

    {{-- CONTROL SIDEBAR (RIGHT drawer) --}}
    <aside class="control-sidebar control-sidebar-dark">
        <div class="p-3">
            <h5 class="mb-3">{{ __('admin.right_sidebar') }}</h5>
            <p class="text-muted mb-0">{{ __('admin.right_sidebar_hint') }}</p>
        </div>
    </aside>

    {{-- FOOTER --}}
    <footer class="app-footer border-top">
        <div class="float-end d-none d-sm-inline">
            {{ __('admin.version') }} 1.0
        </div>
        <strong>&copy; {{ date('Y') }} {{ __('admin.panel') }}</strong>
    </footer>

</div>
</body>
</html>
