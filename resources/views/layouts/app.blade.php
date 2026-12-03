<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - KASIRKREATIF</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom KASIRKREATIF CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- Sidebar Navigation -->
        <aside class="sidebar d-flex flex-column" id="appSidebar">
            <a href="{{ route('dashboard') }}" class="brand">
                <i class="bi bi-shop-window text-emerald fs-4"></i>
                <div class="d-flex flex-column">
                    <span class="lh-1">KASIRKREATIF</span>
                    <small class="text-white-50 fs-6 fw-normal" style="font-size: 0.65rem !important;">POS & UMKM Hub</small>
                </div>
            </a>

            <div class="flex-grow-1 overflow-y-auto py-3">
                <div class="nav-header">Menu Utama</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->isAdmin() || auth()->user()->isKasir())
                <div class="nav-header">Kasir & Penjualan</div>
                <a href="{{ route('cashier.index') }}" class="nav-link {{ request()->routeIs('cashier.*') ? 'active' : '' }}">
                    <i class="bi bi-calculator-fill"></i>
                    <span>Kasir Digital (POS)</span>
                </a>
                @endif

                <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Riwayat Transaksi</span>
                </a>

                @if(auth()->user()->isAdmin() || auth()->user()->isPemilikUmkm())
                <div class="nav-header">Katalog & Stok</div>
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Manajemen Produk</span>
                </a>

                <a href="{{ route('stocks.index') }}" class="nav-link {{ request()->routeIs('stocks.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-steps"></i>
                    <span>Manajemen Stok</span>
                </a>

                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Laporan Penjualan</span>
                </a>
                @endif

                @if(auth()->user()->isAdmin())
                <div class="nav-header">Pengaturan Admin</div>
                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i>
                    <span>Kategori Produk</span>
                </a>
                @endif

                <div class="nav-header">Komunitas & Kreatif</div>
                <a href="{{ route('community.index') }}" class="nav-link {{ request()->routeIs('community.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Komunitas Kreatif</span>
                </a>
            </div>

            <!-- Sidebar User Profile Widget -->
            <div class="p-3 border-top border-white-10" style="background: rgba(0,0,0,0.15);">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle" width="36" height="36" style="object-fit: cover;">
                    <div class="flex-grow-1 text-truncate">
                        <div class="fw-semibold text-white small text-truncate">{{ auth()->user()->name }}</div>
                        <span class="badge bg-emerald" style="font-size: 0.65rem;">{{ auth()->user()->role_label }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Top Navbar -->
            <header class="top-navbar d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-light border d-lg-none" id="sidebarToggleBtn" type="button">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h5>
                        <small class="text-muted d-none d-sm-inline">Platform Kasir Digital & Ekosistem UMKM Kreatif</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('landing') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-up-right"></i> Lihat Beranda
                    </a>

                    <!-- User Dropdown Menu -->
                    <div class="dropdown">
                        <button class="btn btn-light border d-flex align-items-center gap-2 py-1 px-2 rounded-pill" type="button" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle" width="28" height="28">
                            <span class="fw-semibold small d-none d-md-inline">{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down small text-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold small">{{ auth()->user()->name }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                                <div class="mt-1"><span class="badge bg-emerald-subtle">{{ auth()->user()->role_label }}</span></div>
                            </li>
                            <li><a class="dropdown-item py-2" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i> Edit Profil</a></li>
                            @if(auth()->user()->isPemilikUmkm())
                            <li><a class="dropdown-item py-2" href="{{ route('profile') }}#umkm"><i class="bi bi-shop me-2"></i> Profil UMKM</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Page Body Content -->
            <main class="p-3 p-md-4 flex-grow-1">
                <!-- Flash Notification Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-x-circle me-1"></i> Terjadi beberapa kesalahan input:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 px-4 text-center text-muted small">
                &copy; {{ date('Y') }} <strong>KASIRKREATIF</strong> – Platform Komunitas Kreatif & Kasir Digital UMKM.
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle mobile sidebar
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebar = document.getElementById('appSidebar');
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('d-none');
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
