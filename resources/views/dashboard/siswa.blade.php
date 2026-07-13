@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 bg-primary text-white p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold">Selamat Datang di sistem sekolah Online, {{ Auth::user()->name }}!</h2>
                        <p class="mb-0">Anda login sebagai Siswa. Di sini Anda bisa melihat perkembangan akademik.</p>
                    </div>
                    <!-- Tombol Logout -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm text-danger fw-bold">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

   <div class="row mt-4">
    
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <h5 class="card-title fw-bold" style="font-size: 1.1rem;">Lihat Nilai Raport</h5>
                <p class="card-text text-muted small">Pantau nilai perolehan tiap semester di sini.</p>
                <a href="{{ route('nilai.index') }}" class="btn btn-success btn-sm w-100">Buka Menu Nilai</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <h5 class="card-title fw-bold" style="font-size: 1.1rem;">Jadwal Pelajaran</h5>
                <p class="card-text text-muted small">Lihat matriks plot jadwal mingguanmu di sini.</p>
                <a href="{{ route('jadwal.index') }}" class="btn btn-primary btn-sm w-100">Buka Menu Jadwal</a>
            </div>
        </div>
    </div>

</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection