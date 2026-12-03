@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi Penjualan')

@section('content')
<div class="card card-custom">
    <!-- Filter Bar -->
    <div class="card-header bg-white py-3 border-bottom">
        <form action="{{ route('transactions.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari No. Invoice atau nama pelanggan..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="payment_method" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Metode Bayar</option>
                        <option value="Tunai" {{ request('payment_method') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="QRIS" {{ request('payment_method') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                        <option value="Transfer Bank" {{ request('payment_method') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-1 align-items-center">
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}" title="Tanggal Mulai">
                    <span class="text-muted small">s/d</span>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}" title="Tanggal Akhir">
                    <button type="submit" class="btn btn-sm btn-emerald px-3">Filter</button>
                    @if(request()->hasAny(['search', 'payment_method', 'start_date', 'end_date', 'only_me']))
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-light border" title="Reset Filter"><i class="bi bi-arrow-clockwise"></i></a>
                    @endif
                </div>

                @if(auth()->user()->isKasir())
                <div class="col-md-1 text-end">
                    <a href="{{ route('cashier.index') }}" class="btn btn-sm btn-emerald rounded-pill w-100" title="Buka Kasir">
                        <i class="bi bi-calculator"></i> POS
                    </a>
                </div>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">No. Invoice</th>
                        <th>Tanggal & Waktu</th>
                        <th>Kasir Bertugas</th>
                        <th>Pelanggan</th>
                        <th>Metode Bayar</th>
                        <th>Total Belanja</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="ps-3 fw-bold text-emerald">
                            <a href="{{ route('transactions.show', $trx->id) }}" class="text-decoration-none text-emerald">
                                {{ $trx->invoice_number }}
                            </a>
                        </td>
                        <td>
                            <div class="text-dark">{{ $trx->created_at->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ $trx->created_at->format('H:i') }} WIB</small>
                        </td>
                        <td>{{ $trx->user?->name ?? 'Kasir' }}</td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $trx->customer?->name ?? 'Pelanggan Umum' }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $trx->payment_method }}</span>
                        </td>
                        <td class="fw-bold text-dark">{{ $trx->formatted_total }}</td>
                        <td>
                            <span class="badge bg-success-subtle text-success">
                                <i class="bi bi-check-circle-fill me-1"></i> {{ $trx->status }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-light border py-1 px-2" title="Lihat Rincian Transaksi">
                                    <i class="bi bi-eye text-primary"></i> Detail
                                </a>
                                <a href="{{ route('cashier.receipt', $trx->id) }}" target="_blank" class="btn btn-sm btn-light border py-1 px-2" title="Cetak Struk Kasir">
                                    <i class="bi bi-printer text-dark"></i> Struk
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-receipt-cutoff fs-1 d-block mb-2 text-muted"></i>
                            Tidak ada data transaksi yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($transactions->hasPages())
    <div class="card-footer bg-white py-3 border-top d-flex justify-content-end">
        {{ $transactions->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
