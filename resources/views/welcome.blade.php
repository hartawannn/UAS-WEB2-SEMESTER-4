<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Sekolah - SMAN 1 KONOHA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">

        
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" onclick="switchPage('home')">
                <i class="bi bi-school me-2"></i> SMAN 1 KONOHA
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" id="nav-home" onclick="switchPage('home')"><i class="bi bi-house-door-fill me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="nav-tentang" onclick="switchPage('tentang-kami')"><i class="bi bi-info-circle-fill me-1"></i> Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="nav-galeri" onclick="switchPage('galeri')"><i class="bi bi-images me-1"></i> Galeri</a>
                    </li>
                </ul>
                <div class="d-flex">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-warning px-4 rounded-pill fw-bold text-dark shadow-sm">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light px-4 rounded-pill fw-bold" style="border-width: 2px;">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Log In
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div id="section-home" class="hero-section">
        <main class="container text-center my-auto main-content">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8 text-white">
                    <h3 class="display-3 fw-bold mb-3 text-uppercase" style="text-shadow: 1px 1px 1px rgba(0,0,0,0.7);">
                        SMAN 1 KONOHA - Sekolah Unggul & Kompetitif
                    </h3>
                    <p class="fs-5 opacity-90 max-width-600 mx-auto" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.7);">
                        Cari pengumuman, agenda, dan informasi valid seputar kegiatan sekolah kami.
                    </p>
                    <button onclick="switchPage('tentang-kami')" class="btn btn-warning text-dark fw-bold px-4 py-2 mt-4 rounded-pill shadow">
                        Jelajahi Sekolah <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </main>
        <footer class="container text-center pb-4 text-white-50 small">
            <p class="m-0">&copy; {{ date('Y') }} SMAN 1 KONOHA. All Rights Reserved.</p>
        </footer>
    </div>

    <div id="section-tentang" class="page-section" style="display: none;">
        <div class="container h-100 d-flex flex-column justify-content-between">
            <div class="my-auto text-white">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-uppercase" style="letter-spacing: 2px;">Tentang Kami</h2>
                    <div style="height: 4px; width: 60px; background-color: #ffb703; margin: 10px auto 0 auto; border-radius:2px;"></div>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <h3 class="fw-bold mb-3 text-warning">Visi & Misi Sekolah</h3>
                        <p class="lh-lg">
                            SMAN 1 Konoha berkomitmen untuk melahirkan generasi yang unggul dalam prestasi akademik, berkarakter mulia, serta tanggap terhadap perkembangan teknologi informasi di era globalisasi dengan berlandaskan nilai-nilai luhur kebudayaan.
                        </p>
                        <div class="p-3 about-box my-3">
                            <span class="fw-bold d-block text-warning"><i class="bi bi-check-circle-fill me-2"></i> Unggul & Kompetitif</span>
                            <small class="text-white-50">Mendorong siswa aktif dalam riset, inovasi web, dan teknologi komputer modern.</small>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        
                    </div>
                </div>
            </div>
            <footer class="text-center pb-4 text-white-50 small">
                <p class="m-0">&copy; {{ date('Y') }} SMAN 1 KONOHA. All Rights Reserved.</p>
            </footer>
        </div>
    </div>

    <div id="section-galeri" class="page-section" style="display: none;">
        <div class="container h-100 d-flex flex-column justify-content-between">
            <div class="my-auto text-white">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-uppercase" style="letter-spacing: 2px;">Galeri Kegiatan</h2>
                    <div style="height: 4px; width: 60px; background-color: #ffb703; margin: 10px auto 0 auto; border-radius:2px;"></div>
                </div>

                <div class="row g-4">
                    <div class="col-md-4 col-sm-6">
                        <div class="gallery-item">
                            <img src="https://tse1.mm.bing.net/th/id/OIP.hImZgMciJnsZsfelZ18SLQHaET?pid=Api&P=0&h=180" alt="Lab">
                            <div class="p-2 bg-dark text-center small border-top border-secondary">Laboratorium Komputer</div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="gallery-item">
                            <img src="https://tse4.mm.bing.net/th/id/OIP.vGMwBApfM6LfzxmDnth63wHaEK?pid=Api&P=0&h=180" alt="Upacara">
                            <div class="p-2 bg-dark text-center small border-top border-secondary">Upacara Bendera resmi</div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="gallery-item">
                            <img src="https://tse3.mm.bing.net/th/id/OIP.dh14HwLwHLTpvq16pfSk0QHaEL?pid=Api&P=0&h=180"alt="Pentas">
                            <div class="p-2 bg-dark text-center small border-top border-secondary">pemenang olimpiade nasional 2030</div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="text-center pb-4 text-white-50 small">
                <p class="m-0">&copy; {{ date('Y') }} SMAN 1 KONOHA. All Rights Reserved.</p>
            </footer>
        </div>
    </div>

    <script>
       function switchPage(pageTarget) {
            const homeSec = document.getElementById('section-home');
            const tentangSec = document.getElementById('section-tentang');
            const galeriSec = document.getElementById('section-galeri');

            const navHome = document.getElementById('nav-home');
            const navTentang = document.getElementById('nav-tentang');
            const navGaleri = document.getElementById('nav-galeri');

            homeSec.style.display = 'none';
            tentangSec.style.display = 'none';
            galeriSec.style.display = 'none';

            navHome.classList.remove('active');
            navTentang.classList.remove('active');
            navGaleri.classList.remove('active');

            if (pageTarget === 'home') {
                homeSec.style.display = 'flex';
                navHome.classList.add('active');
            } else if (pageTarget === 'tentang-kami') {
                tentangSec.style.display = 'flex';
                navTentang.classList.add('active');
            } else if (pageTarget === 'galeri') {
                galeriSec.style.display = 'flex';
                navGaleri.classList.add('active');
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>