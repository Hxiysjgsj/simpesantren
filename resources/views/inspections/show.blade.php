@extends('layouts.app')

@section('title', 'Detail Inspeksi')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <a href="{{ route('inspections.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Daftar Inspeksi</a>
    <div class="d-flex flex-wrap gap-2">
        @can('create', \App\Models\Finding::class)
        <a href="{{ route('findings.create', ['inspection_id' => $inspection->id, 'building_id' => $inspection->building_id]) }}" class="btn btn-warning btn-sm">
            + Catat Temuan dari Inspeksi Ini
        </a>
        @endcan
        <a href="{{ route('inspections.pdf', $inspection) }}" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i> Unduh Berita Acara PDF
        </a>
    </div>
</div>

<div class="card card-kpi mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <h4 class="fw-bold mb-1">{{ $inspection->building->name }} &mdash; {{ $inspection->cycle_type->label() }}</h4>
                <div class="text-muted small">Tanggal: {{ $inspection->inspection_date->format('d M Y') }} &middot; Inspektur: {{ $inspection->inspector->name }}</div>
            </div>
            <span class="badge rounded-pill {{ $inspection->status->badgeClass() }} fs-6">{{ $inspection->status->label() }}</span>
        </div>

        <div class="row g-3 mb-3 text-center">
            <div class="col-6 col-md-3"><div class="p-3 border rounded-3 bg-light"><div class="small text-muted">Keselamatan</div><div class="fs-4 fw-bold">{{ $inspection->safety_score }}</div></div></div>
            <div class="col-6 col-md-3"><div class="p-3 border rounded-3 bg-light"><div class="small text-muted">Kesehatan</div><div class="fs-4 fw-bold">{{ $inspection->health_score }}</div></div></div>
            <div class="col-6 col-md-3"><div class="p-3 border rounded-3 bg-light"><div class="small text-muted">Kenyamanan</div><div class="fs-4 fw-bold">{{ $inspection->comfort_score }}</div></div></div>
            <div class="col-6 col-md-3"><div class="p-3 border rounded-3 bg-light"><div class="small text-muted">Kemudahan</div><div class="fs-4 fw-bold">{{ $inspection->accessibility_score }}</div></div></div>
        </div>

        <p class="mb-0"><strong>Catatan:</strong> {{ $inspection->notes ?: '-' }}</p>

        @if($inspection->getMedia('inspection_evidence')->isNotEmpty())
            <hr>
            <div class="small fw-semibold mb-2">Foto Bukti (Penyimpanan Privat):</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($inspection->getMedia('inspection_evidence') as $media)
                    <a href="{{ route('private-media.show', $media) }}" target="_blank">
                        <img src="{{ route('private-media.show', $media) }}" alt="Bukti" class="rounded border" style="height: 110px; object-fit: cover;">
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="card card-kpi overflow-hidden">
    <div class="card-header bg-white fw-bold">Daftar Temuan Terkait ({{ $inspection->findings->count() }})</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr><th>Judul Temuan</th><th>Dimensi</th><th>Skor</th><th class="text-end">Estimasi DM</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($inspection->findings as $f)
                    <tr>
                        <td>{{ $f->title }} @if($f->is_life_safety_p1)<span class="badge bg-danger">P1</span>@endif</td>
                        <td>{{ $f->dimension->label() }}</td>
                        <td>{{ $f->risk_score }}</td>
                        <td class="text-end text-nowrap">Rp {{ number_format($f->estimated_cost_rp, 0, ',', '.') }}</td>
                        <td><span class="badge rounded-pill {{ $f->status->badgeClass() }}">{{ $f->status->label() }}</span></td>
                        <td class="text-end"><a href="{{ route('findings.show', $f) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">Belum ada temuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
