@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0 text-gray-800">Tambah Data Kelas Baru</h1>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.kelas.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_kelas" class="form-label font-weight-bold">Nama Kelas</label>
                            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" required>
                        </div>

                        <div class="mb-3">
                            <label for="tingkat" class="form-label font-weight-bold">Tingkat</label>
                            <select name="tingkat" id="tingkat" class="form-control" required>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="jurusan" class="form-label font-weight-bold">Jurusan</label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Contoh: IPA/IPS">
                        </div>

                        

                        <div class="d-flex justify-content-end">
                            <button type="reset" class="btn btn-light me-2">Reset</button>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection