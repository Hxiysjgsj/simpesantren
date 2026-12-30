@extends('layouts.app')

@section('title', $building->name)

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <div>
        <a href="{{ route('buildings.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Daftar Gedung</a>
        <h4 class="fw-bold mt-1 mb-1">
            {{ $building->name }}
            <span class="badge bg-light text-dark border fs-6 align-middle">{{ $building->code }}</span>
        </h4>
        <div class="text-muted small">
            {{ $building->typology->label() }} &middot; Zona {{ $building->gender_zone->label() }} &middot; {{ $building->total_santri }} santri &middot; CRV Rp {{ number_format($building->crv_amount_rp, 0, ',', '.') }}
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('buildings.qr-labels', $building) }}" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-qr-code me-1"></i> Cetak Label QR
        </a>
        <a href="{{ route('public.report.create', $building->qr_token) }}" target="_blank" class="btn btn-outline-info btn-sm">
            <i class="bi bi-box-arrow-up-right me-1"></i> Form Lapor QR
        </a>
        @can('update', $building)
        <a href="{{ route('buildings.edit', $building) }}" class="btn btn-outline-primary btn-sm">Ubah Gedung</a>
        @endcan
    </div>
</div>

{{-- Risk Summary Row --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">FCI Gedung</div>
                <div class="fs-3 fw-bold my-1">{{ number_format($risk['fci']['fci_pct'], 2) }}%</div>
                <span class="badge rounded-pill {{ $risk['effective_risk_level']->badgeClass() }}">{{ $risk['effective_risk_level']->label() }}</span>
                <div class="small text-muted mt-2">DM: Rp {{ number_format($risk['fci']['dm_rp'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Rasio Toilet Aktif</div>
                <div class="fs-3 fw-bold my-1">{{ $risk['sanitation']['active_toilets'] }} / {{ $risk['sanitation']['total_toilets'] }}</div>
                <div class="small text-muted">{{ $risk['sanitation']['ratio_display'] }} (Wajib {{ $risk['sanitation']['required_toilets'] }}, Defisit {{ $risk['sanitation']['deficit'] }})</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Ventilasi &amp; Kepadatan</div>
                <div class="fs-3 fw-bold my-1">{{ $risk['room_health']['ventilation_pct'] }}%</div>
                <div class="small text-muted">{{ $risk['room_health']['area_per_santri_m2'] }} m&sup2;/santri &middot; Skabies 30h: {{ $risk['room_health']['scabies_count_30d'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="text-muted small fw-semibold">Indeks Risiko</div>
                    <div class="fs-3 fw-bold my-1">{{ number_format($risk['composite_risk_index'], 1) }}</div>
                    <div class="small text-muted">Skala 0 &ndash; 100</div>
                </div>
                <img src="{{ $qrSvg }}" alt="QR {{ $building->code }}" class="border rounded p-1 bg-white" style="width: 74px; height: 74px;">
            </div>
        </div>
    </div>
</div>

{{-- Responsive Pill Tabs --}}
<div class="overflow-x-auto pb-1 mb-3">
    <ul class="nav nav-pills-modern flex-nowrap" role="tablist">
        <li class="nav-item"><button class="nav-link active text-nowrap" data-bs-toggle="tab" data-bs-target="#tab-sanitation" type="button">Unit Sanitasi ({{ $building->sanitationUnits->count() }})</button></li>
        <li class="nav-item"><button class="nav-link text-nowrap" data-bs-toggle="tab" data-bs-target="#tab-rooms" type="button">Kamar Santri ({{ $building->rooms->count() }})</button></li>
        <li class="nav-item"><button class="nav-link text-nowrap" data-bs-toggle="tab" data-bs-target="#tab-assets" type="button">Komponen Aset ({{ $building->assetComponents->count() }})</button></li>
    </ul>
</div>

<div class="tab-content">
    {{-- Tab Sanitation --}}
    <div class="tab-pane fade show active" id="tab-sanitation">
        <div class="card card-kpi overflow-hidden">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Jenis</th>
                            <th>Zona</th>
                            <th>Air / Sabun / Difabel</th>
                            <th>Kondisi</th>
                            <th class="text-end">Update Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($building->sanitationUnits as $unit)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $unit->code }}</td>
                            <td class="text-nowrap">{{ $unit->type->label() }}</td>
                            <td>{{ $unit->gender_zone->value }}</td>
                            <td class="small text-nowrap">
                                <span class="badge {{ $unit->has_running_water ? 'bg-success' : 'bg-danger' }}">Air</span>
                                <span class="badge {{ $unit->has_soap ? 'bg-success' : 'bg-secondary' }}">Sabun</span>
                                @if($unit->is_accessible_disability)<span class="badge bg-info text-dark">Difabel</span>@endif
                            </td>
                            <td><span class="badge rounded-pill {{ $unit->condition_status->badgeClass() }}">{{ $unit->condition_status->label() }}</span></td>
                            <td class="text-end text-nowrap">
                                @can('updateCondition', $unit)
                                <form action="{{ route('sanitation-units.update-condition', $unit) }}" method="POST" class="d-inline-flex gap-1 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="condition_status" class="form-select form-select-sm" style="width: auto;">
                                        @foreach(\App\Enums\SanitationCondition::cases() as $c)
                                            <option value="{{ $c->value }}" @selected($unit->condition_status === $c)>{{ $c->label() }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="has_running_water" value="1">
                                    <input type="hidden" name="has_soap" value="1">
                                    <button class="btn btn-sm btn-outline-primary">Simpan</button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @can('create', \App\Models\SanitationUnit::class)
            <div class="card-footer bg-white p-3">
                <form action="{{ route('buildings.sanitation-units.store', $building) }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-6 col-md-2"><label class="form-label small mb-1">Kode</label><input type="text" name="code" class="form-control form-control-sm" placeholder="SAN-11" required></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1">Jenis</label>
                        <select name="type" class="form-select form-select-sm">
                            @foreach(\App\Enums\SanitationType::cases() as $st)<option value="{{ $st->value }}">{{ $st->label() }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1">Zona</label>
                        <select name="gender_zone" class="form-select form-select-sm">
                            @foreach(\App\Enums\GenderZone::cases() as $gz)<option value="{{ $gz->value }}" @selected($building->gender_zone === $gz)>{{ $gz->value }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1">Kondisi</label>
                        <select name="condition_status" class="form-select form-select-sm">
                            @foreach(\App\Enums\SanitationCondition::cases() as $sc)<option value="{{ $sc->value }}">{{ $sc->label() }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <input type="hidden" name="has_running_water" value="1">
                        <input type="hidden" name="has_soap" value="1">
                        <button type="submit" class="btn btn-primary btn-sm w-100">+ Tambah Unit Sanitasi</button>
                    </div>
                </form>
            </div>
            @endcan
        </div>
    </div>

    {{-- Tab Rooms --}}
    <div class="tab-pane fade" id="tab-rooms">
        <div class="card card-kpi overflow-hidden">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kamar</th>
                            <th class="text-end">Luas (m&sup2;)</th>
                            <th class="text-end">Ventilasi (%)</th>
                            <th class="text-end">Penghuni</th>
                            <th class="text-end">m&sup2;/Santri</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($building->rooms as $room)
                        <tr>
                            <td class="fw-semibold">{{ $room->code }}</td>
                            <td>{{ $room->name }}</td>
                            <td class="text-end">{{ number_format($room->floor_area_m2, 1) }}</td>
                            <td class="text-end {{ $room->ventilationPct() < 10 ? 'text-danger fw-bold' : 'text-success' }}">{{ $room->ventilationPct() }}%</td>
                            <td class="text-end">{{ $room->occupants_count }}</td>
                            <td class="text-end">{{ $room->areaPerOccupant() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @can('update', $building)
            <div class="card-footer bg-white p-3">
                <form action="{{ route('buildings.rooms.store', $building) }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-6 col-md-2"><label class="form-label small mb-1">Kode</label><input type="text" name="code" class="form-control form-control-sm" placeholder="KMR-99" required></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1">Nama Kamar</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="col-4 col-md-2"><label class="form-label small mb-1">Luas m&sup2;</label><input type="number" step="0.01" name="floor_area_m2" class="form-control form-control-sm" value="30" required></div>
                    <div class="col-4 col-md-2"><label class="form-label small mb-1">Vent m&sup2;</label><input type="number" step="0.01" name="ventilation_area_m2" class="form-control form-control-sm" value="3.5" required></div>
                    <div class="col-4 col-md-1"><label class="form-label small mb-1">Santri</label><input type="number" name="occupants_count" class="form-control form-control-sm" value="12" required></div>
                    <div class="col-12 col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">+ Kamar</button></div>
                </form>
            </div>
            @endcan
        </div>
    </div>

    {{-- Tab Assets --}}
    <div class="tab-pane fade" id="tab-assets">
        <div class="card card-kpi overflow-hidden">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Komponen</th>
                            <th>Tahun Pasang</th>
                            <th>Umur Rencana</th>
                            <th>Sisa Umur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($building->assetComponents as $asset)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $asset->category->label() }}</span></td>
                            <td class="fw-semibold">{{ $asset->name }}</td>
                            <td>{{ $asset->install_year }}</td>
                            <td>{{ $asset->expected_life_years }} th</td>
                            <td>{{ $asset->remainingLifeYears() }} th</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @can('update', $building)
            <div class="card-footer bg-white p-3">
                <form action="{{ route('buildings.assets.store', $building) }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-12 col-sm-6 col-md-3"><label class="form-label small mb-1">Kategori</label>
                        <select name="category" class="form-select form-select-sm">
                            @foreach(\App\Enums\AssetCategory::cases() as $ac)<option value="{{ $ac->value }}">{{ $ac->label() }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4"><label class="form-label small mb-1">Nama Komponen</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1">Th Pasang</label><input type="number" name="install_year" class="form-control form-control-sm" value="2023" required></div>
                    <div class="col-6 col-md-1"><label class="form-label small mb-1">Umur</label><input type="number" name="expected_life_years" class="form-control form-control-sm" value="15" required></div>
                    <div class="col-12 col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">+ Aset</button></div>
                </form>
            </div>
            @endcan
        </div>
    </div>
</div>
@endsection
