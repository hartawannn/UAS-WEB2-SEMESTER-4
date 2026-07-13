@extends('layouts.app')

@section('content')

    <h1>Tambah Guru</h1>
    @if ($errors->any())
    <div style="color: red; background: #f8d7da; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
        <strong style="display: block; margin-bottom: 5px;">Waduh, data gagal disimpan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form action="{{ route('admin.guru.store') }}" method="POST">
        <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Daftar Guru
        </a>
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>NIDN</label>
            <input type="text" name="nidn" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mata Pelajaran Utama</label>
            <input type="text" name="mata_pelajaran_utama" class="form-control">
        </div>
        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
@endsection