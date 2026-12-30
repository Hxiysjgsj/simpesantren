@extends('layouts.app')

@section('title', 'Stiker QR — '.$building->name)

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3 no-print">
    <div>
        <a href="{{ route('buildings.show', $building) }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <h4 class="fw-bold mb-0 mt-1">Stiker Label QR Pelaporan &amp; Aset &mdash; {{ $building->name }}</h4>
    </div>
    <button onclick="window.print()" class="btn btn-primary align-self-start align-self-sm-auto"><i class="bi bi-printer me-1"></i> Cetak Label</button>
</div>

<div class="row g-3">
    @foreach($labels as $lbl)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card card-kpi h-100 text-center p-3">
                <div class="small text-uppercase fw-bold text-primary">{{ $lbl['type'] }}</div>
                <div class="my-2">
                    <img src="{{ $lbl['qr'] }}" alt="QR" style="width: 130px; height: 130px;">
                </div>
                <div class="fw-bold small">{{ $lbl['code'] }}</div>
                <div class="text-muted small">{{ $lbl['name'] }}</div>
                <div class="mt-2 pt-2 border-top text-muted" style="font-size: 0.72rem;">
                    Pindai untuk Lapor Kerusakan Anonim (SafeIndeks)
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
