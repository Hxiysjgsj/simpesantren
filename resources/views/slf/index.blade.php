@extends('layouts.app')

@section('title', 'Arsip PBG & SLF')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1">Kepatuhan SLF &amp; Arsip Dokumen Teknis (M7)</h4>
        <p class="text-muted small mb-0">PP 16/2021: Masa berlaku SLF gedung asrama 5 tahun dengan pengingat H-90 dan H-60. Berkas disimpan pada disk privat.</p>
    </div>
    <form action="{{ route('slf.check-expiry') }}" method="POST" class="align-self-start align-self-sm-auto">
        @csrf
        <button type="submit" class="btn btn-outline-primary btn-sm text-nowrap"><i class="bi bi-arrow-repeat me-1"></i> Pindai H-90/H-60</button>
    </form>
</div>

@can('create', \App\Models\SlfDocument::class)
<div class="card card-kpi mb-3">
    <div class="card-header bg-white fw-bold">Unggah Dokumen Legal / Teknis (Private Disk)</div>
    <div class="card-body">
        <form action="{{ route('slf.store') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end">
            @csrf
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label small mb-1">Asrama</label>
                <select name="building_id" class="form-select form-select-sm" required>
                    @foreach($buildings as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label small mb-1">Jenis Dokumen</label>
                <select name="doc_type" class="form-select form-select-sm" required>
                    @foreach(\App\Enums\SlfDocType::cases() as $dt)<option value="{{ $dt->value }}">{{ $dt->label() }}</option>@endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-2"><label class="form-label small mb-1">Nomor</label><input type="text" name="doc_number" class="form-control form-control-sm" required></div>
            <div class="col-6 col-sm-3 col-lg-2"><label class="form-label small mb-1">Tgl Terbit</label><input type="date" name="issued_date" class="form-control form-control-sm" required></div>
            <div class="col-6 col-sm-3 col-lg-2"><label class="form-label small mb-1">Tgl Berakhir</label><input type="date" name="expiry_date" class="form-control form-control-sm"></div>
            <div class="col-12 col-sm-8 col-lg-4 mt-2"><label class="form-label small mb-1">Berkas (PDF/JPG/PNG, Privat)</label><input type="file" name="document_file" class="form-control form-control-sm"></div>
            <div class="col-12 col-sm-4 col-lg-2 mt-2"><button type="submit" class="btn btn-primary btn-sm w-100">Simpan Arsip</button></div>
        </form>
    </div>
</div>
@endcan

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Asrama</th><th>Jenis</th><th>Nomor Dokumen</th><th>Terbit</th><th>Kedaluwarsa</th><th>Status Reminder</th><th class="text-end">Berkas</th></tr>
            </thead>
            <tbody>
                @foreach($documents as $doc)
                <tr>
                    <td class="fw-semibold">{{ $doc->building->name }}</td>
                    <td>{{ $doc->doc_type->label() }}</td>
                    <td>{{ $doc->doc_number }}</td>
                    <td class="small">{{ $doc->issued_date->format('d M Y') }}</td>
                    <td class="small">{{ $doc->expiry_date?->format('d M Y') ?? 'Seumur Hidup' }}</td>
                    <td>
                        <span class="badge rounded-pill {{ $doc->reminder_status === 'ok' ? 'bg-success' : ($doc->reminder_status === 'expired' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ strtoupper($doc->reminder_status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        @if($doc->file_path)
                            <a href="{{ route('slf.download', $doc) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-download"></i> Unduh</a>
                        @else
                            <span class="text-muted small">Metadata</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($documents->hasPages())
    <div class="card-footer bg-white">{{ $documents->links() }}</div>
    @endif
</div>
@endsection
