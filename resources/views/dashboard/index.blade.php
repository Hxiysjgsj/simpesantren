@extends('layouts.app')

@section('title', 'Dashboard Eksekutif')

@section('content')
@php
    $pFci = $summary['portfolio_fci'];
    $pSan = $summary['portfolio_sanitation'];
    $pWater = $summary['portfolio_water'];
    $activeStd = $summary['active_standard'];
    $toiletFulfillPct = $pSan['total_required_toilets'] > 0
        ? min(100, round(($pSan['total_active_toilets'] / $pSan['total_required_toilets']) * 100, 1))
        : 100;
@endphp

{{-- 1. Executive Command Header --}}
<div class="card card-kpi mb-4">
    <div class="card-body d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h4 class="fw-bold mb-0">Dashboard Eksekutif &amp; KPI Risiko</h4>
                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                    <i class="bi bi-check-circle-fill me-1"></i>Standar {{ $activeStd->code }}
                </span>
            </div>
            <div class="text-muted small mt-1">
                {{ $summary['total_buildings'] }} Asrama Aktif &middot; {{ number_format($summary['total_santri']) }} Santri &middot; {{ $activeStd->name }}
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            @can('switchProfile', \App\Models\StandardsConfig::class)
            <div class="nav-pills-modern border">
                @foreach($profiles as $profile)
                    <form action="{{ route('standards.switch') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="profile_id" value="{{ $profile->id }}">
                        <button type="submit" class="nav-link {{ $profile->is_active ? 'active' : '' }}" title="{{ $profile->name }}">
                            {{ $profile->code }} (1:{{ $profile->toilet_ratio_male }} / 1:{{ $profile->toilet_ratio_female }})
                        </button>
                    </form>
                @endforeach
            </div>
            @endcan

            @if(auth()->user()->hasAnyRole(['super_admin', 'pimpinan', 'manajer_sarpras']))
            <div class="d-flex gap-2">
                <a href="{{ route('exports.compliance-pdf') }}" class="btn btn-outline-danger btn-sm px-3">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF Kepatuhan
                </a>
                <a href="{{ route('exports.compliance-xlsx') }}" class="btn btn-outline-success btn-sm px-3">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel Rekap
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Emergency P1 / Zero Toilet Banner --}}
@if($activeP1Findings->isNotEmpty() || $pSan['has_critical_zero_toilet'])
    <div class="alert alert-danger border-0 border-start border-4 border-danger shadow-sm rounded-3 mb-4 bg-danger-subtle text-danger-emphasis">
        <div class="d-flex align-items-start gap-3">
            <div class="kpi-icon-box bg-danger text-white">
                <i class="bi bi-exclamation-octagon-fill"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1">PERINGATAN DARURAT KESELAMATAN JIWA / SANITASI KRITIS</h6>
                @if($activeP1Findings->isNotEmpty())
                    <p class="mb-1 small">Terdapat <strong>{{ $activeP1Findings->count() }} temuan Life-Safety P1 aktif</strong> (SLA &le; 24 jam, memaksa status risiko gedung menjadi CRITICAL):</p>
                    <ul class="mb-1 small">
                        @foreach($activeP1Findings as $f)
                            <li><strong>{{ $f->building->name }}</strong>: <a href="{{ route('findings.show', $f) }}" class="fw-semibold text-danger">{{ $f->title }}</a></li>
                        @endforeach
                    </ul>
                @endif
                @if($pSan['has_critical_zero_toilet'])
                    <p class="mb-0 small">Terdeteksi gedung berpenghuni dengan <strong>0 toilet aktif (CRITICAL_ZERO_TOILET)</strong>.</p>
                @endif
            </div>
        </div>
    </div>
@endif

