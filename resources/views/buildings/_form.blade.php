<div class="col-12 col-md-4">
    <label class="form-label fw-semibold small">Kode Gedung</label>
    <input type="text" name="code" class="form-control" value="{{ old('code', $building->code ?? '') }}" placeholder="ASR-XXX" required>
</div>
<div class="col-12 col-md-8">
    <label class="form-label fw-semibold small">Nama Gedung / Asrama</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $building->name ?? '') }}" required>
</div>
<div class="col-12 col-sm-6 col-md-4">
    <label class="form-label fw-semibold small">Tipologi</label>
    <select name="typology" class="form-select" required>
        @foreach(\App\Enums\BuildingTypology::cases() as $t)
            <option value="{{ $t->value }}" @selected(old('typology', $building->typology->value ?? '') === $t->value)>{{ $t->label() }}</option>
        @endforeach
    </select>
</div>
<div class="col-12 col-sm-6 col-md-4">
    <label class="form-label fw-semibold small">Zona Gender</label>
    <select name="gender_zone" class="form-select" required>
        @foreach(\App\Enums\GenderZone::cases() as $g)
            <option value="{{ $g->value }}" @selected(old('gender_zone', $building->gender_zone->value ?? '') === $g->value)>{{ $g->label() }}</option>
        @endforeach
    </select>
</div>
<div class="col-6 col-md-2">
    <label class="form-label fw-semibold small">Jumlah Lantai</label>
    <input type="number" name="floors_count" class="form-control" min="1" value="{{ old('floors_count', $building->floors_count ?? 2) }}" required>
</div>
<div class="col-6 col-md-2">
    <label class="form-label fw-semibold small">Tahun Bangun</label>
    <input type="number" name="year_built" class="form-control" min="1950" max="2035" value="{{ old('year_built', $building->year_built ?? 2020) }}" required>
</div>
<div class="col-12 col-md-6">
    <label class="form-label fw-semibold small">CRV Konstruksi Murni (Rp, tanpa harga tanah)</label>
    <input type="number" name="crv_amount_rp" class="form-control" min="1000000" value="{{ old('crv_amount_rp', $building->crv_amount_rp ?? 1000000000) }}" required>
</div>
<div class="col-12 col-sm-6 col-md-4">
    <label class="form-label fw-semibold small">Total Santri Penghuni</label>
    <input type="number" name="total_santri" class="form-control" min="0" value="{{ old('total_santri', $building->total_santri ?? 0) }}" required>
</div>
<div class="col-12 col-sm-6 col-md-2 d-flex align-items-end">
    <div class="form-check mb-2">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $building->is_active ?? true))>
        <label class="form-check-label small" for="is_active">Gedung Aktif</label>
    </div>
</div>
