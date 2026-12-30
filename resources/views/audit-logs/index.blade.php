@extends('layouts.app')

@section('title', 'Log Audit Aktivitas')

@section('content')
@php
    $subjectLabels = [
        'User' => 'Pengguna',
        'StandardsConfig' => 'Standar Konfigurasi',
        'Building' => 'Gedung Asrama',
        'Inspection' => 'Inspeksi PP 16/2021',
        'Finding' => 'Temuan Risiko',
        'WorkOrder' => 'Work Order (CMMS)',
        'EnvHealthAggregate' => 'Kesling & Skabies',
        'SlfDocument' => 'Dokumen PBG / SLF',
    ];

    $eventMeta = static function (?string $event): array {
        return match ($event) {
            'created' => ['Dibuat', 'bg-success-subtle text-success border border-success-subtle', 'bi-plus-circle'],
            'updated' => ['Diperbarui', 'bg-warning-subtle text-warning-emphasis border border-warning-subtle', 'bi-pencil-square'],
            'deleted' => ['Dihapus', 'bg-danger-subtle text-danger border border-danger-subtle', 'bi-trash'],
            default => [ucfirst((string) ($event ?: 'Aktivitas')), 'bg-secondary-subtle text-secondary border border-secondary-subtle', 'bi-activity'],
        };
    };
@endphp

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1">Audit Trail Sistem</h4>
        <p class="text-muted small mb-0">Rekam jejak perubahan standar, gedung, temuan risiko, Work Order, pengguna, dan dokumen legal.</p>
    </div>
    <span class="badge rounded-pill bg-light text-secondary border px-3 py-2 align-self-start align-self-sm-auto">
        <i class="bi bi-shield-lock me-1 text-success"></i>Immutable Activity Log
    </span>
</div>

