@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')

@section('content')
<div class="container">
    <h1>Data Mata Pelajaran</h1>

    <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary mb-3">
        + Tambah Mapel
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Mata Pelajaran</th>
                <th>Jam/Minggu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mapel as $m)
            <tr>
                <td>{{ $m->kode_mapel }}</td>
                <td>{{ $m->nama_mapel }}</td>
                <td>{{ $m->jam_per_minggu }}</td>
                <td>
                    <a href="{{ route('admin.mapel.edit', $m->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.mapel.destroy', $m->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection