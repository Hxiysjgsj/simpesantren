@extends('layouts.app')

@section('title', 'Manajemen Pengguna & Role')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold mb-1">Manajemen Pengguna &amp; Hak Akses (RBAC 6 Role)</h4>
    <p class="text-muted small mb-0">Role: Super Admin, Pimpinan, Manajer Sarpras, Teknisi, Petugas Kesling (+ Pelapor Publik tanpa akun).</p>
</div>

<div class="card card-kpi mb-3">
    <div class="card-header bg-white fw-bold">Tambah Pengguna Baru</div>
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST" class="row g-2 align-items-end">
            @csrf
            <div class="col-12 col-sm-6 col-lg-3"><label class="form-label small mb-1">Nama</label><input type="text" name="name" class="form-control form-control-sm" required></div>
            <div class="col-12 col-sm-6 col-lg-3"><label class="form-label small mb-1">Email</label><input type="email" name="email" class="form-control form-control-sm" required></div>
            <div class="col-6 col-sm-6 col-lg-2"><label class="form-label small mb-1">Password</label><input type="password" name="password" class="form-control form-control-sm" required minlength="8"></div>
            <div class="col-6 col-sm-6 col-lg-2"><label class="form-label small mb-1">Role</label>
                <select name="role" class="form-select form-select-sm">
                    @foreach(\App\Enums\RoleName::cases() as $r)<option value="{{ $r->value }}">{{ $r->label() }}</option>@endforeach
                </select>
            </div>
            <div class="col-12 col-lg-2"><button type="submit" class="btn btn-primary btn-sm w-100">+ Tambah</button></div>
        </form>
    </div>
</div>

<div class="card card-kpi overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Role Saat Ini</th><th>Status</th><th class="text-end">Ubah Role</th></tr></thead>
            <tbody>
                @foreach($users as $u)
                @php($role = $u->primaryRoleEnum())
                <tr>
                    <td class="fw-semibold">{{ $u->name }}</td>
                    <td class="text-break">{{ $u->email }}</td>
                    <td>@if($role)<span class="badge rounded-pill {{ $role->badgeClass() }}">{{ $role->label() }}</span>@endif</td>
                    <td><span class="badge rounded-pill {{ $u->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end">
                        <form action="{{ route('users.update-role', $u) }}" method="POST" class="d-inline-flex gap-1 align-items-center">
                            @csrf @method('PATCH')
                            <select name="role" class="form-select form-select-sm" style="width: auto;">
                                @foreach(\App\Enums\RoleName::cases() as $r)
                                    <option value="{{ $r->value }}" @selected($role === $r)>{{ $r->label() }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="is_active" value="1">
                            <button class="btn btn-sm btn-outline-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white">{{ $users->links() }}</div>
    @endif
</div>
@endsection
