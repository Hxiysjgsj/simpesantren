@extends('layouts.app')

@section('title', 'Gedung & Asrama')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1">Master Gedung &amp; Asrama (M1)</h4>
        <p class="text-muted small mb-0">Daftar gedung asrama, kapasitas santri, CRV konstruksi, FCI, dan QR pelaporan.</p>
    </div>
    @can('create', \App\Models\Building::class)
    <a href="{{ route('buildings.create') }}" class="btn btn-primary align-self-start align-self-sm-auto">
        <i class="bi bi-plus-lg me-1"></i> Tambah Asrama
    </a>
    @endcan
</div>

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Asrama</th>
                    <th>Tipologi &amp; Zona</th>
                    <th class="text-end">Santri</th>
                    <th class="text-end">CRV (Rp)</th>
                    <th class="text-end">FCI (%)</th>
                    <th>Risiko</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buildings as $building)
                    @php($r = $riskMap[$building->id])
                    <tr>
                        <td class="fw-semibold">{{ $building->code }}</td>
                        <td>
                            <a href="{{ route('buildings.show', $building) }}" class="fw-semibold text-decoration-none text-dark">{{ $building->name }}</a>
                            <div class="small text-muted">{{ $building->floors_count }} lantai &middot; dibangun {{ $building->year_built }}</div>
                        </td>
                        <td>
                            {{ $building->typology->label() }}
                            <span class="badge bg-light text-dark border">{{ $building->gender_zone->label() }}</span>
                        </td>
                        <td class="text-end">{{ number_format($building->total_santri) }}</td>
                        <td class="text-end">Rp {{ number_format($building->crv_amount_rp, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold">{{ number_format($r['fci']['fci_pct'], 2) }}%</td>
                        <td>
                            <span class="badge rounded-pill {{ $r['effective_risk_level']->badgeClass() }}">{{ $r['effective_risk_level']->label() }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                <a href="{{ route('buildings.qr-labels', $building) }}" class="btn btn-outline-dark btn-sm" title="Cetak Stiker QR">
                                    <i class="bi bi-qr-code"></i>
                                </a>
                                <a href="{{ route('buildings.show', $building) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                                @can('update', $building)
                                <a href="{{ route('buildings.edit', $building) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data gedung.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
