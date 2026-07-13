@extends('layouts.app')

@section('content')
    <h1>Edit Guru</h1>
    <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $guru->nama }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>NIDN</label>
            <input type="text" name="nidn" value="{{ $guru->nidn }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mata Pelajaran Utama</label>
            <input type="text" name="mata_pelajaran_utama" value="{{ $guru->mata_pelajaran_utama }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" value="{{ $guru->no_hp }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $guru->alamat }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection