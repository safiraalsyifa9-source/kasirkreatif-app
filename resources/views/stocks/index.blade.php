@extends('layouts.app')

@section('title', 'Manajemen Stok')
@section('page_title', 'Manajemen & Peringatan Stok Produk')

@section('content')
<!-- Stat Cards Ringkasan Stok -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Stok Aman</span>
                    <h3 class="fw-bold text-success mt-1 mb-0">{{ $availableStockCount }} Produk</h3>
                    <small class="text-muted">Di atas batas minimum</small>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-shield-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Peringatan Stok Menipis</span>
                    <h3 class="fw-bold text-warning mt-1 mb-0">{{ $lowStockCount }} Produk</h3>
                    <small class="text-warning"><i class="bi bi-exclamation-triangle"></i> Segera lakukan restock</small>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-bell-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Stok Habis</span>
                    <h3 class="fw-bold text-danger mt-1 mb-0">{{ $outOfStockCount }} Produk</h3>
                    <small class="text-danger"><i class="bi bi-x-circle"></i> Tidak dapat dijual di POS</small>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-slash-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom">
    <!-- Header with Action Button & Filters -->
    <div class="card-header bg-white py-3 border-bottom">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <form action="{{ route('stocks.index') }}" method="GET" class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama atau kode SKU..." value="{{ request('search') }}">
                    @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                </form>
            </div>

            <div class="col-md-4">
                <form action="{{ route('stocks.index') }}" method="GET">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Kondisi Stok</option>
                        <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Peringatan: Stok Menipis</option>
                        <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Kritis: Stok Habis (0)</option>
                        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Stok Tersedia (Aman)</option>
                    </select>
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                </form>
            </div>

            <div class="col-md-4 text-md-end">
                <a href="{{ route('stocks.history') }}" class="btn btn-outline-emerald rounded-pill px-3">
                    <i class="bi bi-clock-history me-1"></i> Riwayat Mutasi Stok
                </a>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">Produk</th>
                        <th>Kode SKU</th>
                        <th>UMKM Pemilik</th>
                        <th>Kategori</th>
                        <th class="text-center">Batas Min</th>
                        <th class="text-center">Stok Saat Ini</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi Restock</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($products as $prod)
                    <tr class="{{ $prod->stock <= $prod->min_stock ? 'table-warning bg-opacity-25' : '' }}">
                        <td class="ps-3">
                            <div class="fw-bold text-dark">{{ $prod->name }}</div>
                            <small class="text-muted">{{ $prod->formatted_selling_price }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $prod->code }}</span></td>
                        <td>{{ $prod->umkm?->name ?? 'UMKM' }}</td>
                        <td><span class="badge bg-light text-muted border">{{ $prod->category?->name ?? '-' }}</span></td>
                        <td class="text-center text-muted">{{ $prod->min_stock }} unit</td>
                        <td class="text-center">
                            <span class="fw-bold fs-6 {{ $prod->stock <= $prod->min_stock ? 'text-danger' : 'text-dark' }}">
                                {{ $prod->stock }}
                            </span> unit
                        </td>
                        <td>
                            <span class="badge bg-{{ $prod->stock_badge_color }}">
                                {{ $prod->stock_status }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <button type="button" class="btn btn-sm btn-emerald rounded-pill px-3 py-1" data-bs-toggle="modal" data-bs-target="#restockModal{{ $prod->id }}">
                                <i class="bi bi-plus-slash-minus me-1"></i> Sesuaikan / Restock
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Restock / Penyesuaian -->
                    <div class="modal fade" id="restockModal{{ $prod->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content rounded-4 border-0 shadow">
                                <div class="modal-header border-bottom">
                                    <h6 class="modal-title fw-bold">Penyesuaian Stok: {{ $prod->name }}</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('stocks.adjust') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $prod->id }}">
                                    <div class="modal-body p-4">
                                        <div class="p-3 bg-light rounded-3 mb-3 border">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Stok Saat Ini:</span>
                                                <span class="fw-bold fs-6">{{ $prod->stock }} unit</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted small">Batas Minimum Peringatan:</span>
                                                <span class="text-muted small">{{ $prod->min_stock }} unit</span>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Jenis Penyesuaian <span class="text-danger">*</span></label>
                                            <select name="type" class="form-select" required>
                                                <option value="masuk">Masuk / Tambah Stok (Restock Produk)</option>
                                                <option value="keluar">Keluar (Barang Rusak / Kadaluarsa / Retur)</option>
                                                <option value="penyesuaian">Penyesuaian Fisik (Tetapkan Nilai Stok Akhir)</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Jumlah Kuantitas <span class="text-danger">*</span></label>
                                            <input type="number" min="1" name="quantity" class="form-control" placeholder="Contoh: 10" required>
                                            <small class="text-muted" style="font-size: 0.75rem;">Masukkan angka perubahan unit atau target stok fisik.</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Catatan / Alasan Penyesuaian</label>
                                            <input type="text" name="notes" class="form-control" placeholder="Contoh: Pasokan baru dari pengrajin bambu">
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top">
                                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-emerald rounded-pill px-4">Simpan Perubahan Stok</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam fs-1 d-block mb-2 text-muted"></i>
                            Tidak ada data stok produk ditemukan sesuai filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="card-footer bg-white py-3 border-top d-flex justify-content-end">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
