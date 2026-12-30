@extends('layouts.app')

@section('title', 'Laporan QR Publik')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold mb-1">Triase Laporan QR Publik (M8)</h4>
    <p class="text-muted small mb-0">Laporan masuk anonim tanpa identitas pelapor (Kepdirjen 13/2026). Sarpras dapat mengonversi laporan valid menjadi Temuan &amp; Work Order.</p>
</div>

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Kode Lacak</th><th>Lokasi</th><th>Kategori</th><th>Deskripsi</th><th>Status</th><th class="text-end">Triase</th></tr>
            </thead>
            <tbody>
                @forelse($reports as $rep)
                <tr>
                    <td class="fw-bold">{{ $rep->tracking_code }}</td>
                    <td>
                        {{ $rep->building->name }}
                        @if($rep->room)<div class="small text-muted">{{ $rep->room->name }}</div>@endif
                        @if($rep->sanitationUnit)<div class="small text-muted">{{ $rep->sanitationUnit->code }}</div>@endif
                    </td>
                    <td>{{ $rep->category->label() }}</td>
                    <td class="small">{{ $rep->description }}</td>
                    <td><span class="badge rounded-pill {{ $rep->status->badgeClass() }}">{{ $rep->status->label() }}</span></td>
                    <td class="text-end">
                        @if($rep->finding)
                            <a href="{{ route('findings.show', $rep->finding) }}" class="btn btn-sm btn-outline-success">Lihat Temuan</a>
                        @elseif($rep->status !== \App\Enums\PublicReportStatus::REJECTED)
                            @can('triage', $rep)
                            <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                <form action="{{ route('public-reports.convert', $rep) }}" method="POST" class="d-inline-flex gap-1 align-items-center">
                                    @csrf
                                    <input type="hidden" name="likelihood" value="3">
                                    <input type="hidden" name="impact" value="3">
                                    <input type="number" name="estimated_cost_rp" class="form-control form-control-sm" style="width: 105px;" value="500000" title="Est. Biaya">
                                    <button type="submit" class="btn btn-sm btn-primary">Jadikan Temuan</button>
                                </form>
                                <form action="{{ route('public-reports.reject', $rep) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Tolak</button>
                                </form>
                            </div>
                            @endcan
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan publik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reports->hasPages())
    <div class="card-footer bg-white">{{ $reports->links() }}</div>
    @endif
</div>
@endsection
