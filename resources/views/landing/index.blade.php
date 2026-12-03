@extends('layouts.landing')

@section('title', 'KASIRKREATIF – Platform Komunitas & Kasir Digital UMKM')

@section('content')
<!-- Hero Section -->
<section class="hero-section" id="beranda">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-white text-emerald fw-bold px-3 py-2 rounded-pill mb-3 shadow-sm">
                    <i class="bi bi-stars me-1"></i> Solusi Digital UMKM & Komunitas Kreatif
                </span>
                <h1 class="display-4 fw-extrabold mb-3 text-white">
                    Kelola Kasir & Kembangkan <span style="text-decoration: underline; text-decoration-color: #a7f3d0;">Produk Kreatif UMKM</span> Lebih Mudah
                </h1>
                <p class="lead text-white-50 mb-4">
                    KASIRKREATIF mengintegrasikan sistem kasir digital modern (POS), pemantauan stok realtime, pembukuan transaksi otomatis, dan jejaring komunitas kreatif untuk saling berkolaborasi.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg text-emerald fw-bold px-4 rounded-pill shadow">
                        <i class="bi bi-speedometer2 me-2"></i> Buka Dashboard Saya
                    </a>
                    @else
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg text-emerald fw-bold px-4 rounded-pill shadow">
                        <i class="bi bi-rocket-takeoff-fill me-2"></i> Daftar Sekarang Gratis
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4 rounded-pill">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Aplikasi
                    </a>
                    @endauth
                </div>

                <!-- Live Quick Statistics -->
                <div class="row g-3 mt-4 pt-3 border-top border-white-10">
                    <div class="col-4">
                        <h3 class="fw-bold text-white mb-0">{{ $totalUmkm }}+</h3>
                        <small class="text-white-50">UMKM Tergabung</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold text-white mb-0">{{ $totalProducts }}+</h3>
                        <small class="text-white-50">Produk Kreatif</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold text-white mb-0">{{ $totalTransactions }}+</h3>
                        <small class="text-white-50">Transaksi Berhasil</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <div class="position-relative">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden text-start p-3 bg-white">
                        <div class="d-flex align-items-center justify-content-between pb-2 border-bottom mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-emerald"><i class="bi bi-cart-check"></i> POS Kasir</span>
                                <small class="text-muted">Simulasi Kasir Digital</small>
                            </div>
                            <span class="badge bg-success-subtle text-success">Aktif Realtime</span>
                        </div>
                        <div class="p-2 bg-light rounded-3 mb-2 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold small text-dark">Kotak Tisu Anyaman Bambu</div>
                                <small class="text-muted">1x @ Rp 45.000</small>
                            </div>
                            <span class="fw-bold text-emerald">Rp 45.000</span>
                        </div>
                        <div class="p-2 bg-light rounded-3 mb-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold small text-dark">Kopi Arabika Java Preanger</div>
                                <small class="text-muted">1x @ Rp 65.000</small>
                            </div>
                            <span class="fw-bold text-emerald">Rp 65.000</span>
                        </div>
                        <div class="border-top pt-2">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Total Belanja:</span>
                                <span class="text-emerald fs-5">Rp 110.000</span>
                            </div>
                            <button class="btn btn-emerald w-100 rounded-pill py-2 fw-semibold">
                                <i class="bi bi-printer me-1"></i> Cetak Struk Pembayaran
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About & Feature Section -->
<section class="py-5 bg-white" id="tentang">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-emerald fw-bold text-uppercase small">Tentang KASIRKREATIF</span>
            <h2 class="fw-bold text-dark mt-1">Mengapa Memilih Platform KASIRKREATIF?</h2>
            <p class="text-muted">Dirancang khusus untuk memberdayakan pegiat kriya, produsen fashion lokal, inovator kuliner nusantara, dan wirausaha kreatif.</p>
        </div>

        <div class="row g-4" id="fitur">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 p-4 bg-light feature-card text-center">
                    <div class="stat-icon bg-emerald text-white mx-auto mb-3">
                        <i class="bi bi-calculator fs-4"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Kasir Digital (POS)</h5>
                    <p class="text-muted small mb-0">Antarmuka kasir cepat, hitung kembalian instan, multi-metode pembayaran (Tunai, QRIS, Transfer), dan cetak struk.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 p-4 bg-light feature-card text-center">
                    <div class="stat-icon bg-emerald text-white mx-auto mb-3">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Stok & Peringatan Dini</h5>
                    <p class="text-muted small mb-0">Stok berkurang otomatis per transaksi dengan riwayat mutasi stok dan notifikasi peringatan jika stok menipis.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 p-4 bg-light feature-card text-center">
                    <div class="stat-icon bg-emerald text-white mx-auto mb-3">
                        <i class="bi bi-graph-up-arrow fs-4"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Laporan & Laba Kotor</h5>
                    <p class="text-muted small mb-0">Laporan harian, mingguan, bulanan, estimasi laba kotor, dan daftar produk paling laris terjual yang siap dicetak.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 p-4 bg-light feature-card text-center">
                    <div class="stat-icon bg-emerald text-white mx-auto mb-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Komunitas & Kolaborasi</h5>
                    <p class="text-muted small mb-0">Ruang bertukar inspirasi, forum ide kreatif, showcasing produk anggota, dan sinergi antar sesama pelaku UMKM.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Catalog -->
