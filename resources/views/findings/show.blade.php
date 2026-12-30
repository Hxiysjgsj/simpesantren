@extends('layouts.app')

@section('title', $finding->title)

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <a href="{{ route('findings.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Daftar Temuan</a>
    @if(!$finding->workOrder)
        @can('create', \App\Models\WorkOrder::class)
        <form action="{{ route('findings.create-work-order', $finding) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-wrench me-1"></i> Buat Work Order (CMMS)</button>
        </form>
        @endcan
    @else
        <a href="{{ route('work-orders.show', $finding->workOrder) }}" class="btn btn-outline-primary btn-sm">Lihat WO: {{ $finding->workOrder->wo_number }}</a>
    @endif
</div>

<div class="card card-kpi">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <h4 class="fw-bold mb-1">{{ $finding->title }}</h4>
                <div class="text-muted small">{{ $finding->building->name }} &middot; Dimensi {{ $finding->dimension->label() }}</div>
            </div>
            <div class="d-flex flex-wrap gap-1">
                <span class="badge rounded-pill {{ $finding->status->badgeClass() }} fs-6">{{ $finding->status->label() }}</span>
                @if($finding->is_life_safety_p1)
                    <span class="badge rounded-pill bg-danger fs-6">P1 DARURAT</span>
                @endif
            </div>
        </div>

        <p>{{ $finding->description ?: 'Tidak ada deskripsi tambahan.' }}</p>

        <div class="row g-3 mt-2">
            <div class="col-12 col-md-4"><div class="p-3 border rounded-3 bg-light h-100"><div class="small text-muted">Skor Risiko 5&times;5</div><div class="fw-bold">{{ $finding->risk_score }} ({{ $finding->likelihood }} &times; {{ $finding->impact }}) &rarr; {{ $finding->suggestedPriority()->label() }}</div></div></div>
            <div class="col-12 col-md-4"><div class="p-3 border rounded-3 bg-light h-100"><div class="small text-muted">Estimasi Biaya (DM)</div><div class="fw-bold">Rp {{ number_format($finding->estimated_cost_rp, 0, ',', '.') }}</div></div></div>
            <div class="col-12 col-md-4">
                @can('update', $finding)
                <form action="{{ route('findings.update-status', $finding) }}" method="POST" class="p-3 border rounded-3 bg-light d-flex gap-2 align-items-center h-100">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select form-select-sm">
                        @foreach(\App\Enums\FindingStatus::cases() as $s)
                            <option value="{{ $s->value }}" @selected($finding->status === $s)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-outline-primary flex-shrink-0">Ubah</button>
                </form>
                @endcan
            </div>
        </div>

        @if($finding->getMedia('finding_evidence')->isNotEmpty())
            <hr>
            <div class="small fw-semibold mb-2">Foto Bukti (Privat):</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($finding->getMedia('finding_evidence') as $media)
                    <a href="{{ route('private-media.show', $media) }}" target="_blank">
                        <img src="{{ route('private-media.show', $media) }}" alt="Bukti" class="rounded border" style="height: 120px;">
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
