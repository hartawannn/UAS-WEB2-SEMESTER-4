@extends('layouts.app')

@section('content')
    <h1>Data Guru</h1>
    <a href="{{ route('admin.guru.create') }}" class="btn btn-primary mb-3">Tambah Guru</a>
    

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<a href="{{ url('/dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
            back Dashboard
        </a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th><th>NIDN</th><th>Nama</th><th>Email</th><th>Mata Pelajaran Utama</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            
            @foreach($guru as $key => $g)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $g->nidn }}</td>
                <td>{{ $g->nama }}</td>
                <td>{{ $g->user->email }}</td>
                <td>{{ $g->mata_pelajaran_utama }}</td>
                <td>
                    <a href="{{ route('admin.guru.show', $g->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.guru.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.guru.destroy', $g->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection