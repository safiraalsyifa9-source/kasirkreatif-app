@extends('layouts.app')

@section('title', 'Riwayat Perubahan Stok')
@section('page_title', 'Riwayat Mutasi & Perubahan Stok')

@section('content')
<div class="card card-custom">
    <!-- Header with Filter -->
    <div class="card-header bg-white py-3 border-bottom">
        <form action="{{ route('stocks.history') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <select name="product_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Produk</option>
                        @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ $p->code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Jenis Mutasi</option>
                        <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Stok Masuk (Restock)</option>
                        <option value="penjualan" {{ request('type') == 'penjualan' ? 'selected' : '' }}>Penjualan Kasir POS</option>
                        <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Stok Keluar (Rusak / Retur)</option>
                        <option value="penyesuaian" {{ request('type') == 'penyesuaian' ? 'selected' : '' }}>Penyesuaian Manual</option>
                    </select>
                </div>

                <div class="col-md-3 text-md-end">
                    <a href="{{ route('stocks.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-arrow-left"></i> Kembali ke Stok
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">Tanggal & Waktu</th>
                        <th>Produk</th>
                        <th>UMKM</th>
                        <th>Jenis Mutasi</th>
                        <th class="text-center">Perubahan</th>
                        <th class="text-center">Sebelum</th>
                        <th class="text-center">Sesudah</th>
                        <th>Keterangan</th>
                        <th class="pe-3">Petugas</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($histories as $h)
                    <tr>
                        <td class="ps-3">
                            <div class="text-dark">{{ $h->created_at->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ $h->created_at->format('H:i') }} WIB</small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $h->product?->name }}</div>
                            <small class="text-muted">Kode: {{ $h->product?->code }}</small>
                        </td>
                        <td>{{ $h->product?->umkm?->name ?? 'UMKM' }}</td>
                        <td>
                            <span class="badge bg-{{ $h->type_badge_color }}">
                                {{ ucfirst($h->type) }}
                            </span>
                        </td>
                        <td class="text-center fw-bold {{ $h->quantity > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $h->quantity > 0 ? '+' : '' }}{{ $h->quantity }}
                        </td>
                        <td class="text-center text-muted">{{ $h->stock_before }}</td>
                        <td class="text-center fw-bold text-dark">{{ $h->stock_after }}</td>
                        <td class="text-muted">{{ $h->notes ?? '-' }}</td>
                        <td class="pe-3">{{ $h->user?->name ?? 'Sistem' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-1 d-block mb-2 text-muted"></i>
                            Belum ada riwayat pergerakan stok yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($histories->hasPages())
    <div class="card-footer bg-white py-3 border-top d-flex justify-content-end">
        {{ $histories->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
