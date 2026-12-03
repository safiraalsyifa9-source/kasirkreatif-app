@extends('layouts.app')

@section('title', 'Manajemen Produk')
@section('page_title', 'Daftar Produk UMKM')

@section('content')
<div class="card card-custom">
    <!-- Header with Action Button & Filters -->
    <div class="card-header bg-white py-3 border-bottom">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <form action="{{ route('products.index') }}" method="GET" class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama atau kode SKU..." value="{{ request('search') }}">
                    @if(request('category_id')) <input type="hidden" name="category_id" value="{{ request('category_id') }}"> @endif
                    @if(request('stock_status')) <input type="hidden" name="stock_status" value="{{ request('stock_status') }}"> @endif
                </form>
            </div>

            <div class="col-md-5 d-flex gap-2">
                <!-- Filter Kategori -->
                <form action="{{ route('products.index') }}" method="GET" class="w-50">
                    <select name="category_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if(request('stock_status')) <input type="hidden" name="stock_status" value="{{ request('stock_status') }}"> @endif
                </form>

                <!-- Filter Stok -->
                <form action="{{ route('products.index') }}" method="GET" class="w-50">
                    <select name="stock_status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status Stok</option>
                        <option value="tersedia" {{ request('stock_status') == 'tersedia' ? 'selected' : '' }}>Tersedia (Aman)</option>
                        <option value="menipis" {{ request('stock_status') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                        <option value="habis" {{ request('stock_status') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
                    </select>
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if(request('category_id')) <input type="hidden" name="category_id" value="{{ request('category_id') }}"> @endif
                </form>
            </div>

            <div class="col-md-3 text-md-end">
                <a href="{{ route('products.create') }}" class="btn btn-emerald rounded-pill px-3">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Produk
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
                        <th class="ps-3" style="width: 70px;">Foto</th>
                        <th>Kode / SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>UMKM Pemilik</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($products as $product)
                    <tr>
                        <td class="ps-3">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-3" width="48" height="48" style="object-fit: cover;">
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace">{{ $product->code }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $product->name }}</div>
                            <small class="text-muted" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $product->description ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-emerald-subtle text-emerald">{{ $product->category?->name ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="text-dark">{{ $product->umkm?->name ?? '-' }}</span>
                        </td>
                        <td class="text-muted">{{ $product->formatted_purchase_price }}</td>
                        <td class="fw-bold text-dark">{{ $product->formatted_selling_price }}</td>
                        <td>
                            <span class="badge bg-{{ $product->stock_badge_color }}">
                                {{ $product->stock }} {{ $product->stock_status }}
                            </span>
                            <br><small class="text-muted" style="font-size: 0.65rem;">Min: {{ $product->min_stock }}</small>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-light border py-1 px-2" title="Edit Produk">
                                    <i class="bi bi-pencil text-primary"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $product->name }}? Data tidak dapat dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger" title="Hapus Produk">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                            Tidak ada produk ditemukan sesuai filter.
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
