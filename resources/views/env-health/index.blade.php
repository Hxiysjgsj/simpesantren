@extends('layouts.app')

@section('title', 'Kesling & Skabies (UU PDP)')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold mb-1">Kesehatan Lingkungan &amp; Agregat Skabies (M6)</h4>
    <div class="alert alert-info border-0 bg-info-subtle text-info-emphasis py-2 px-3 small mb-0 rounded-3">
        <i class="bi bi-shield-lock-fill me-1"></i>
        <strong>Kepatuhan UU PDP No. 27/2022:</strong> Modul ini hanya menyimpan angka agregat anonim 30 hari per gedung/kamar tanpa nama, NIK, NIS, atau identitas santri individu.
        Standar Permenkes 2/2023: Suhu {{ $config->temp_min_c }}&ndash;{{ $config->temp_max_c }}&deg;C, Kelembaban {{ $config->rh_min_pct }}&ndash;{{ $config->rh_max_pct }}% RH.
    </div>
</div>

@can('create', \App\Models\EnvHealthAggregate::class)
<div class="card card-kpi mb-3">
    <div class="card-header bg-white fw-bold">Input Agregat Kesling &amp; Skabies 30 Hari (Anonim)</div>
    <div class="card-body">
        <form action="{{ route('env-health.store') }}" method="POST" class="row g-2 align-items-end">
            @csrf
            <div class="col-12 col-md-6 col-lg-3">
                <label class="form-label small mb-1">Asrama</label>
                <select name="building_id" class="form-select form-select-sm" required>
                    @foreach($buildings as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2"><label class="form-label small mb-1">Periode Mulai</label><input type="date" name="period_start" class="form-control form-control-sm" value="{{ now()->subDays(30)->toDateString() }}" required></div>
            <div class="col-6 col-md-3 col-lg-2"><label class="form-label small mb-1">Periode Akhir</label><input type="date" name="period_end" class="form-control form-control-sm" value="{{ now()->toDateString() }}" required></div>
            <div class="col-6 col-sm-3 col-lg-1"><label class="form-label small mb-1">Suhu</label><input type="number" step="0.1" name="avg_temp_c" class="form-control form-control-sm" value="27.0" required></div>
            <div class="col-6 col-sm-3 col-lg-1"><label class="form-label small mb-1">RH %</label><input type="number" step="0.1" name="avg_rh_pct" class="form-control form-control-sm" value="56.0" required></div>
            <div class="col-6 col-sm-3 col-lg-1"><label class="form-label small mb-1">Skabies</label><input type="number" name="scabies_case_count_30d" class="form-control form-control-sm" value="0" required></div>
            <div class="col-6 col-sm-3 col-lg-1"><label class="form-label small mb-1">Kulit</label><input type="number" name="skin_complaint_count_30d" class="form-control form-control-sm" value="0" required></div>
            <div class="col-12 col-lg-1"><button type="submit" class="btn btn-primary btn-sm w-100">Simpan</button></div>
        </form>
    </div>
</div>
@endcan

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Periode</th><th>Asrama</th><th class="text-end">Suhu Rata-rata</th><th class="text-end">RH (%)</th><th class="text-end">Kasus Skabies (30h)</th><th class="text-end">Keluhan Kulit (30h)</th><th>Pelapor</th></tr>
            </thead>
            <tbody>
                @foreach($aggregates as $agg)
                <tr>
                    <td class="small text-nowrap">{{ $agg->period_start->format('d/m/y') }} - {{ $agg->period_end->format('d/m/y') }}</td>
                    <td class="fw-semibold text-nowrap">{{ $agg->building->name }}</td>
                    <td class="text-end text-nowrap {{ ($agg->avg_temp_c < $config->temp_min_c || $agg->avg_temp_c > $config->temp_max_c) ? 'text-danger fw-bold' : '' }}">{{ $agg->avg_temp_c }} &deg;C</td>
                    <td class="text-end {{ ($agg->avg_rh_pct < $config->rh_min_pct || $agg->avg_rh_pct > $config->rh_max_pct) ? 'text-danger fw-bold' : '' }}">{{ $agg->avg_rh_pct }}%</td>
                    <td class="text-end fw-bold">{{ $agg->scabies_case_count_30d }}</td>
                    <td class="text-end">{{ $agg->skin_complaint_count_30d }}</td>
                    <td class="small text-nowrap">{{ $agg->submitter->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($aggregates->hasPages())
    <div class="card-footer bg-white">{{ $aggregates->links() }}</div>
    @endif
</div>
@endsection
