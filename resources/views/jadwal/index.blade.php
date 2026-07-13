@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ url('/dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
            back Dashboard
        </a>
        <div>
            <h1 class="h3">Jadwal Pelajaran</h1>
            <p class="text-muted mb-0">Lihat jadwal peran Anda.hanya Admin yang dapat menambah, mengedit, dan menghapus jadwal!!.</p>
        </div>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
        @endif
    </div>

    @if(Auth::user()->role === 'admin')
        <form method="GET" action="{{ route('jadwal.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-secondary">Filter</button>
            </div>
        </form>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Ruang</th>
                            @if(Auth::user()->role === 'admin')
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalData as $j)
                            <tr>
                                <td>{{ $j->kelas->nama_kelas ?? '-' }}</td>
                                <td>{{ $j->mapel->nama_mapel ?? '-' }}</td>
                                <td>{{ $j->guru->nama ?? '-' }}</td>
                                <td>{{ $j->hari }}</td>
                                <td>{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</td>
                                <td>{{ $j->ruang ?? '-' }}</td>
                                @if(Auth::user()->role === 'admin')
                                    <td class="d-flex gap-2">
                                        <a href="{{ route('admin.jadwal.edit', $j->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.jadwal.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role === 'admin' ? 7 : 6 }}" class="text-center py-4">Belum ada jadwal untuk ditampilkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection