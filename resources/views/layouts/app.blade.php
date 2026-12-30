<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIM-PESANTREN-RBM') — Manajemen Pemeliharaan &amp; Sanitasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
{{-- Mobile & Tablet Offcanvas Sidebar (outside flex shell) --}}
<div class="offcanvas offcanvas-start sim-sidebar-offcanvas text-white no-print d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom border-white border-opacity-10 py-3">
        <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
            <span class="sim-sidebar-logo" style="width: 32px; height: 32px; font-size: 0.95rem;">
                <i class="bi bi-building-check"></i>
            </span>
            <div class="lh-1">
                <div class="fw-bold" style="font-size: 0.9rem;">SIM-PESANTREN</div>
                <small class="text-white-50" style="font-size: 0.68rem;">Risk-Based Maintenance</small>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-3 overflow-hidden">
        @include('layouts.partials.sidebar-nav')
    </div>
</div>

<div class="d-flex sim-app-shell">
    {{-- Desktop Sidebar --}}
    <aside class="sim-sidebar text-white d-none d-lg-flex flex-column p-3 no-print flex-shrink-0">
        @include('layouts.partials.sidebar-nav')
    </aside>

    <div class="sim-main-col">
        {{-- Refined Responsive Admin Header --}}
        <header class="sim-topbar px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-3 no-print">
            {{-- Left: Mobile Menu Trigger + Page Title & Inline Breadcrumb --}}
            <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
                <button class="btn btn-light border btn-sm d-lg-none flex-shrink-0 rounded-3" style="width: 36px; height: 36px;" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Menu Navigasi">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="min-w-0">
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold text-dark mb-0 text-truncate">@yield('title', 'Dashboard Eksekutif')</h6>
                    </div>
                    <nav aria-label="breadcrumb" class="d-none d-sm-block sim-breadcrumb">
                        <ol class="breadcrumb mb-0" style="font-size: 0.72rem;">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Beranda</a></li>
                            <li class="breadcrumb-item active text-secondary" aria-current="page">@yield('title', 'Dashboard')</li>
                        </ol>
                    </nav>
                </div>
            </div>

            {{-- Right: Standard Status + QR Shortcut + User Menu --}}
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                @php
                    $user = auth()->user();
                    $roleEnum = $user?->primaryRoleEnum();
                    $initials = collect(explode(' ', $user?->name ?? 'U'))->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                    $activeProfile = \App\Models\StandardsConfig::query()->where('is_active', true)->first();
                @endphp

                @if($activeProfile)
                    <a href="{{ route('standards.index') }}" class="sim-header-pill d-none d-md-inline-flex" title="Profil Standar Aktif">
                        <span class="status-dot"></span>
                        <span>Standar {{ $activeProfile->code }}</span>
                    </a>
                @endif

                <a href="{{ route('public.report.status') }}" target="_blank" class="sim-header-pill d-none d-sm-inline-flex" title="Cek Portal Laporan QR">
                    <i class="bi bi-qr-code text-primary"></i>
                    <span class="d-none d-xl-inline">Portal QR</span>
                </a>

                <div class="vr mx-1 d-none d-md-block text-secondary opacity-25" style="height: 24px;"></div>

                {{-- User Profile Dropdown --}}
                <div class="dropdown">
                    <button class="sim-user-trigger dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar-circle">{{ $initials }}</span>
                        <span class="text-start lh-sm d-none d-md-inline">
                            <span class="d-block fw-semibold text-dark" style="font-size: 0.82rem;">{{ $user?->name }}</span>
                            @if($roleEnum)
                                <span class="d-block text-muted" style="font-size: 0.68rem;">{{ $roleEnum->label() }}</span>
                            @endif
                        </span>
                        <i class="bi bi-chevron-down text-muted d-none d-md-inline" style="font-size: 0.72rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border rounded-3 p-2 mt-2" style="min-width: 240px;">
                        <li class="px-2 py-2 bg-light rounded-2 mb-1">
                            <div class="fw-bold small text-dark">{{ $user?->name }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.75rem;">{{ $user?->email }}</div>
                            @if($roleEnum)
                                <span class="badge rounded-pill {{ $roleEnum->badgeClass() }} mt-1">{{ $roleEnum->label() }}</span>
                            @endif
                        </li>
                        <li>
                            <a class="dropdown-item rounded-2 small py-2" href="{{ route('dashboard') }}">
                                <i class="bi bi-grid-1x2 me-2 text-primary"></i>Dashboard Eksekutif
                            </a>
                        </li>
                        @can('viewAny', \App\Models\StandardsConfig::class)
                        <li>
                            <a class="dropdown-item rounded-2 small py-2" href="{{ route('standards.index') }}">
                                <i class="bi bi-sliders2 me-2 text-success"></i>Konfigurasi Standar
                            </a>
                        </li>
                        @endcan
                        @can('viewAny', \App\Models\User::class)
                        <li>
                            <a class="dropdown-item rounded-2 small py-2" href="{{ route('users.index') }}">
                                <i class="bi bi-people me-2 text-info"></i>Pengguna &amp; Role
                            </a>
                        </li>
                        @endcan
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 small py-2 text-danger fw-semibold">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar dari Sistem
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Main Content Area --}}
        <main class="p-3 p-lg-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success border-0 bg-success-subtle text-success-emphasis alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 bg-danger-subtle text-danger-emphasis alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info border-0 bg-info-subtle text-info-emphasis alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger border-0 bg-danger-subtle text-danger-emphasis alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    <strong><i class="bi bi-exclamation-octagon-fill me-1"></i> Terjadi kesalahan validasi:</strong>
                    <ul class="mb-0 mt-1 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        {{-- Modern Responsive Admin Footer --}}
        <footer class="sim-footer px-3 px-lg-4 py-3 mt-auto no-print">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
                <div>
                    <strong class="text-dark">SIM-PESANTREN-RBM</strong>
                    <span class="mx-1">&middot;</span>
                    <span>Pemeliharaan Bangunan &amp; Sanitasi Berbasis Risiko &copy; {{ date('Y') }}</span>
                </div>
                <div class="d-flex flex-wrap justify-content-center gap-1">
                    <span class="badge bg-light text-secondary border">PP 16/2021</span>
                    <span class="badge bg-light text-secondary border">Permendikbudristek 22/2023</span>
                    <span class="badge bg-light text-secondary border">SNI 8153:2025</span>
                    <span class="badge bg-light text-secondary border">UU PDP 27/2022</span>
                </div>
            </div>
        </footer>
    </div>
</div>
@stack('scripts')
</body>
</html>