{{-- 2. Equal 4-Column KPI Row --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bento-hero-card h-100">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <div>
                        <div class="text-white-50 fw-semibold small">FCI Portofolio (CRV)</div>
                        <div class="fs-2 fw-bold mt-1">{{ number_format($pFci['portfolio_fci_pct'], 2) }}%</div>
                    </div>
                    <span class="badge rounded-pill {{ $pFci['effective_risk_level']->badgeClass() }}">{{ $pFci['effective_risk_level']->label() }}</span>
                </div>
                <div class="mt-3 pt-2 border-top border-white border-opacity-10 d-flex flex-wrap justify-content-between gap-1 small text-white-50">
                    <span>DM: <strong class="text-white">Rp {{ number_format($pFci['total_dm_rp'] / 1_000_000, 0) }} Jt</strong></span>
                    <span>CRV: <strong class="text-white">Rp {{ number_format($pFci['total_crv_rp'] / 1_000_000_000, 1) }} M</strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi card-kpi-hover h-100">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted fw-semibold small">Toilet Aktif ({{ $activeStd->code }})</span>
                        <span class="kpi-icon-box bg-primary-subtle text-primary" style="width: 34px; height: 34px; font-size: 1rem;"><i class="bi bi-door-closed"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-dark">
                        {{ $pSan['total_active_toilets'] }}
                        <span class="text-muted fw-normal fs-6">/ {{ $pSan['total_toilets'] }} unit</span>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress mb-2" style="height: 5px;">
                        <div class="progress-bar bg-primary" style="width: {{ $toiletFulfillPct }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Wajib {{ $pSan['total_required_toilets'] }} bilik</span>
                        <span class="fw-semibold {{ $pSan['total_deficit'] > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $pSan['total_deficit'] > 0 ? 'Defisit '.$pSan['total_deficit'] : 'Terpenuhi' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi card-kpi-hover h-100">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted fw-semibold small">Air Bersih (SNI 8153)</span>
                        <span class="kpi-icon-box bg-info-subtle text-info-emphasis" style="width: 34px; height: 34px; font-size: 1rem;"><i class="bi bi-droplet-fill"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-dark">
                        {{ number_format($pWater['pct_ideal'], 1) }}%
                        <span class="text-muted fw-normal fs-6">ideal</span>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress mb-2" style="height: 5px;">
                        <div class="progress-bar bg-info" style="width: {{ min(100, $pWater['pct_ideal']) }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between gap-1 small text-muted text-nowrap">
                        <span>{{ number_format($pWater['total_daily_supply_l']/1000, 0) }}/{{ number_format($pWater['total_ideal_l']/1000, 0) }} m&sup3;</span>
                        <span>Limbah {{ number_format($pWater['total_waste_min_l']/1000, 0) }}&ndash;{{ number_format($pWater['total_waste_max_l']/1000, 0) }} m&sup3;</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi card-kpi-hover h-100">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted fw-semibold small">Prevalensi Skabies 30h</span>
                        <span class="kpi-icon-box bg-danger-subtle text-danger" style="width: 34px; height: 34px; font-size: 1rem;"><i class="bi bi-heart-pulse"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-dark">
                        {{ number_format($summary['portfolio_scabies_rate_pct'], 1) }}%
                        <span class="text-muted fw-normal fs-6 text-nowrap">{{ $summary['total_scabies_30d'] }} kasus</span>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress mb-2" style="height: 5px;">
                        <div class="progress-bar bg-danger" style="width: {{ min(100, $summary['portfolio_scabies_rate_pct'] * 10) }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between gap-1 small text-nowrap">
                        <span class="text-success fw-semibold">Anonim PDP</span>
                        <a href="{{ route('public-reports.index') }}" class="text-decoration-none fw-semibold">{{ $pendingReportsCount }} Laporan QR</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 3. Balanced Charts Row (Both Always Visible) --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card card-kpi h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-fill text-success me-2"></i>FCI (%) &amp; Indeks Risiko Komposit</span>
                <span class="badge bg-light text-secondary border fw-normal">Per Gedung</span>
            </div>
            <div class="card-body">
                <div class="position-relative w-100" style="height: 230px;"><canvas id="buildingRiskChart"></canvas></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <div class="card card-kpi h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-droplet-fill text-info me-2"></i>Pasokan Air vs Ideal SNI</span>
                <span class="badge bg-light text-secondary border fw-normal">Liter / Hari</span>
            </div>
            <div class="card-body">
                <div class="position-relative w-100" style="height: 230px;"><canvas id="waterSupplyChart"></canvas></div>
            </div>
        </div>
    </div>
</div>

{{-- 4. Full-Width Risk Ranking Table --}}
<div class="card card-kpi mb-4 overflow-hidden">
    <div class="card-header bg-white fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-shield-exclamation text-danger me-2"></i>Peringkat Risiko Komposit Asrama</span>
        <span class="text-muted fw-normal small">Bobot: 30% FCI &middot; 25% Toilet &middot; 20% Air &middot; 15% Hunian &middot; 10% Skabies</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Asrama</th>
                    <th class="text-end">Santri</th>
                    <th class="text-end">FCI</th>
                    <th>Risiko</th>
                    <th>Toilet</th>
                    <th>Air SNI</th>
                    <th>Hunian &amp; Vent</th>
                    <th class="text-end">Skabies</th>
                    <th class="text-end">Indeks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summary['buildings'] as $row)
                    @php($b = $row['building'])
                    <tr>
                        <td>
                            <a href="{{ route('buildings.show', $b) }}" class="fw-bold text-dark text-decoration-none">{{ $b->name }}</a>
                            <div class="small text-muted">{{ $b->code }} &middot; {{ $b->typology->label() }} ({{ $b->gender_zone->value }})</div>
                        </td>
                        <td class="text-end">{{ number_format($b->total_santri) }}</td>
                        <td class="text-end fw-bold">{{ number_format($row['fci']['fci_pct'], 2) }}%</td>
                        <td>
                            <span class="badge rounded-pill {{ $row['effective_risk_level']->badgeClass() }}">{{ $row['effective_risk_level']->label() }}</span>
                            @if($row['fci']['has_active_p1'])<span class="badge rounded-pill bg-dark">P1</span>@endif
                        </td>
                        <td>
                            {{ $row['sanitation']['active_toilets'] }}/{{ $row['sanitation']['required_toilets'] }}
                            <span class="small fw-semibold {{ $row['sanitation']['deficit'] > 0 ? 'text-danger' : 'text-success' }}">
                                {{ $row['sanitation']['deficit'] > 0 ? '(-'.$row['sanitation']['deficit'].')' : '(OK)' }}
                            </span>
                        </td>
                        <td class="fw-semibold {{ $row['water']['pct_ideal'] < 100 ? 'text-warning-emphasis' : 'text-success' }}">
                            {{ number_format($row['water']['pct_ideal'], 1) }}%
                        </td>
                        <td>
                            <span>{{ $row['room_health']['area_per_santri_m2'] }} m&sup2;</span>
                            <span class="small {{ $row['room_health']['ventilation_compliant'] ? 'text-success' : 'text-danger' }}">
                                &middot; V:{{ $row['room_health']['ventilation_pct'] }}%
                            </span>
                        </td>
                        <td class="text-end">{{ $row['room_health']['scabies_count_30d'] }} ({{ $row['room_health']['scabies_rate_pct'] }}%)</td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-2">
                                <div class="progress d-none d-md-flex" style="width: 42px; height: 6px;">
                                    <div class="progress-bar {{ $row['composite_risk_index'] >= 50 ? 'bg-danger' : ($row['composite_risk_index'] >= 25 ? 'bg-warning' : 'bg-success') }}"
                                        style="width: {{ min(100, $row['composite_risk_index']) }}%"></div>
                                </div>
                                <span class="fw-bold {{ $row['composite_risk_index'] >= 50 ? 'text-danger' : ($row['composite_risk_index'] >= 25 ? 'text-warning-emphasis' : 'text-success') }}">
                                    {{ number_format($row['composite_risk_index'], 1) }}
                                </span>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- 5. Bottom Operational Row: Work Orders (7 cols) + SLF & Quick Actions (5 cols) --}}
