@extends('layouts.app')

@section('title', 'Air Bersih & Limbah (SNI)')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold mb-1">Pemantauan Air Bersih &amp; Estimasi Limbah (M6)</h4>
    <p class="text-muted small mb-0">
        SNI 8153:2025: {{ $config->water_min_lpd }}-{{ $config->water_max_lpd }} L/org/hari (ideal {{ $config->water_ideal_lpd }} L) &middot;
        SNI 9294:2024 Air Limbah: {{ $config->waste_min_lpd }}-{{ $config->waste_max_lpd }} L/org/hari.
    </p>
</div>

<div class="row g-3 mb-3">
    @foreach($buildings as $b)
        @php($w = $complianceMap[$b->id])
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card card-kpi h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">{{ $b->name }}</span>
                        <span class="badge rounded-pill {{ $w['pct_ideal'] >= 100 ? 'bg-success' : 'bg-warning text-dark' }}">{{ $w['pct_ideal'] }}% Ideal</span>
                    </div>
                    <div class="small">
                        Suplai: <strong>{{ number_format($w['daily_supply_l'], 0, ',', '.') }} L/hr</strong> (Ideal {{ number_format($w['ideal_l'], 0, ',', '.') }} L)<br>
                        Est. Limbah (SNI 9294): {{ number_format($w['waste_min_l'], 0, ',', '.') }} - {{ number_format($w['waste_max_l'], 0, ',', '.') }} L/hr<br>
                        Kualitas Fisik: <span class="badge {{ $w['physically_compliant'] ? 'bg-success' : 'bg-danger' }}">{{ $w['physically_compliant'] ? 'Memenuhi' : 'Tidak Memenuhi' }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@can('create', \App\Models\WaterUtility::class)
<div class="card card-kpi mb-3">
    <div class="card-header bg-white fw-bold">Catat Pengukuran Air Bersih Harian</div>
    <div class="card-body">
        <form action="{{ route('water.store') }}" method="POST" class="row g-2 align-items-end">
            @csrf
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label small mb-1">Asrama</label>
                <select name="building_id" class="form-select form-select-sm" required>
                    @foreach($buildings as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-6 col-sm-6 col-lg-2"><label class="form-label small mb-1">Tanggal</label><input type="date" name="recorded_date" class="form-control form-control-sm" value="{{ now()->toDateString() }}" required></div>
            <div class="col-6 col-sm-4 col-lg-2"><label class="form-label small mb-1">Tandon (L)</label><input type="number" name="tank_capacity_l" class="form-control form-control-sm" value="25000" required></div>
            <div class="col-6 col-sm-4 col-lg-2"><label class="form-label small mb-1">Suplai/hr (L)</label><input type="number" name="daily_supply_l" class="form-control form-control-sm" value="35000" required></div>
            <div class="col-6 col-sm-4 col-lg-2"><label class="form-label small mb-1">Sumber</label>
                <select name="water_source" class="form-select form-select-sm">
                    @foreach(\App\Enums\WaterSource::cases() as $ws)<option value="{{ $ws->value }}">{{ $ws->label() }}</option>@endforeach
                </select>
            </div>
            <div class="col-6 col-sm-4 col-lg-1"><label class="form-label small mb-1">pH</label><input type="number" step="0.1" name="ph_value" class="form-control form-control-sm" value="7.0"></div>
            <div class="col-12 d-flex flex-wrap align-items-center gap-3 mt-2">
                <div class="form-check mb-0"><input type="checkbox" name="phys_color_ok" value="1" checked class="form-check-input" id="c1"><label class="form-check-label small" for="c1">Tidak Berwarna</label></div>
                <div class="form-check mb-0"><input type="checkbox" name="phys_odor_ok" value="1" checked class="form-check-input" id="c2"><label class="form-check-label small" for="c2">Tidak Berbau</label></div>
                <div class="form-check mb-0"><input type="checkbox" name="phys_taste_ok" value="1" checked class="form-check-input" id="c3"><label class="form-check-label small" for="c3">Tidak Berasa</label></div>
                <button type="submit" class="btn btn-primary btn-sm ms-sm-auto">+ Simpan Pencatatan</button>
            </div>
        </form>
    </div>
</div>
@endcan

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr><th>Tanggal</th><th>Asrama</th><th>Sumber</th><th class="text-end">Suplai (L)</th><th class="text-end">pH</th><th>Kualitas Fisik</th><th>Petugas</th></tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ $log->recorded_date->format('d M Y') }}</td>
                    <td class="fw-semibold text-nowrap">{{ $log->building->name }}</td>
                    <td>{{ $log->water_source->label() }}</td>
                    <td class="text-end text-nowrap">{{ number_format($log->daily_supply_l, 0, ',', '.') }}</td>
                    <td class="text-end">{{ $log->ph_value ?? '-' }}</td>
                    <td><span class="badge rounded-pill {{ $log->isPhysicallyCompliant() ? 'bg-success' : 'bg-danger' }}">{{ $log->isPhysicallyCompliant() ? 'Layak' : 'Perlu Cek' }}</span></td>
                    <td class="small text-nowrap">{{ $log->recorder->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="card-footer bg-white">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
