@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('page_title', 'Dashboard Kasir')

@section('content')
<!-- Hero Quick Access POS -->
<div class="card border-0 text-white rounded-4 p-4 mb-4 shadow" style="background: linear-gradient(135deg, #059669 0%, #064e3b 100%);">
    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <span class="badge bg-white text-emerald fw-bold px-3 py-1 rounded-pill mb-2">Kasir Bertugas: {{ auth()->user()->name }}</span>
            <h3 class="fw-bold mb-1">Siap Melayani Pelanggan Hari Ini?</h3>
            <p class="text-white-50 mb-0">Buka sistem POS untuk memproses transaksi belanja, hitung kembalian cepat, dan cetak struk pembayaran.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('cashier.index') }}" class="btn btn-light btn-lg text-emerald fw-bold px-4 rounded-pill shadow">
                <i class="bi bi-calculator-fill me-2"></i> Buka Kasir Digital (POS)
            </a>
        </div>
    </div>
</div>

<!-- Statistik Penjualan Hari Ini -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Pendapatan Toko Hari Ini</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                    <small class="text-muted">{{ date('d M Y') }}</small>
                </div>
                <div class="stat-icon bg-emerald-subtle text-emerald">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Transaksi Hari Ini</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $todayTransactionsCount }} Transaksi</h3>
                    <small class="text-muted">Seluruh kasir</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Transaksi Saya Hari Ini</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $myTransactionsToday }} Transaksi</h3>
                    <small class="text-success"><i class="bi bi-check-circle"></i> Selesai dilayani</small>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Transaksi Terakhir Saya -->
    <div class="col-lg-8">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-2 text-emerald"></i> Transaksi Terakhir Saya</h6>
                <a href="{{ route('transactions.index', ['only_me' => 1]) }}" class="btn btn-sm btn-outline-emerald rounded-pill">
                    Riwayat Saya <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th class="ps-3">No. Invoice</th>
                                <th>Pelanggan</th>
                                <th>Metode</th>
                                <th>Total Belanja</th>
                                <th>Waktu</th>
                                <th class="text-end pe-3">Struk</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($recentTransactions as $trx)
                            <tr>
                                <td class="ps-3 fw-bold text-emerald">{{ $trx->invoice_number }}</td>
                                <td>{{ $trx->customer?->name ?? 'Pelanggan Umum' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $trx->payment_method }}</span></td>
                                <td class="fw-bold">{{ $trx->formatted_total }}</td>
                                <td class="text-muted">{{ $trx->created_at->format('H:i') }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('cashier.receipt', $trx->id) }}" target="_blank" class="btn btn-sm btn-light border py-1 px-2" title="Cetak Struk">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi yang diproses hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Peringatan Stok Kasir -->
    <div class="col-lg-4">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-exclamation-circle-fill text-warning me-2"></i> Peringatan Stok Produk</h6>
                <small class="text-muted">Perhatikan stok produk berikut saat transaksi</small>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-2">
                    @forelse($lowStockProducts as $prod)
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
                        <div class="text-truncate pe-2">
                            <div class="small fw-semibold text-truncate">{{ $prod->name }}</div>
                            <small class="text-muted">Kode: {{ $prod->code }}</small>
                        </div>
                        <span class="badge bg-{{ $prod->stock_badge_color }}">
                            {{ $prod->stock }} {{ $prod->stock <= 0 ? '(Habis)' : 'tersisa' }}
                        </span>
                    </div>
                    @empty
                    <p class="text-muted small text-center mb-0">Semua produk memiliki persediaan stok yang aman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
