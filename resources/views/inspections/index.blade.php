@extends('layouts.app')

@section('title', 'Inspeksi Berkala PP 16/2021')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1">Inspeksi Berkala Bangunan (M3)</h4>
        <p class="text-muted small mb-0">Penilaian 4 dimensi keandalan bangunan PP No. 16 Tahun 2021.</p>
    </div>
    @can('create', \App\Models\Inspection::class)
    <a href="{{ route('inspections.create') }}" class="btn btn-primary align-self-start align-self-sm-auto"><i class="bi bi-plus-lg me-1"></i> Buat Inspeksi</a>
    @endcan
</div>

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Asrama</th>
                    <th>Siklus</th>
                    <th class="text-end">Keselamatan</th>
                    <th class="text-end">Kesehatan</th>
                    <th class="text-end">Kenyamanan</th>
                    <th class="text-end">Kemudahan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inspections as $insp)
                <tr>
                    <td class="small">{{ $insp->inspection_date->format('d M Y') }}</td>
                    <td class="fw-semibold">{{ $insp->building->name }}</td>
                    <td>{{ $insp->cycle_type->label() }}</td>
                    <td class="text-end">{{ number_format($insp->safety_score, 1) }}</td>
                    <td class="text-end">{{ number_format($insp->health_score, 1) }}</td>
                    <td class="text-end">{{ number_format($insp->comfort_score, 1) }}</td>
                    <td class="text-end">{{ number_format($insp->accessibility_score, 1) }}</td>
                    <td><span class="badge rounded-pill {{ $insp->status->badgeClass() }}">{{ $insp->status->label() }}</span></td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('inspections.pdf', $insp) }}" class="btn btn-outline-danger btn-sm" title="Berita Acara PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                            <a href="{{ route('inspections.show', $insp) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data inspeksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inspections->hasPages())
    <div class="card-footer bg-white">{{ $inspections->links() }}</div>
    @endif
</div>
@endsection
