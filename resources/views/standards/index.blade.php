@extends('layouts.app')

@section('title', 'Konfigurasi Standar')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold mb-1">Konfigurasi Standar &amp; Ambang Batas (M2)</h4>
    <p class="text-muted small mb-0">Profil Nasional (Permendikbudristek 22/2023) vs WHO Global WASH, SNI 8153:2025, SNI 9294:2024, Permenkes 2/2023.</p>
</div>

<div class="row g-3">
    @foreach($configs as $cfg)
        <div class="col-12 col-xl-6">
            <div class="card card-kpi h-100 {{ $cfg->is_active ? 'border-2 border-primary' : '' }}">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="badge {{ $cfg->is_active ? 'bg-primary' : 'bg-secondary' }}">{{ $cfg->code }}</span>
                        <span class="fw-bold ms-1">{{ $cfg->is_active ? 'PROFIL AKTIF' : 'Non-Aktif' }}</span>
                    </div>
                    @if(!$cfg->is_active)
                        @can('switchProfile', \App\Models\StandardsConfig::class)
                        <form action="{{ route('standards.switch') }}" method="POST">
                            @csrf
                            <input type="hidden" name="profile_id" value="{{ $cfg->id }}">
                            <button type="submit" class="btn btn-sm btn-outline-primary">Aktifkan Profil Ini</button>
                        </form>
                        @endcan
                    @endif
                </div>
                <div class="card-body">
                    <form action="{{ route('standards.update', $cfg) }}" method="POST" class="row g-2">
                        @csrf
                        @method('PUT')
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Profil</label>
                            <input type="text" name="name" class="form-control form-control-sm" value="{{ $cfg->name }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small">Rasio Toilet Putra (1:N)</label>
                            <input type="number" name="toilet_ratio_male" class="form-control form-control-sm" value="{{ $cfg->toilet_ratio_male }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small">Rasio Toilet Putri (1:N)</label>
                            <input type="number" name="toilet_ratio_female" class="form-control form-control-sm" value="{{ $cfg->toilet_ratio_female }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">Air Min (L)</label>
                            <input type="number" name="water_min_lpd" class="form-control form-control-sm" value="{{ $cfg->water_min_lpd }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">Air Ideal (L)</label>
                            <input type="number" name="water_ideal_lpd" class="form-control form-control-sm" value="{{ $cfg->water_ideal_lpd }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">Air Max (L)</label>
                            <input type="number" name="water_max_lpd" class="form-control form-control-sm" value="{{ $cfg->water_max_lpd }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Limbah Min (L/org)</label>
                            <input type="number" name="waste_min_lpd" class="form-control form-control-sm" value="{{ $cfg->waste_min_lpd }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Limbah Max (L/org)</label>
                            <input type="number" name="waste_max_lpd" class="form-control form-control-sm" value="{{ $cfg->waste_max_lpd }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-12 col-sm-4">
                            <label class="form-label small">Ventilasi Min (%)</label>
                            <input type="number" step="0.01" name="min_ventilation_pct" class="form-control form-control-sm" value="{{ $cfg->min_ventilation_pct }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small">T Min</label>
                            <input type="number" step="0.1" name="temp_min_c" class="form-control form-control-sm" value="{{ $cfg->temp_min_c }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small">T Max</label>
                            <input type="number" step="0.1" name="temp_max_c" class="form-control form-control-sm" value="{{ $cfg->temp_max_c }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small">RH Min</label>
                            <input type="number" step="0.1" name="rh_min_pct" class="form-control form-control-sm" value="{{ $cfg->rh_min_pct }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small">RH Max</label>
                            <input type="number" step="0.1" name="rh_max_pct" class="form-control form-control-sm" value="{{ $cfg->rh_max_pct }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">FCI Good &le;%</label>
                            <input type="number" step="0.01" name="fci_good_max" class="form-control form-control-sm" value="{{ $cfg->fci_good_max }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">FCI Fair &le;%</label>
                            <input type="number" step="0.01" name="fci_fair_max" class="form-control form-control-sm" value="{{ $cfg->fci_fair_max }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">FCI Poor &le;%</label>
                            <input type="number" step="0.01" name="fci_poor_max" class="form-control form-control-sm" value="{{ $cfg->fci_poor_max }}" @disabled(!auth()->user()->hasRole('super_admin'))>
                        </div>
                        @php($w = $cfg->risk_weights_json ?? [])
                        <div class="col-12 mt-2"><div class="small fw-semibold">Bobot Indeks Risiko Komposit</div></div>
                        <div class="col-4 col-sm"><label class="form-label small">FCI</label><input type="number" step="0.05" name="weight_fci" class="form-control form-control-sm" value="{{ $w['fci'] ?? 0.30 }}" @disabled(!auth()->user()->hasRole('super_admin'))></div>
                        <div class="col-4 col-sm"><label class="form-label small">Toilet</label><input type="number" step="0.05" name="weight_toilet" class="form-control form-control-sm" value="{{ $w['toilet'] ?? 0.25 }}" @disabled(!auth()->user()->hasRole('super_admin'))></div>
                        <div class="col-4 col-sm"><label class="form-label small">Air</label><input type="number" step="0.05" name="weight_water" class="form-control form-control-sm" value="{{ $w['water'] ?? 0.20 }}" @disabled(!auth()->user()->hasRole('super_admin'))></div>
                        <div class="col-6 col-sm"><label class="form-label small">Hunian</label><input type="number" step="0.05" name="weight_occupancy" class="form-control form-control-sm" value="{{ $w['occupancy'] ?? 0.15 }}" @disabled(!auth()->user()->hasRole('super_admin'))></div>
                        <div class="col-6 col-sm"><label class="form-label small">Skabies</label><input type="number" step="0.05" name="weight_scabies" class="form-control form-control-sm" value="{{ $w['scabies'] ?? 0.10 }}" @disabled(!auth()->user()->hasRole('super_admin'))></div>

                        @can('update', $cfg)
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan {{ $cfg->code }}</button>
                        </div>
                        @endcan
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
