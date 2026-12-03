@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan & Keuangan')

@section('content')
<!-- Filter Periode Bar -->
<div class="card card-custom mb-4">
    <div class="card-body p-3">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="period" id="periodSelect" class="form-select" onchange="toggleCustomDate()">
                    <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hari Ini (Harian)</option>
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Minggu Ini (Mingguan)</option>
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Bulan Ini (Bulanan)</option>
                    <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Rentang Tanggal Khusus</option>
                </select>
            </div>

            <div class="col-md-5 d-flex gap-2 align-items-center" id="customDateRangeBox" style="{{ $period === 'custom' ? '' : 'display: none !important;' }}">
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date', $startDate?->format('Y-m-d')) }}">
                <span class="text-muted small">s/d</span>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date', $endDate?->format('Y-m-d')) }}">
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-emerald w-100 rounded-pill">
                    <i class="bi bi-funnel"></i> Terapkan
                </button>
            </div>

            <div class="col-md-2 text-md-end ms-auto">
                <a href="{{ route('reports.print', request()->all()) }}" target="_blank" class="btn btn-outline-dark w-100 rounded-pill">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Financial Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="text-muted small fw-semibold text-uppercase">Total Pendapatan</span>
            <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <small class="text-muted">Periode: {{ $startDate->format('d M') }} - {{ $endDate->format('d M Y') }}</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="text-muted small fw-semibold text-uppercase">Estimasi Laba Kotor</span>
            <h3 class="fw-bold text-success mt-1 mb-0">Rp {{ number_format($totalGrossProfit, 0, ',', '.') }}</h3>
            <small class="text-success"><i class="bi bi-graph-up"></i> Selisih harga jual - beli</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="text-muted small fw-semibold text-uppercase">Jumlah Transaksi</span>
            <h3 class="fw-bold text-primary mt-1 mb-0">{{ number_format($totalTransactions) }} Transaksi</h3>
            <small class="text-muted">Total struk selesai</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="text-muted small fw-semibold text-uppercase">Rata-Rata Transaksi</span>
            <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</h3>
            <small class="text-muted">Nilai rata-rata keranjang</small>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Top Selling Products -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-trophy text-warning me-2"></i> Produk Paling Banyak Terjual</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted text-uppercase">
                            <tr>
                                <th class="ps-3">Nama Produk</th>
                                <th>Kode</th>
                                <th class="text-center">Qty Terjual</th>
                                <th class="text-end">Total Penjualan</th>
                                <th class="text-end pe-3">Laba Kotor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $p)
                            <tr>
                                <td class="ps-3 fw-bold text-dark">{{ $p->name }}</td>
                                <td><span class="badge bg-light text-muted border font-monospace">{{ $p->code }}</span></td>
                                <td class="text-center fw-bold">{{ $p->total_qty }} unit</td>
                                <td class="text-end fw-bold text-dark">Rp {{ number_format($p->total_sales, 0, ',', '.') }}</td>
                                <td class="text-end pe-3 text-success fw-bold">Rp {{ number_format($p->gross_profit, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada penjualan pada periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Breakdown Metode Bayar -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-pie-chart text-emerald me-2"></i> Distribusi Metode Pembayaran</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    @forelse($paymentMethods as $pm)
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark"><i class="bi bi-credit-card me-1 text-emerald"></i> {{ $pm->payment_method }}</span>
                            <span class="badge bg-emerald-subtle text-emerald">{{ $pm->count }} transaksi</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Total Nilai:</small>
                            <span class="fw-bold text-dark">Rp {{ number_format($pm->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted small text-center my-auto">Belum ada data pembayaran.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Transaksi Penjualan -->
<div class="card card-custom">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-list-check text-emerald me-2"></i> Rincian Seluruh Transaksi Periode Ini</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">No. Invoice</th>
                        <th>Waktu</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th class="text-end pe-3">Total Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="ps-3 fw-bold text-emerald">
                            <a href="{{ route('transactions.show', $trx->id) }}" class="text-decoration-none text-emerald">
                                {{ $trx->invoice_number }}
                            </a>
                        </td>
                        <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->user?->name ?? 'Kasir' }}</td>
                        <td>{{ $trx->customer?->name ?? 'Pelanggan Umum' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $trx->payment_method }}</span></td>
                        <td class="text-end pe-3 fw-bold text-dark">{{ $trx->formatted_total }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi pada periode yang dipilih.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-white py-3 border-top d-flex justify-content-end">
        {{ $transactions->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function toggleCustomDate() {
        const select = document.getElementById('periodSelect');
        const box = document.getElementById('customDateRangeBox');
        if (select.value === 'custom') {
            box.style.display = 'flex';
        } else {
            box.style.display = 'none';
        }
    }
</script>
@endpush
