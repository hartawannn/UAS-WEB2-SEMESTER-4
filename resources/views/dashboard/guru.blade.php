<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light pb-5">

    <div class="bg-primary text-white p-3 mb-4 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold m-0">Dashboard Guru</h5>
                <small class="opacity-75">Sistem Informasi Akademik Sederhana</small>
            </div>
            <div>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
                <a href="{{ route('jadwal.index') }}" class="btn btn-light btn-sm text-primary fw-bold ms-2">Buka Menu Jadwal</a>
            </div>
        </div>
    </div>

    <div class="container">
        
        <div class="card shadow-sm mb-4">
            <div class="card-body text-center">
                <h1 class="text-success fw-bold">Selamat Datang Bapak/Ibu Guru! 👋</h1>
                <p class="text-muted">Kamu berhasil login ke dalam Sistem Akademik Sederhana.</p>
                <hr>
                <div class="alert alert-info mb-0">
                    Mulai sekarang, kamu bisa mengelola nilai siswa di halaman ini.
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://asset-2.tribunnews.com/trends/foto/bank/images/SISWA-SMA-hgfnhfn.jpg" class="card-img-top" alt="Siswa" style="height: 180px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Kelola Siswa</h5>
                        <p class="card-text text-muted flex-grow-1">Tambah data siswa baru, edit biodata, kelas, dan lihat laporan presensi siswa.</p>
                        <a href="{{ route('siswa.index') }}" class="btn btn-primary w-100 mt-2">Kelola Siswa</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <img src="https://static.vecteezy.com/system/resources/previews/026/625/526/original/input-icon-symbol-design-illustration-vector.jpg" class="card-img-top" alt="Kelola Nilai" style="height: 180px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Input Nilai Siswa</h5>
                        <p class="card-text text-muted flex-grow-1">Fasilitas penginputan nilai tugas, UTS, dan UAS siswa untuk kalkulasi nilai akhir raport.</p>
                        <a href="{{ route('nilai.create') }}" class="btn btn-danger w-100 mt-2 fw-bold">Mulai Input Nilai</a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

</body>
</html>