<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card card-kpi h-100 overflow-hidden">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-wrench-adjustable text-primary me-2"></i>Work Order Aktif (CMMS)</span>
                <a href="{{ route('work-orders.index') }}" class="btn btn-sm btn-light border">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>No. WO</th><th>Asrama</th><th>Prioritas</th><th>Status</th><th>Tenggat</th></tr>
                    </thead>
                    <tbody>
                        @forelse($openWorkOrders->take(5) as $wo)
                            <tr>
                                <td><a href="{{ route('work-orders.show', $wo) }}" class="fw-bold text-decoration-none">{{ $wo->wo_number }}</a></td>
                                <td>{{ $wo->building->name }}</td>
                                <td><span class="badge rounded-pill {{ $wo->priority->badgeClass() }}">{{ $wo->priority->label() }}</span></td>
                                <td><span class="badge rounded-pill {{ $wo->status->badgeClass() }}">{{ $wo->status->label() }}</span></td>
                                <td class="text-muted small">{{ $wo->due_date->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada Work Order aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5 d-flex flex-column gap-3">
        <div class="card card-kpi">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-medical text-warning me-2"></i>Peringatan SLF (PP 16/2021)</span>
                <a href="{{ route('slf.index') }}" class="btn btn-sm btn-light border">Kelola Arsip</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($slfAlerts->take(3) as $doc)
                        <li class="list-group-item px-3 py-3 d-flex justify-content-between align-items-center gap-2">
                            <div class="lh-sm">
                                <div class="fw-semibold small">{{ $doc->building->name }} &mdash; {{ $doc->doc_type->label() }}</div>
                                <div class="text-muted small">{{ $doc->doc_number }} &middot; Habis {{ $doc->expiry_date?->format('d M Y') }}</div>
                            </div>
                            <span class="badge rounded-pill {{ $doc->reminder_status === 'expired' ? 'bg-danger' : 'bg-warning text-dark' }}">{{ strtoupper($doc->reminder_status) }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small py-3 text-center">Semua dokumen SLF dalam kondisi aman.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="card card-kpi">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-lightning-charge-fill text-success me-2"></i>Aksi Cepat Modul
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('buildings.index') }}" class="btn btn-light border w-100 text-start small">
                            <i class="bi bi-buildings me-1 text-primary"></i> Asrama &amp; QR
                        </a>
                    </div>
                    @can('create', \App\Models\Inspection::class)
                    <div class="col-6">
                        <a href="{{ route('inspections.create') }}" class="btn btn-light border w-100 text-start small">
                            <i class="bi bi-clipboard2-plus me-1 text-success"></i> Inspeksi PP 16
                        </a>
                    </div>
                    @endcan
                    @can('create', \App\Models\Finding::class)
                    <div class="col-6">
                        <a href="{{ route('findings.create') }}" class="btn btn-light border w-100 text-start small">
                            <i class="bi bi-exclamation-diamond me-1 text-warning"></i> Catat Temuan
                        </a>
                    </div>
                    @endcan
                    <div class="col-6">
                        <a href="{{ route('public-reports.index') }}" class="btn btn-light border w-100 text-start small">
                            <i class="bi bi-qr-code-scan me-1 text-info"></i> Laporan QR ({{ $pendingReportsCount }})
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const labels = @json($summary['buildings']->map(fn($r) => $r['building']->name)->values());
    const fciData = @json($summary['buildings']->map(fn($r) => $r['fci']['fci_pct'])->values());
    const riskData = @json($summary['buildings']->map(fn($r) => $r['composite_risk_index'])->values());
    const waterSupply = @json($summary['buildings']->map(fn($r) => $r['water']['daily_supply_l'])->values());
    const waterIdeal = @json($summary['buildings']->map(fn($r) => $r['water']['ideal_l'])->values());

    if (window.Chart) {
        const commonOpts = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.05)' } },
                x: { grid: { display: false } }
            }
        };

        new window.Chart(document.getElementById('buildingRiskChart'), {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label: 'FCI (%)', data: fciData, backgroundColor: '#f97316', borderRadius: 6 },
                    { label: 'Indeks Risiko', data: riskData, backgroundColor: '#0d4a43', borderRadius: 6 }
                ]
            },
            options: commonOpts
        });

        new window.Chart(document.getElementById('waterSupplyChart'), {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label: 'Suplai (L)', data: waterSupply, backgroundColor: '#10b981', borderRadius: 6 },
                    { label: 'Ideal SNI (L)', data: waterIdeal, backgroundColor: '#cbd5e1', borderRadius: 6 }
                ]
            },
            options: commonOpts
        });
    }
});
</script>
@endpush
