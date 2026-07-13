<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">

<div class="bg-primary text-white p-4 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold m-0">Dashboard Admin</h2>
            <p class="mb-0 opacity-75">Sistem Informasi Akademik Sederhana</p>
        </div>
        <div>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
            <a href="{{ route('admin.change.password') }}" class="btn btn-light btn-sm text-primary fw-bold ms-2">Ganti Password</a>
        </div>
    </div>
</div>

<div class="container">
    <hr class="mb-4">

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://asset-2.tribunnews.com/trends/foto/bank/images/SISWA-SMA-hgfnhfn.jpg" class="card-img-top" alt="Siswa" style="height: 160px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">Kelola Siswa</h5>
                    <p class="card-text text-muted flex-grow-1">Tambah data siswa baru, edit biodata, kelas, dan lihat laporan presensi siswa.</p>
                    <a href="{{ route('siswa.index') }}" class="btn btn-primary w-100 mt-2">Kelola Siswa</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://pahamify.com/wp-content/uploads/2020/11/Sejarah-Hari-Guru-Nasional-01.png" class="card-img-top" alt="Guru" style="height: 160px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">Kelola Guru</h5>
                    <p class="card-text text-muted flex-grow-1">Manajemen data guru, input NIP, pengaturan mata pelajaran, dan kontak pengajar.</p>
                    <a href="{{ route('admin.guru.index') }}" class="btn btn-success w-100 mt-2">Kelola Guru</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://mtsn3purbalingga.sch.id/wp-content/uploads/2021/03/IMG_20190409_093455-scaled.jpg" class="card-img-top" alt="Kelas" style="height: 160px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">Kelola Kelas</h5>
                    <p class="card-text text-muted flex-grow-1">Atur pembagian kelas, wali kelas, ruang kelas, dan kapasitas siswa akademik.</p>
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-warning text-dark w-100 mt-2">Kelola Kelas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://png.pngtree.com/png-clipart/20230904/original/pngtree-power-setting-icon-with-power-symbol-change-settings-development-powerful-vector-png-image_10824503.png" class="card-img-top" alt="Jadwal" style="height: 160px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">Atur Jadwal</h5>
                    <p class="card-text text-muted flex-grow-1">Atur jadwal mengajar guru, penjadwalan ruang kelas, dan distribusi siswa.</p>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-warning text-dark w-100 mt-2">Atur Jadwal</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">
                <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=500&q=80" class="card-img-top" alt="Kelola Nilai" style="height: 180px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">Kelola Nilai</h5>
                    <p class="card-text text-muted small flex-grow-1">Monitoring, input, dan modifikasi data capaian nilai akademik serta evaluasi belajar siswa.</p>
                    <a href="{{ route('nilai.create') }}" class="btn btn-danger w-100 fw-bold mt-2">Kelola Nilai Siswa</a>
                </div>
            </div>
        </div>
    </div> 
</div> 

</body>
</html>