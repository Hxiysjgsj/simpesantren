@extends('layouts.app')

@section('title', 'Buat Inspeksi Baru')

@section('content')
<div class="mb-3"><a href="{{ route('inspections.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>

<div class="card card-kpi">
    <div class="card-header bg-white fw-bold pt-3">Form Inspeksi Keandalan Bangunan (PP 16/2021)</div>
    <div class="card-body">
        <form action="{{ route('inspections.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-12 col-md-5">
                <label class="form-label small fw-semibold">Asrama</label>
                <select name="building_id" class="form-select" required>
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-4 col-md-3">
                <label class="form-label small fw-semibold">Tanggal Inspeksi</label>
                <input type="date" name="inspection_date" class="form-control" value="{{ now()->toDateString() }}" required>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <label class="form-label small fw-semibold">Siklus</label>
                <select name="cycle_type" class="form-select" required>
                    @foreach(\App\Enums\InspectionCycleType::cases() as $c)
                        <option value="{{ $c->value }}">{{ $c->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select" required>
                    @foreach(\App\Enums\InspectionStatus::cases() as $s)
                        <option value="{{ $s->value }}">{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Skor Keselamatan (0-100)</label><input type="number" step="0.1" min="0" max="100" name="safety_score" class="form-control" value="80" required></div>
            <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Skor Kesehatan (0-100)</label><input type="number" step="0.1" min="0" max="100" name="health_score" class="form-control" value="80" required></div>
            <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Skor Kenyamanan (0-100)</label><input type="number" step="0.1" min="0" max="100" name="comfort_score" class="form-control" value="80" required></div>
            <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Skor Kemudahan (0-100)</label><input type="number" step="0.1" min="0" max="100" name="accessibility_score" class="form-control" value="80" required></div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Catatan Inspektur</label>
                <textarea name="notes" rows="3" class="form-control"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Foto Bukti Lapangan (Disimpan di Disk Privat — Dilarang memuat wajah santri)</label>
                <input type="file" name="evidence_photos[]" multiple accept="image/*" class="form-control">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Simpan Inspeksi</button>
            </div>
        </form>
    </div>
</div>
@endsection