{{-- Stats Summary Row --}}
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="card card-kpi">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Log</div>
                    <div class="fs-5 fw-bold">{{ number_format($stats['total']) }}</div>
                </div>
                <span class="kpi-icon-box bg-primary-subtle text-primary" style="width: 34px; height: 34px; font-size: 0.95rem;"><i class="bi bi-journal-text"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-kpi">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Dibuat</div>
                    <div class="fs-5 fw-bold text-success">{{ number_format($stats['created']) }}</div>
                </div>
                <span class="kpi-icon-box bg-success-subtle text-success" style="width: 34px; height: 34px; font-size: 0.95rem;"><i class="bi bi-plus-circle"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-kpi">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Diperbarui</div>
                    <div class="fs-5 fw-bold text-warning-emphasis">{{ number_format($stats['updated']) }}</div>
                </div>
                <span class="kpi-icon-box bg-warning-subtle text-warning-emphasis" style="width: 34px; height: 34px; font-size: 0.95rem;"><i class="bi bi-pencil-square"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-kpi">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Dihapus</div>
                    <div class="fs-5 fw-bold text-danger">{{ number_format($stats['deleted']) }}</div>
                </div>
                <span class="kpi-icon-box bg-danger-subtle text-danger" style="width: 34px; height: 34px; font-size: 0.95rem;"><i class="bi bi-trash"></i></span>
            </div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="card card-kpi mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Cari aktor, ID objek, atau nilai...">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="event" class="form-select form-select-sm">
                    <option value="">-- Semua Aksi --</option>
                    <option value="created" @selected(request('event') === 'created')>Dibuat (Created)</option>
                    <option value="updated" @selected(request('event') === 'updated')>Diperbarui (Updated)</option>
                    <option value="deleted" @selected(request('event') === 'deleted')>Dihapus (Deleted)</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="subject_type" class="form-select form-select-sm">
                    <option value="">-- Semua Objek --</option>
                    @foreach($subjectTypes as $type)
                        <option value="{{ $type }}" @selected(request('subject_type') === $type)>{{ $subjectLabels[class_basename($type)] ?? class_basename($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                @if(request()->hasAny(['q', 'event', 'subject_type']))
                    <a href="{{ route('audit-logs.index') }}" class="btn btn-light border btn-sm" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Audit Log Table --}}
<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aktor</th>
                    <th>Aksi</th>
                    <th>Objek</th>
                    <th>Ringkasan Perubahan</th>
                    <th class="text-end">Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    @php
                        [$evLabel, $evBadge, $evIcon] = $eventMeta($log->event);
                        $baseSubject = $log->subject_type ? class_basename($log->subject_type) : 'Sistem';
                        $objLabel = $subjectLabels[$baseSubject] ?? $baseSubject;
                        $attrs = $log->properties['attributes'] ?? [];
                        $old = $log->properties['old'] ?? [];
                    @endphp
                    <tr>
                        <td class="small">
                            <div class="fw-semibold text-dark">{{ $log->created_at->format('d M Y') }}</div>
                            <div class="text-muted" style="font-size: 0.74rem;">{{ $log->created_at->format('H:i:s') }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-circle" style="width: 28px; height: 28px; font-size: 0.7rem;">
                                    {{ mb_strtoupper(mb_substr($log->causer?->name ?? 'S', 0, 1)) }}
                                </span>
                                <div class="lh-sm">
                                    <div class="fw-semibold small text-dark">{{ $log->causer?->name ?? 'Sistem / Seeder' }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $log->causer?->email ?? 'automated' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $evBadge }}">
                                <i class="bi {{ $evIcon }} me-1"></i>{{ $evLabel }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold small text-dark">{{ $objLabel }}</div>
                            @if($log->subject_id)
                                <div class="text-muted" style="font-size: 0.72rem;">ID #{{ $log->subject_id }}</div>
                            @endif
                        </td>
                        <td>
                            @if(!empty($attrs))
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach(collect($attrs)->take(3) as $field => $val)
                                        @php
                                            $displayVal = is_array($val) ? json_encode($val) : (is_bool($val) ? ($val ? 'Ya' : 'Tidak') : (string) $val);
                                            $displayVal = \Illuminate\Support\Str::limit($displayVal, 28);
                                            $oldVal = array_key_exists($field, $old)
                                                ? (is_array($old[$field]) ? json_encode($old[$field]) : (is_bool($old[$field]) ? ($old[$field] ? 'Ya' : 'Tidak') : (string) $old[$field]))
                                                : null;
                                        @endphp
                                        <span class="badge bg-light text-dark border fw-normal text-wrap text-start">
                                            <strong class="text-secondary">{{ $field }}:</strong>
                                            @if($oldVal !== null)
                                                <span class="text-danger text-decoration-line-through">{{ \Illuminate\Support\Str::limit($oldVal, 16) }}</span>
                                                &rarr;
                                            @endif
                                            <span class="text-success fw-semibold">{{ $displayVal !== '' ? $displayVal : '-' }}</span>
                                        </span>
                                    @endforeach
                                    @if(count($attrs) > 3)
                                        <span class="badge bg-secondary-subtle text-secondary border">+{{ count($attrs) - 3 }} field</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted small">{{ $log->description }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#auditModal{{ $log->id }}">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada log aktivitas yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="card-footer bg-white">{{ $logs->links() }}</div>
    @endif
</div>

{{-- Detail Diff Modals --}}
@foreach($logs as $log)
    @php
        [$evLabel, $evBadge] = $eventMeta($log->event);
        $baseSubject = $log->subject_type ? class_basename($log->subject_type) : 'Sistem';
        $objLabel = $subjectLabels[$baseSubject] ?? $baseSubject;
        $attrs = $log->properties['attributes'] ?? [];
        $old = $log->properties['old'] ?? [];
        $allKeys = array_unique(array_merge(array_keys($old), array_keys($attrs)));
    @endphp
    <div class="modal fade" id="auditModal{{ $log->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header bg-light">
                    <div>
                        <h6 class="modal-title fw-bold mb-0">
                            Detail Log Audit #{{ $log->id }}
                            <span class="badge rounded-pill {{ $evBadge }} ms-1">{{ $evLabel }}</span>
                        </h6>
                        <div class="text-muted small">
                            {{ $objLabel }} {{ $log->subject_id ? '#'.$log->subject_id : '' }} &middot;
                            {{ $log->created_at->format('d M Y H:i:s') }} &middot;
                            Oleh {{ $log->causer?->name ?? 'Sistem / Seeder' }}
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @if(!empty($allKeys))
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Kolom / Atribut</th>
                                        <th>Nilai Sebelumnya</th>
                                        <th>Nilai Baru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($allKeys as $k)
                                        @php
                                            $oldRaw = $old[$k] ?? null;
                                            $newRaw = $attrs[$k] ?? null;
                                            $fmt = static fn ($v) => $v === null ? '-' : (is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (is_bool($v) ? ($v ? 'true' : 'false') : (string) $v));
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold small">{{ $k }}</td>
                                            <td class="small text-danger text-break">{{ $fmt($oldRaw) }}</td>
                                            <td class="small text-success fw-semibold text-break">{{ $fmt($newRaw) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="small text-muted">Deskripsi: {{ $log->description }}</div>
                    @endif
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
