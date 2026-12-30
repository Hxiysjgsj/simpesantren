@extends('layouts.guest')

@section('title', 'Cek Status Laporan QR')

@section('content')
<div class="min-vh-100 py-5 d-flex align-items-center" style="background: linear-gradient(180deg, #ecfdf5 0%, #f1f5f9 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="p-4 text-white" style="background: linear-gradient(135deg, #072824 0%, #0f514a 100%);">
                        <h4 class="fw-bold mb-1"><i class="bi bi-qr-code-scan me-2 text-info"></i>Lacak Status Laporan SafeIndeks</h4>
                        <div class="small text-white-50">Masukkan kode lacak ULID 10-karakter untuk memantau tindak lanjut sarpras</div>
                    </div>
                    <div class="card-body p-4">
                        @if(session('submitted'))
                            <div class="alert alert-success border-0 bg-success-subtle text-success-emphasis rounded-3 mb-4">
                                <div class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-1"></i> Laporan berhasil dikirim secara anonim!</div>
                                <div class="small">Simpan kode lacak Anda: <span class="badge bg-dark fs-6 ms-1">{{ session('submitted') }}</span></div>
                            </div>
                        @endif

                        <form method="GET" action="{{ route('public.report.status') }}" class="input-group input-group-lg mb-4">
                            <input type="text" name="tracking_code" class="form-control fs-6" value="{{ $code }}" placeholder="Contoh: 01JXYZABCD">
                            <button type="submit" class="btn btn-primary px-4 fs-6 fw-semibold"><i class="bi bi-search me-1"></i> Lacak</button>
                        </form>

                        @if($code !== '')
                            @if($report)
                                <div class="border rounded-3 p-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold">Kode: {{ $report->tracking_code }}</span>
                                        <span class="badge rounded-pill {{ $report->status->badgeClass() }}">{{ $report->status->label() }}</span>
                                    </div>
                                    <div class="small text-muted mb-2">{{ $report->building->name }} &middot; {{ $report->category->label() }}</div>
                                    <p class="small mb-2">{{ $report->description }}</p>
                                    @if($report->finding?->workOrder)
                                        <div class="alert alert-success py-2 px-3 small mb-0">
                                            <i class="bi bi-wrench-adjustable me-1"></i>
                                            Ditindaklanjuti ke <strong>{{ $report->finding->workOrder->wo_number }}</strong>
                                            ({{ $report->finding->workOrder->status->label() }})
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="alert alert-warning border-0 bg-warning-subtle text-warning-emphasis small">
                                    Kode lacak <strong>{{ $code }}</strong> tidak ditemukan.
                                </div>
                            @endif
                        @endif

                        <div class="mt-4 pt-3 border-top text-center">
                            <a href="{{ route('login') }}" class="small text-decoration-none fw-semibold" style="color: #0f514a;">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Masuk Pengelola
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
