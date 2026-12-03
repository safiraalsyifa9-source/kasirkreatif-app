<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - KASIRKREATIF Platform Komunitas & Kasir Digital UMKM</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #064e3b 0%, #059669 70%, #10b981 100%);
            color: #ffffff;
            padding: 5rem 0 4rem;
            position: relative;
        }
        .feature-card {
            transition: all 0.3s ease;
            border-radius: 16px;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(5, 150, 105, 0.15);
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-emerald fs-4" href="{{ route('landing') }}">
                <i class="bi bi-shop-window fs-3"></i>
                <span>KASIRKREATIF</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPublic">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPublic">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item"><a class="nav-link fw-medium text-dark" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium text-dark" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium text-dark" href="#fitur">Fitur Kasir</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium text-dark" href="#katalog">Katalog UMKM</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium text-dark" href="#komunitas">Komunitas</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-emerald px-4 rounded-pill">
                        <i class="bi bi-speedometer2 me-1"></i> Ke Dashboard
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-outline-emerald px-4 rounded-pill">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-emerald px-4 rounded-pill">Daftar Akun</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 text-emerald fw-bold fs-4 mb-3">
                        <i class="bi bi-shop-window"></i> KASIRKREATIF
                    </div>
                    <p class="text-white-50 pe-lg-4">
                        Platform komunitas kreatif berbasis web dengan sistem informasi kasir digital modern untuk membantu pengelolaan transaksi, stok barang, laporan penjualan produk UMKM, dan wadah kolaborasi wirausaha lokal.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><a href="#beranda" class="text-decoration-none text-white-50">Beranda</a></li>
                        <li class="mb-2"><a href="#fitur" class="text-decoration-none text-white-50">Fitur Kasir POS</a></li>
                        <li class="mb-2"><a href="#katalog" class="text-decoration-none text-white-50">Katalog Produk UMKM</a></li>
                        <li class="mb-2"><a href="#komunitas" class="text-decoration-none text-white-50">Komunitas Kreatif</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="text-white fw-bold mb-3">Kontak & Bantuan</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><i class="bi bi-envelope me-2 text-emerald"></i> safiraalsyiga9@gmail.com</li>
                        <li class="mb-2"><i class="bi bi-whatsapp me-2 text-emerald"></i> +62 831-8183-7802</li>
                        <li class="mb-2"><i class="bi bi-geo-alt me-2 text-emerald"></i> Creative Hub Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center text-white-50 small">
                &copy; {{ date('Y') }} <strong>KASIRKREATIF</strong>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
