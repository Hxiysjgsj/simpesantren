@extends('layouts.guest')

@section('title', 'Masuk — SIM-PESANTREN-RBM')

@section('content')
<div class="login-canvas d-flex align-items-center justify-content-center p-3 p-md-5">
    <div class="container" style="max-width: 1100px;">
        <div class="row g-0 login-card-shell bg-white">
            {{-- Left Visual Showcase Panel --}}
            <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white login-hero">
                <div class="position-relative z-1">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill glass-panel mb-4">
                        <span class="badge bg-success rounded-pill">RBM v1.0</span>
                        <span class="small fw-semibold">Platform Kepatuhan Asrama Pesantren</span>
                    </div>

                    <h2 class="fw-bold lh-sm mb-3">
                        Pemeliharaan Bangunan &amp; Sanitasi Berbasis Risiko
                    </h2>
                    <p class="text-white-50 mb-4">
                        Kendalikan indeks kerusakan bangunan (FCI), rasio toilet Nasional/WHO, air bersih SNI, arsip SLF, dan CMMS dalam satu konsol terpadu.
                    </p>

                    {{-- Live Bento Preview Card --}}
                    <div class="glass-panel p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small fw-bold text-info"><i class="bi bi-activity me-1"></i>Snapshot Standar Terintegrasi</span>
                            <span class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-50">Live Engine</span>
                        </div>
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="p-2 rounded-3" style="background: rgba(0,0,0,0.24);">
                                    <div class="fw-bold fs-5 text-warning">FCI CRV</div>
                                    <div class="text-white-50" style="font-size: 0.72rem;">APPA / NACUBO</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3" style="background: rgba(0,0,0,0.24);">
                                    <div class="fw-bold fs-5 text-info">1:40 / 1:30</div>
                                    <div class="text-white-50" style="font-size: 0.72rem;">Nasional vs WHO</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3" style="background: rgba(0,0,0,0.24);">
                                    <div class="fw-bold fs-5 text-success">UU PDP</div>
                                    <div class="text-white-50" style="font-size: 0.72rem;">Anonim &amp; Privat</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 small text-white-50">
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-2"></i>PP 16/2021 &amp; SLF H-90/H-60</div>
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-2"></i>SNI 8153:2025 &amp; 9294:2024</div>
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-2"></i>State-Machine Work Order</div>
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-2"></i>QR SafeIndeks Kepdirjen 13/2026</div>
                    </div>
                </div>

                <div class="position-relative z-1 d-flex justify-content-between align-items-center pt-3 mt-4 border-top border-white border-opacity-10 small text-white-50">
                    <span>Permendikbudristek 22/2023 &middot; Permenkes 2/2023</span>
                    <span>SIM-PESANTREN-RBM</span>
                </div>
            </div>

            {{-- Right Sign-In Form --}}
            <div class="col-12 col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
                <div class="mx-auto w-100" style="max-width: 420px;">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="kpi-icon-box text-white shadow-sm" style="background: linear-gradient(135deg, #0d4a43 0%, #10b981 100%); width: 44px; height: 44px;">
                            <i class="bi bi-building-check fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">Masuk ke SIM-PESANTREN</h4>
                            <div class="text-muted small">Akses sesuai peran RBAC Anda</div>
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger border-0 bg-danger-subtle text-danger small d-flex align-items-center gap-2 rounded-3">
                            <i class="bi bi-exclamation-circle-fill fs-5"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                    class="form-control border-start-0 fs-6" placeholder="nama@simpesantren.test" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small text-secondary">Kata Sandi</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="password"
                                    class="form-control border-start-0 border-end-0 fs-6" placeholder="Masukkan kata sandi" required>
                                <button class="btn btn-outline-secondary border-start-0 bg-light text-muted" type="button" id="togglePassword">
                                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                            </div>
                            <a href="{{ route('public.report.status') }}" class="small text-decoration-none fw-semibold" style="color: #0d4a43;">
                                <i class="bi bi-qr-code me-1"></i>Lacak Laporan QR
                            </a>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold shadow-sm fs-6 py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-secondary">Pilih Cepat Akun Demo</span>
                            <span class="badge bg-light text-secondary border">password123</span>
                        </div>
                        <div class="row g-2">
                            @foreach([
                                ['Super Admin', 'admin@simpesantren.test', 'bi-shield-check', 'User & standar'],
                                ['Pimpinan', 'pimpinan@simpesantren.test', 'bi-person-workspace', 'Eksekutif & P1'],
                                ['Sarpras', 'sarpras@simpesantren.test', 'bi-buildings', 'Aset & WO'],
                                ['Teknisi', 'teknisi@simpesantren.test', 'bi-wrench-adjustable', 'Perbaikan WO'],
                                ['Kesling', 'kesling@simpesantren.test', 'bi-heart-pulse', 'Air & skabies'],
                            ] as [$label, $mail, $icon, $desc])
                                <div class="col-6">
                                    <button type="button" class="demo-role-btn w-100 p-2"
                                        onclick="fillDemoLogin(this, '{{ $mail }}')">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi {{ $icon }} text-success"></i>
                                            <div class="lh-sm overflow-hidden">
                                                <div class="fw-semibold small text-truncate">{{ $label }}</div>
                                                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ $desc }}</div>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function fillDemoLogin(btn, email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password123';
    document.querySelectorAll('.demo-role-btn').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');
}

document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('togglePassword');
    const pwdInput = document.getElementById('password');
    const icon = document.getElementById('togglePasswordIcon');

    if (toggleBtn && pwdInput) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    }
});
</script>
@endpush
