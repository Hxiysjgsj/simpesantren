@extends('layouts.app')

@section('title', 'Catat Temuan')

@section('content')
<div class="mb-3"><a href="{{ route('findings.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>

<div class="card card-kpi">
    <div class="card-header bg-white fw-bold pt-3">Catat Temuan Kerusakan / Risiko Baru</div>
    <div class="card-body">
        <form action="{{ route('findings.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf
            <input type="hidden" name="inspection_id" value="{{ $selectedInspectionId }}">
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold">Gedung Asrama</label>
                <select name="building_id" class="form-select" required>
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}" @selected($selectedBuildingId == $b->id)>{{ $b->code }} — {{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold">Dimensi PP 16/2021</label>
                <select name="dimension" class="form-select" required>
                    @foreach(\App\Enums\BuildingDimension::cases() as $d)
                        <option value="{{ $d->value }}">{{ $d->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Judul Temuan</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold">Likelihood (1-5)</label>
                <input type="number" name="likelihood" min="1" max="5" class="form-control" value="3" required>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold">Impact (1-5)</label>
                <input type="number" name="impact" min="1" max="5" class="form-control" value="3" required>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label class="form-label small fw-semibold">Estimasi Biaya Perbaikan (Rp)</label>
                <input type="number" name="estimated_cost_rp" min="0" class="form-control" value="5000000" required>
            </div>
            <div class="col-12 col-sm-6 col-md-2 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input type="checkbox" name="is_life_safety_p1" value="1" class="form-check-input" id="p1Check">
                    <label class="form-check-label small text-danger fw-bold" for="p1Check">Life-Safety P1</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi Teknis</label>
                <textarea name="description" rows="3" class="form-control"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Foto Bukti (Disk Privat, tanpa wajah santri)</label>
                <input type="file" name="evidence_photo" accept="image/*" class="form-control">
            </div>
            <div class="col-12"><button type="submit" class="btn btn-primary">Simpan Temuan</button></div>
        </form>
    </div>
</div>
@endsection
