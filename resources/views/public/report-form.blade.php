@extends('layouts.guest')

@section('title', 'Lapor Kerusakan Anonim (SafeIndeks)')

@section('content')
<div class="min-vh-100 py-4 py-md-5 d-flex align-items-center" style="background: linear-gradient(180deg, #ecfdf5 0%, #f1f5f9 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="p-4 text-white" style="background: linear-gradient(135deg, #072824 0%, #0f514a 100%);">
                        <div class="d-flex align-items-center gap-2 small text-info mb-1 fw-semibold">
                            <i class="bi bi-shield-check"></i> KEPDIRJEN 13/2026 &middot; SAFE-INDEKS
                        </div>
                        <h4 class="fw-bold mb-1">Lapor Kerusakan Fasilitas &amp; Sanitasi</h4>
                        <div class="small text-white-50">
                            <i class="bi bi-geo-alt-fill text-warning me-1"></i> Lokasi: <strong class="text-white">{{ $locationLabel }}</strong>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="alert alert-success border-0 bg-success-subtle text-success-emphasis small d-flex align-items-center gap-2 rounded-3 mb-4">
                            <i class="bi bi-incognito fs-4"></i>
                            <div>
                                <strong>100% Anonim:</strong> Tanpa login &amp; tanpa identitas pelapor. Anda akan menerima kode lacak ULID setelah mengirim.
                            </div>
                        </div>

                        <form action="{{ route('public.report.store', $qrToken) }}" method="POST">
                            @csrf
                            <div class="d-none">
                                <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Kategori Masalah</label>
                                <select name="category" class="form-select form-select-lg fs-6" required>
                                    @foreach(\App\Enums\PublicReportCategory::cases() as $cat)
                                        <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold small text-secondary">Deskripsi Kondisi / Kerusakan</label>
                                <textarea name="description" rows="4" class="form-control" placeholder="Jelaskan lokasi spesifik dan kondisi kerusakan (minimal 10 karakter)..." required minlength="10"></textarea>
                                @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold shadow-sm">
                                <i class="bi bi-send-fill me-2"></i>Kirim Laporan Anonim
                            </button>
                        </form>

                        <div class="text-center mt-4 pt-3 border-top">
                            <a href="{{ route('public.report.status') }}" class="small text-decoration-none fw-semibold" style="color: #0f514a;">
                                <i class="bi bi-search me-1"></i>Sudah punya kode lacak? Cek status di sini
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
