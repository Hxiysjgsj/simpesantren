@extends('layouts.app')

@section('title', $workOrder->wo_number)

@section('content')
<div class="mb-3"><a href="{{ route('work-orders.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Daftar Work Order</a></div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-kpi mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">{{ $workOrder->wo_number }}</h4>
                        <div class="text-muted small">{{ $workOrder->building->name }} &middot; Tenggat: {{ $workOrder->due_date->format('d M Y') }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge {{ $workOrder->priority->badgeClass() }}">{{ $workOrder->priority->label() }}</span>
                        <span class="badge {{ $workOrder->status->badgeClass() }}">{{ $workOrder->status->label() }}</span>
                    </div>
                </div>

                <div class="row g-2 small mb-3">
                    <div class="col-md-4"><strong>Pemohon:</strong> {{ $workOrder->requester->name }}</div>
                    <div class="col-md-4"><strong>Penyetuju:</strong> {{ $workOrder->approver?->name ?? '-' }}</div>
                    <div class="col-md-4"><strong>Teknisi:</strong> {{ $workOrder->assignee?->name ?? '-' }}</div>
                    <div class="col-md-4"><strong>Est. Biaya:</strong> Rp {{ number_format($workOrder->estimated_cost_rp, 0, ',', '.') }}</div>
                    <div class="col-md-4"><strong>Biaya Aktual:</strong> {{ $workOrder->actual_cost_rp !== null ? 'Rp '.number_format($workOrder->actual_cost_rp, 0, ',', '.') : '-' }}</div>
                    <div class="col-md-4"><strong>Selesai:</strong> {{ $workOrder->completed_at?->format('d M Y H:i') ?? '-' }}</div>
                </div>

                @if(!empty($allowedNext))
                    <hr>
                    <h6 class="fw-bold">Transisi Status Work Order</h6>
                    @foreach($allowedNext as $nextStatus)
                        <form action="{{ route('work-orders.transition', $workOrder) }}" method="POST" enctype="multipart/form-data" class="border rounded p-3 mb-2 bg-light">
                            @csrf
                            <input type="hidden" name="to_status" value="{{ $nextStatus->value }}">
                            <div class="fw-semibold small mb-2">Ubah ke: <span class="badge {{ $nextStatus->badgeClass() }}">{{ $nextStatus->label() }}</span></div>

                            @if($nextStatus === \App\Enums\WorkOrderStatus::ASSIGNED)
                                <div class="mb-2">
                                    <label class="form-label small mb-0">Pilih Teknisi</label>
                                    <select name="assigned_to" class="form-select form-select-sm" required>
                                        @foreach($technicians as $tech)<option value="{{ $tech->id }}">{{ $tech->name }}</option>@endforeach
                                    </select>
                                </div>
                            @endif

                            @if(in_array($nextStatus, [\App\Enums\WorkOrderStatus::PENDING_VERIFICATION, \App\Enums\WorkOrderStatus::CLOSED], true))
                                <div class="row g-2 mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label small mb-0">Biaya Aktual (Rp)</label>
                                        <input type="number" name="actual_cost_rp" class="form-control form-control-sm" value="{{ $workOrder->actual_cost_rp ?? $workOrder->estimated_cost_rp }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small mb-0">Foto Bukti Perbaikan (Privat)</label>
                                        <input type="file" name="repair_proof" accept="image/*" class="form-control form-control-sm">
                                    </div>
                                </div>
                            @endif

                            <div class="d-flex gap-2">
                                <input type="text" name="note" class="form-control form-control-sm" placeholder="Catatan log pemeliharaan..." required>
                                <button type="submit" class="btn btn-sm btn-primary text-nowrap">Eksekusi</button>
                            </div>
                        </form>
                    @endforeach
                @endif

                @if($workOrder->getMedia('repair_proof')->isNotEmpty())
                    <hr>
                    <div class="small fw-semibold mb-2">Bukti Perbaikan (Disk Privat):</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($workOrder->getMedia('repair_proof') as $media)
                            <a href="{{ route('private-media.show', $media) }}" target="_blank">
                                <img src="{{ route('private-media.show', $media) }}" alt="Bukti" class="rounded border" style="height: 110px;">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-kpi">
            <div class="card-header bg-white fw-bold"><i class="bi bi-clock-history text-primary me-1"></i>Log Pemeliharaan (Append-Only)</div>
            <div class="card-body">
                <div class="sim-timeline">
                    @foreach($workOrder->logs as $log)
                        <div class="sim-timeline-item">
                            <span class="sim-timeline-dot"></span>
                            <div class="d-flex justify-content-between small">
                                <span class="fw-semibold">{{ $log->actor->name }}</span>
                                <span class="text-muted">{{ $log->logged_at->format('d M Y H:i') }}</span>
                            </div>
                            <div class="small my-1">
                                <span class="badge bg-light text-dark border">{{ $log->from_status ?? 'baru' }}</span>
                                &rarr;
                                <span class="badge bg-primary">{{ $log->to_status }}</span>
                            </div>
                            <div class="small text-muted">{{ $log->note }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
