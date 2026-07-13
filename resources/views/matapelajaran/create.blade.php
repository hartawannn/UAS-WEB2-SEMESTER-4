@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="container">
    <h1>Tambah Mata Pelajaran</h1>

    <form method="POST" action="{{ route('admin.mapel.store') }}">
        @csrf

        <div class="mb-3">
            <label>Kode Mapel</label>
            <input type="text" name="kode_mapel" class="form-control" value="{{ old('kode_mapel') }}" required>
            <small class="text-muted">Contoh: MTK, B.IND, IPA</small>
        </div>

        <div class="mb-3">
            <label>Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" class="form-control" value="{{ old('nama_mapel') }}" required>
        </div>

        <div class="mb-3">
            <label>Jam per Minggu</label>
            <input type="number" name="jam_per_minggu" class="form-control" value="{{ old('jam_per_minggu', 2) }}" required min="1" max="40">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection