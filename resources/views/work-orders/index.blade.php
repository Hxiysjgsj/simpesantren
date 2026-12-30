@extends('layouts.app')

@section('title', 'Work Order (CMMS)')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold mb-1">Work Order &amp; Pemeliharaan CMMS (M5)</h4>
    <p class="text-muted small mb-0">Alur tervalidasi state-machine: Open &rarr; Approved &rarr; Assigned &rarr; In Progress &rarr; Pending Verification &rarr; Closed.</p>
</div>

@can('create', \App\Models\WorkOrder::class)
<div class="card card-kpi mb-3">
    <div class="card-body">
        <form action="{{ route('work-orders.store') }}" method="POST" class="row g-2 align-items-end">
            @csrf
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label small fw-semibold mb-1">Asrama</label>
                <select name="building_id" class="form-select form-select-sm" required>
                    @foreach($buildings as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-6 col-sm-6 col-lg-2">
                <label class="form-label small fw-semibold mb-1">Prioritas</label>
                <select name="priority" class="form-select form-select-sm" required>
                    @foreach(\App\Enums\WorkOrderPriority::cases() as $p)<option value="{{ $p->value }}">{{ $p->label() }}</option>@endforeach
                </select>
            </div>
            <div class="col-6 col-sm-6 col-lg-2">
                <label class="form-label small fw-semibold mb-1">Est. Biaya (Rp)</label>
                <input type="number" name="estimated_cost_rp" class="form-control form-control-sm" value="2500000" required>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label small fw-semibold mb-1">Uraian Pekerjaan</label>
                <input type="text" name="note" class="form-control form-control-sm" placeholder="Contoh: Perbaikan pompa air" required>
            </div>
            <div class="col-12 col-lg-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">+ Buat WO</button>
            </div>
        </form>
    </div>
</div>
@endcan

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No. WO</th>
                    <th>Asrama</th>
                    <th>Prioritas</th>
                    <th>Teknisi</th>
                    <th class="text-end">Est. Biaya</th>
                    <th>Tenggat</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($workOrders as $wo)
                <tr>
                    <td class="fw-semibold">{{ $wo->wo_number }}</td>
                    <td>{{ $wo->building->name }}</td>
                    <td><span class="badge rounded-pill {{ $wo->priority->badgeClass() }}">{{ $wo->priority->label() }}</span></td>
                    <td>{{ $wo->assignee?->name ?? '-' }}</td>
                    <td class="text-end">Rp {{ number_format($wo->estimated_cost_rp, 0, ',', '.') }}</td>
                    <td class="small">{{ $wo->due_date->format('d M Y') }}</td>
                    <td><span class="badge rounded-pill {{ $wo->status->badgeClass() }}">{{ $wo->status->label() }}</span></td>
                    <td class="text-end"><a href="{{ route('work-orders.show', $wo) }}" class="btn btn-sm btn-outline-primary">Kelola</a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada Work Order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($workOrders->hasPages())
    <div class="card-footer bg-white">{{ $workOrders->links() }}</div>
    @endif
</div>
@endsection
