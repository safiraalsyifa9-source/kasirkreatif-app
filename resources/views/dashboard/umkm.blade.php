@extends('layouts.app')

@section('title', 'Dashboard Pemilik UMKM')
@section('page_title', 'Dashboard Pemilik UMKM')

@section('content')
<!-- UMKM Welcome Card -->
<div class="card border-0 text-white rounded-4 p-4 mb-4 shadow" style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%);">
    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <span class="badge bg-white text-emerald fw-bold px-3 py-1 rounded-pill mb-2">Mitra UMKM Kreatif</span>
            <h3 class="fw-bold mb-1">{{ $umkm?->name ?? 'UMKM Anda' }}</h3>
            <p class="text-white-50 mb-0">
                Pemilik: <strong>{{ auth()->user()->name }}</strong> | 
                Alamat: {{ $umkm?->address ?? 'Belum diisi' }} | 
                Kontak: {{ $umkm?->phone ?? auth()->user()->phone ?? '-' }}
            </p>
        </div>
        <div class="col-md-4 text-md-end d-flex flex-wrap gap-2 justify-content-md-end">
            <a href="{{ route('products.create') }}" class="btn btn-light text-emerald fw-bold px-3 rounded-pill shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Produk
            </a>
            <a href="{{ route('community.index') }}" class="btn btn-outline-light px-3 rounded-pill">
                <i class="bi bi-lightbulb-fill me-1"></i> Forum Komunitas
            </a>
        </div>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Pendapatan Produk</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <small class="text-success"><i class="bi bi-cash"></i> Hasil penjualan kasir</small>
                </div>
                <div class="stat-icon bg-emerald-subtle text-emerald">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Jumlah Produk Saya</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalProducts }} Produk</h3>
                    <small class="text-muted">Katalog aktif</small>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Unit Terjual</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ number_format($totalSoldQty) }} Item</h3>
                    <small class="text-muted">Total kuantitas dibeli</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-bag-check-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Stok Kritis</span>
                    <h3 class="fw-bold {{ $lowStockCount > 0 ? 'text-danger' : 'text-dark' }} mt-1 mb-0">{{ $lowStockCount }} Produk</h3>
                    <small class="{{ $lowStockCount > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                        {{ $lowStockCount > 0 ? 'Perlu segera ditambah' : 'Semua stok cukup' }}
                    </small>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Produk Saya -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-tags-fill me-2 text-emerald"></i> Produk Terdaftar</h6>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-emerald rounded-pill">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th class="ps-3">Produk</th>
                                <th>Kategori</th>
                                <th>Harga Jual</th>
                                <th>Stok</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($products as $prod)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold text-dark">{{ $prod->name }}</div>
                                    <small class="text-muted">Kode: {{ $prod->code }}</small>
                                </td>
                                <td><span class="badge bg-light text-muted border">{{ $prod->category?->name ?? '-' }}</span></td>
                                <td class="fw-bold text-emerald">{{ $prod->formatted_selling_price }}</td>
                                <td>
                                    <span class="badge bg-{{ $prod->stock_badge_color }}">
                                        {{ $prod->stock }} unit
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('products.edit', $prod->id) }}" class="btn btn-sm btn-light border py-1 px-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada produk yang didaftarkan. <br>
                                    <a href="{{ route('products.create') }}" class="btn btn-sm btn-emerald mt-2 rounded-pill">Tambah Produk Pertama</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Penjualan Produk Saya -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-cart-check-fill me-2 text-emerald"></i> Penjualan Produk Terbaru</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    @forelse($recentSales as $sale)
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
                        <div class="text-truncate pe-2">
                            <div class="small fw-semibold text-truncate">{{ $sale->product?->name }}</div>
                            <small class="text-muted">{{ $sale->quantity }}x terjual @ {{ $sale->formatted_price }}</small>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold small text-emerald">{{ $sale->formatted_subtotal }}</div>
                            <small class="text-muted" style="font-size: 0.7rem;">{{ $sale->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted small text-center mb-0 py-4">Belum ada riwayat penjualan produk Anda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
