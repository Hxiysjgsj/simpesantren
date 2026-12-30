@extends('layouts.app')

@section('title', 'Temuan & Risiko')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1">Temuan Kerusakan &amp; Matriks Risiko (M3)</h4>
        <p class="text-muted small mb-0">Temuan berstatus Open, In Progress, dan Deferred dihitung sebagai Deferred Maintenance (DM).</p>
    </div>
    @can('create', \App\Models\Finding::class)
    <a href="{{ route('findings.create') }}" class="btn btn-primary align-self-start align-self-sm-auto"><i class="bi bi-plus-lg me-1"></i> Tambah Temuan</a>
    @endcan
</div>

<div class="card card-kpi mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-sm-6 col-md-4">
                <select name="building_id" class="form-select form-select-sm">
                    <option value="">-- Semua Asrama --</option>
                    @foreach($buildings as $b)<option value="{{ $b->id }}" @selected(request('building_id') == $b->id)>{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    @foreach(\App\Enums\FindingStatus::cases() as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <div class="form-check mb-0">
                    <input type="checkbox" name="p1_only" value="1" class="form-check-input" id="p1_only" @checked(request()->boolean('p1_only'))>
                    <label class="form-check-label small" for="p1_only">Hanya Life-Safety P1</label>
                </div>
            </div>
            <div class="col-6 col-md-2"><button type="submit" class="btn btn-sm btn-outline-primary w-100">Filter</button></div>
        </form>
    </div>
</div>

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Temuan</th>
                    <th>Asrama</th>
                    <th>Dimensi</th>
                    <th>Skor 5&times;5</th>
                    <th class="text-end">Estimasi Biaya</th>
                    <th>Status</th>
                    <th>WO</th>
                </tr>
            </thead>
            <tbody>
                @forelse($findings as $f)
                <tr>
                    <td>
                        <a href="{{ route('findings.show', $f) }}" class="fw-semibold text-decoration-none text-dark">{{ $f->title }}</a>
                        @if($f->is_life_safety_p1)<span class="badge bg-danger ms-1">LIFE SAFETY P1</span>@endif
                    </td>
                    <td>{{ $f->building->name }}</td>
                    <td>{{ $f->dimension->label() }}</td>
                    <td><span class="badge {{ $f->risk_score >= 16 ? 'bg-danger' : ($f->risk_score >= 10 ? 'bg-warning text-dark' : 'bg-secondary') }}">{{ $f->risk_score }} ({{ $f->likelihood }}&times;{{ $f->impact }})</span></td>
                    <td class="text-end">Rp {{ number_format($f->estimated_cost_rp, 0, ',', '.') }}</td>
                    <td><span class="badge rounded-pill {{ $f->status->badgeClass() }}">{{ $f->status->label() }}</span></td>
                    <td>
                        @if($f->workOrder)
                            <a href="{{ route('work-orders.show', $f->workOrder) }}" class="small fw-semibold">{{ $f->workOrder->wo_number }}</a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada temuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($findings->hasPages())
    <div class="card-footer bg-white">{{ $findings->links() }}</div>
    @endif
</div>
@endsection
