@extends('layouts.app')

@section('content')
    <h1>Detail Guru</h1>
    <p><strong>NIDN:</strong> {{ $guru->nidn }}</p>
    <p><strong>Nama:</strong> {{ $guru->nama }}</p>
    <p><strong>Email:</strong> {{ $guru->user->email }}</p>
    <p><strong>Username:</strong> {{ $guru->user->username }}</p>
    <p><strong>Mata Pelajaran Utama:</strong> {{ $guru->mata_pelajaran_utama }}</p>
    <p><strong>No HP:</strong> {{ $guru->no_hp }}</p>
    <p><strong>Alamat:</strong> {{ $guru->alamat }}</p>
    <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">Kembali</a>
@endsection