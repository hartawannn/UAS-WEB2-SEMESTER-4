@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 p-4">
                
                <h3 class="fw-bold mb-4">Tambahkan Siswa Baru</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('siswa.store') }}" method="POST">
                    @csrf

                                <div class="mb-3">
                 <label class="form-label fw-bold text-danger">User ID (Wajib Diisi Manual)</label>
                 <input type="number" name="user_id" class="form-control" required placeholder="Masukkan ID User" value="{{ old('user_id') }}">
                </div>
                <hr class="my-3">

                    <h5 class="text-primary fw-bold mb-3">1. Data Akun Login</h5>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required placeholder="Contoh: anggi123" value="{{ old('username') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="Contoh: anggi@gmail.com" value="{{ old('email') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Login</label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                    </div>

                    <hr class="my-4">

                    <h5 class="text-success fw-bold mb-3">2. Data Induk & Profil Siswa</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIS</label>
                            <input type="text" name="nis" class="form-control" required placeholder="Masukkan NIS" value="{{ old('nis') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Nama Lengkap Siswa" value="{{ old('nama') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" class="form-control" required placeholder="Nomor Telepon Siswa" value="{{ old('nomor_telepon') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pilih Kelas</label>
                            <select name="kelas_id" class="form-select">
                                <option value="">-- Pilih Kelas (Boleh Kosong) --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas ?? 'Kelas '.$k->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Siswa</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif">Aktif</option>
                            <option value="lulus">Lulus</option>
                            <option value="pindahan">Pindahan</option>
                            <option value="dropout">Dropout</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Siswa & Akun</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>
@endsection