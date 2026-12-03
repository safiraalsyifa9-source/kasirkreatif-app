@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')

@section('content')
<!-- Low Stock Warning Banner -->
@if($lowStockProducts->count() > 0)
<div class="alert alert-warning border-0 shadow-sm d-flex align-items-center justify-content-between p-3 mb-4 rounded-3">
    <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
        <div>
            <div class="fw-bold">Peringatan: Ada {{ $lowStockProducts->count() }} produk dengan stok menipis atau habis!</div>
            <small class="text-muted">Periksa dan lakukan penambahan stok agar transaksi kasir tidak terganggu.</small>
        </div>
    </div>
    <a href="{{ route('stocks.index') }}" class="btn btn-sm btn-dark rounded-pill px-3">
        Kelola Stok <i class="bi bi-arrow-right"></i>
    </a>
</div>
@endif

<!-- Summary Statistic Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Pendapatan</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <small class="text-success"><i class="bi bi-graph-up-arrow"></i> Akumulasi penjualan</small>
                </div>
                <div class="stat-icon bg-emerald-subtle text-emerald">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Transaksi</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ number_format($totalTransactions) }}</h3>
                    <small class="text-muted">Transaksi selesai</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Jumlah Produk</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ number_format($totalProducts) }}</h3>
                    <small class="text-muted">Dari {{ $totalUmkm }} UMKM mitra</small>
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
                    <span class="text-muted small fw-semibold text-uppercase">Total Pelanggan</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ number_format($totalCustomers) }}</h3>
                    <small class="text-muted">Pelanggan terdaftar</small>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Transactions Table -->
    <div class="col-lg-8">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-2 text-emerald"></i> Aktivitas Penjualan Terbaru</h6>
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-emerald rounded-pill">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th class="ps-3">No. Invoice</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Waktu</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($recentTransactions as $trx)
                            <tr>
                                <td class="ps-3 fw-bold text-emerald">{{ $trx->invoice_number }}</td>
                                <td>{{ $trx->customer?->name ?? 'Pelanggan Umum' }}</td>
                                <td>{{ $trx->user?->name ?? 'Kasir' }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $trx->payment_method }}</span>
                                </td>
                                <td class="fw-bold">{{ $trx->formatted_total }}</td>
                                <td class="text-muted">{{ $trx->created_at->format('H:i') }} <br><span style="font-size: 0.7rem;">{{ $trx->created_at->format('d/m/Y') }}</span></td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-light border py-1 px-2" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('cashier.receipt', $trx->id) }}" target="_blank" class="btn btn-sm btn-light border py-1 px-2" title="Cetak Struk">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Selling Products & Low Stock -->
    <div class="col-lg-4 d-flex flex-column gap-4">
        <!-- Top Selling -->
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i> Produk Paling Laris</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    @forelse($topProducts as $idx => $top)
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge {{ $idx === 0 ? 'bg-warning text-dark' : 'bg-light text-muted border' }} rounded-circle p-2" style="width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;">
                            {{ $idx + 1 }}
                        </span>
                        <div class="flex-grow-1 text-truncate">
                            <div class="fw-semibold small text-truncate">{{ $top->product?->name }}</div>
                            <small class="text-muted">{{ $top->total_qty }} terjual</small>
                        </div>
                        <span class="fw-bold small text-emerald">Rp {{ number_format($top->total_sales, 0, ',', '.') }}</span>
                    </div>
                    @empty
                    <p class="text-muted small text-center mb-0">Belum ada data penjualan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="card card-custom flex-grow-1">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-bell-fill text-danger me-2"></i> Pantau Stok Kritis</h6>
                <a href="{{ route('stocks.index') }}" class="small text-emerald text-decoration-none">Kelola</a>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-2">
                    @forelse($lowStockProducts as $low)
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
                        <div class="text-truncate pe-2">
                            <div class="small fw-semibold text-truncate">{{ $low->name }}</div>
                            <small class="text-muted">{{ $low->umkm?->name ?? 'UMKM' }}</small>
                        </div>
                        <span class="badge bg-{{ $low->stock_badge_color }}">
                            {{ $low->stock }} {{ $low->stock <= 0 ? '(Habis)' : 'unit' }}
                        </span>
                    </div>
                    @empty
                    <p class="text-muted small text-center mb-0">Semua stok produk dalam kondisi aman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
