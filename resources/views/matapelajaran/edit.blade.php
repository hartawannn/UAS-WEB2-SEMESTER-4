@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Mata Pelajaran</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.mapel.update', $mapel->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Kode Mapel --}}
                        <div class="mb-3">
                            <label for="kode_mapel" class="form-label">Kode Mata Pelajaran</label>
                            <input type="text" 
                                   class="form-control @error('kode_mapel') is-invalid @enderror" 
                                   id="kode_mapel" 
                                   name="kode_mapel" 
                                   value="{{ old('kode_mapel', $mapel->kode_mapel) }}" 
                                   required>
                            <small class="text-muted">Contoh: MTK, B.IND, IPA</small>
                            @error('kode_mapel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nama Mapel --}}
                        <div class="mb-3">
                            <label for="nama_mapel" class="form-label">Nama Mata Pelajaran</label>
                            <input type="text" 
                                   class="form-control @error('nama_mapel') is-invalid @enderror" 
                                   id="nama_mapel" 
                                   name="nama_mapel" 
                                   value="{{ old('nama_mapel', $mapel->nama_mapel) }}" 
                                   required>
                            @error('nama_mapel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jam per Minggu --}}
                        <div class="mb-3">
                            <label for="jam_per_minggu" class="form-label">Jam per Minggu</label>
                            <input type="number" 
                                   class="form-control @error('jam_per_minggu') is-invalid @enderror" 
                                   id="jam_per_minggu" 
                                   name="jam_per_minggu" 
                                   value="{{ old('jam_per_minggu', $mapel->jam_per_minggu) }}" 
                                   min="1" 
                                   max="40" 
                                   required>
                            @error('jam_per_minggu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection