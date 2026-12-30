@extends('layouts.app')

@section('title', 'Tambah Gedung Asrama')

@section('content')
<div class="mb-3">
    <a href="{{ route('buildings.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Gedung</a>
</div>

<div class="card card-kpi">
    <div class="card-header bg-white fw-bold pt-3">Tambah Gedung Asrama Baru</div>
    <div class="card-body">
        <form action="{{ route('buildings.store') }}" method="POST" class="row g-3">
            @csrf
            @include('buildings._form')
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Simpan Gedung</button>
            </div>
        </form>
    </div>
</div>
@endsection
