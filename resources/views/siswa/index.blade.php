@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ url('/dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
            back Dashboard
        </a>
            <h3 class="fw-bold">Daftar Data Siswa</h3>
            
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('siswa.index') }}" method="GET" class="mb-3">
            <div class="input-group" style="max-width: 400px;">
                <input type="text" name="search" class="form-control" placeholder="Cari Nama atau NIS..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>L/P</th>
                        <th>Username (Login)</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataSiswa as $siswa)
                    <tr>
                        <td>{{ $siswa->nis }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td><span class="badge bg-secondary">{{ $siswa->jenis_kelamin }}</span></td>
                        <td><code class="text-primary">{{ $siswa->user->username ?? '-' }}</code></td>
                        <td>{{ $siswa->user->email ?? '-' }}</td>
                        <td>{{ $siswa->no_hp ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $siswa->status == 'aktif' ? 'bg-success' : 'bg-warning' }}">
                                {{ ucfirst($siswa->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            
                            <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Data siswa tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $dataSiswa->links() }}
        </div>
    </div>
</div>
@endsection