<section class="py-5 bg-light" id="katalog">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-emerald fw-bold text-uppercase small">Katalog Unggulan</span>
                <h2 class="fw-bold text-dark mb-0">Karya & Produk UMKM Komunitas</h2>
            </div>
            <a href="{{ route('login') }}" class="btn btn-outline-emerald rounded-pill px-4">
                Lihat Selengkapnya <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($featuredProducts as $item)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-custom">
                    <img src="{{ $item->image_url }}" class="card-img-top" alt="{{ $item->name }}" style="height: 180px; object-fit: cover;">
                    <div class="card-body p-3 d-flex flex-column">
                        <span class="badge bg-emerald-subtle text-emerald align-self-start mb-2" style="font-size: 0.7rem;">
                            {{ $item->category?->name ?? 'Kategori' }}
                        </span>
                        <h6 class="fw-bold text-dark text-truncate mb-1" title="{{ $item->name }}">{{ $item->name }}</h6>
                        <small class="text-muted mb-2 d-block text-truncate">
                            <i class="bi bi-shop me-1"></i> {{ $item->umkm?->name ?? 'UMKM Kreatif' }}
                        </small>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="fw-bold text-emerald">{{ $item->formatted_selling_price }}</span>
                            <span class="badge bg-light text-muted border">Stok: {{ $item->stock }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada produk yang ditampilkan.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Community Showcase Section -->
<section class="py-5 bg-white" id="komunitas">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-emerald fw-bold text-uppercase small">Jejaring Komunitas</span>
            <h2 class="fw-bold text-dark mt-1">Berbagi Inspirasi & Kolaborasi Kreatif</h2>
            <p class="text-muted">Lihat ide-ide kreatif terbaru yang dibagikan oleh anggota komunitas KASIRKREATIF.</p>
        </div>

        <div class="row g-4">
            @foreach($latestPosts as $post)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-custom">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ $post->user?->avatar_url }}" alt="{{ $post->user?->name }}" class="rounded-circle" width="42" height="42">
                        <div>
                            <div class="fw-bold text-dark small">{{ $post->user?->name }}</div>
                            <small class="text-muted">{{ $post->user?->umkm?->name ?? 'Anggota Komunitas' }}</small>
                        </div>
                    </div>
                    <span class="badge bg-emerald-subtle text-emerald align-self-start mb-2">{{ $post->category }}</span>
                    <h6 class="fw-bold text-dark mb-2">{{ $post->title }}</h6>
                    <p class="text-muted small flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $post->content }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top text-muted small">
                        <span><i class="bi bi-clock me-1"></i> {{ $post->created_at->diffForHumans() }}</span>
                        <span class="text-danger"><i class="bi bi-heart-fill me-1"></i> {{ $post->likes_count }} suka</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-5" style="background: linear-gradient(135deg, #059669 0%, #064e3b 100%);">
    <div class="container py-4 text-center text-white">
        <h2 class="display-6 fw-bold mb-3">Siap Mendigitalisasi Bisnis Kreatif Anda?</h2>
        <p class="lead text-white-50 mb-4 max-w-700 mx-auto">
            Bergabunglah bersama komunitas KASIRKREATIF sekarang juga. Nikmati kemudahan sistem kasir digital dan perluas jejaring kolaborasi usaha Anda.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('register') }}" class="btn btn-light btn-lg text-emerald fw-bold px-5 rounded-pill shadow">
                Daftar Akun Gratis Sekarang
            </a>
        </div>
    </div>
</section>
@endsection
