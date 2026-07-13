@extends('layouts.app')

@section('content')
<h2>Ganti Password</h2>
<div class="container" style="max-width: 600px;">
    <div class="card shadow-sm border-0 p-4 mt-3">
        
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<form method="POST" action="{{ route('admin.change.password.update') }}">
    @csrf
    <div class="mb-3">
        <label>Password Lama</label>
        <input type="password" name="current_password" required>
        @error('current_password') <span style="color:red">{{ $message }}</span> @enderror
    </div>
    <div class="mb-3">
        <label>Password Baru</label>
        <input type="password" name="new_password" required>
    </div>
    <div class="mb-2">
        <label>Konfirmasi Password Baru</label>
        <input type="password" name="new_password_confirmation" required>
        @error('new_password') <span style="color:red">{{ $message }}</span> @enderror
    </div>
    <button type="submit">Simpan</button>
</form>
@endsection