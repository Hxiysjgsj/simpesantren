@extends('layouts.app')

@section('title', 'Ubah Gedung Asrama')

@section('content')
<div class="mb-3">
    <a href="{{ route('buildings.show', $building) }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Gedung</a>
</div>

<div class="card card-kpi">
    <div class="card-header bg-white fw-bold pt-3">Ubah Data Gedung: {{ $building->name }}</div>
    <div class="card-body">
        <form action="{{ route('buildings.update', $building) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')
            @include('buildings._form', ['building' => $building])
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Perbarui Gedung</button>
            </div>
        </form>
    </div>
</div>
@endsection
