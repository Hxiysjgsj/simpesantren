<div class="mb-2 flex-shrink-0">
    <a href="{{ route('dashboard') }}" class="sim-sidebar-brand">
        <span class="sim-sidebar-logo" style="width: 34px; height: 34px; font-size: 1rem;">
            <i class="bi bi-building-check"></i>
        </span>
        <div class="lh-sm min-w-0">
            <div class="d-flex align-items-center gap-1">
                <span class="fw-bold text-truncate" style="font-size: 0.88rem; letter-spacing: 0.02em;">SIM-PESANTREN</span>
                <span class="badge bg-success bg-opacity-25 text-info border border-info border-opacity-25" style="font-size: 0.6rem;">RBM</span>
            </div>
            <div class="text-white-50 text-truncate" style="font-size: 0.68rem;">Pemeliharaan &amp; Sanitasi</div>
        </div>
    </a>
</div>

<nav class="nav flex-column flex-grow-1 flex-nowrap sim-sidebar-nav pe-1">
    <div class="nav-section-title pt-1">Utama</div>
    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2"></i><span>Dashboard Eksekutif</span>
    </a>

    <div class="nav-section-title">Aset &amp; Standar</div>
    <a href="{{ route('buildings.index') }}" class="nav-link {{ request()->routeIs('buildings.*') ? 'active' : '' }}">
        <i class="bi bi-buildings"></i><span>Gedung &amp; Asrama</span>
    </a>
    @can('viewAny', \App\Models\StandardsConfig::class)
    <a href="{{ route('standards.index') }}" class="nav-link {{ request()->routeIs('standards.*') ? 'active' : '' }}">
        <i class="bi bi-sliders2"></i><span>Standar Nasional/WHO</span>
    </a>
    @endcan

    <div class="nav-section-title">Inspeksi &amp; CMMS</div>
    @can('viewAny', \App\Models\Inspection::class)
    <a href="{{ route('inspections.index') }}" class="nav-link {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
        <i class="bi bi-clipboard2-check"></i><span>Inspeksi PP 16/2021</span>
    </a>
    @endcan
    @can('viewAny', \App\Models\Finding::class)
    <a href="{{ route('findings.index') }}" class="nav-link {{ request()->routeIs('findings.*') ? 'active' : '' }}">
        <i class="bi bi-exclamation-diamond"></i><span>Temuan &amp; Risiko</span>
    </a>
    @endcan
    @can('viewAny', \App\Models\WorkOrder::class)
    <a href="{{ route('work-orders.index') }}" class="nav-link {{ request()->routeIs('work-orders.*') ? 'active' : '' }}">
        <i class="bi bi-wrench-adjustable"></i><span>Work Order (CMMS)</span>
    </a>
    @endcan

    <div class="nav-section-title">Sanitasi &amp; Kepatuhan</div>
    @can('viewAny', \App\Models\WaterUtility::class)
    <a href="{{ route('water.index') }}" class="nav-link {{ request()->routeIs('water.*') ? 'active' : '' }}">
        <i class="bi bi-droplet-half"></i><span>Air &amp; Limbah (SNI)</span>
    </a>
    @endcan
    @can('viewAny', \App\Models\EnvHealthAggregate::class)
    <a href="{{ route('env-health.index') }}" class="nav-link {{ request()->routeIs('env-health.*') ? 'active' : '' }}">
        <i class="bi bi-heart-pulse"></i><span>Kesling &amp; Skabies</span>
    </a>
    @endcan
    @can('viewAny', \App\Models\SlfDocument::class)
    <a href="{{ route('slf.index') }}" class="nav-link {{ request()->routeIs('slf.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-lock2"></i><span>Arsip PBG / SLF</span>
    </a>
    @endcan
    @can('viewAny', \App\Models\PublicReport::class)
    <a href="{{ route('public-reports.index') }}" class="nav-link {{ request()->routeIs('public-reports.*') ? 'active' : '' }}">
        <i class="bi bi-qr-code-scan"></i><span>Laporan QR Publik</span>
    </a>
    @endcan

    @can('viewAny', \App\Models\User::class)
    <div class="nav-section-title">Administrasi</div>
    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i><span>Pengguna &amp; Role</span>
    </a>
    <a href="{{ route('audit-logs.index') }}" class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
        <i class="bi bi-shield-check"></i><span>Log Audit</span>
    </a>
    @endcan
</nav>

<div class="mt-2 flex-shrink-0 sim-sidebar-footer">
    <div class="d-flex align-items-center justify-content-between mb-1">
        <span class="d-inline-flex align-items-center gap-2 text-white fw-semibold" style="font-size: 0.76rem;">
            <span class="status-dot"></span>
            Privasi UU PDP
        </span>
        <span class="badge bg-success bg-opacity-25 text-info border border-info border-opacity-25" style="font-size: 0.65rem;">Aktif</span>
    </div>
    <div class="text-white-50" style="font-size: 0.68rem;">
        Disk privat &amp; agregat anonim
    </div>
</div>
