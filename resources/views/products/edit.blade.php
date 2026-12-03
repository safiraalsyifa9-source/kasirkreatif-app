@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Data Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="bi bi-pencil-square me-2 text-emerald"></i>
                    Edit Produk: {{ $product->name }}
                </h6>

                <a href="{{ route('products.index') }}" class="btn btn-sm btn-light border rounded-pill">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <!-- Nama Produk -->
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small text-dark">
                                Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $product->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kode SKU -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">
                                Kode SKU Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="code"
                                class="form-control @error('code') is-invalid @enderror"
                                value="{{ old('code', $product->code) }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">
                                Kategori Produk <span class="text-danger">*</span>
                            </label>
                            <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- UMKM Pemilik -->
                        @if($user->isAdmin())
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">
                                    UMKM Pemilik <span class="text-danger">*</span>
                                </label>
                                <select name="umkm_id"
                                    class="form-select @error('umkm_id') is-invalid @enderror" required>
                                    @foreach($umkms as $u)
                                        <option value="{{ $u->id }}"
                                            {{ old('umkm_id', $product->umkm_id) == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }} ({{ $u->owner_name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('umkm_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @else
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">
                                    UMKM Pemilik
                                </label>
                                <input type="text" class="form-control bg-light"
                                    value="{{ $product->umkm?->name ?? 'UMKM Anda' }}" readonly>
                            </div>
                        @endif

                        <!-- Harga Beli -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">
                                Harga Beli / Modal (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" step="100" min="0" name="purchase_price"
                                class="form-control @error('purchase_price') is-invalid @enderror"
                                value="{{ old('purchase_price', $product->purchase_price) }}" required>
                            @error('purchase_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Harga Jual -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">
                                Harga Jual (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" step="100" min="0" name="selling_price"
                                class="form-control @error('selling_price') is-invalid @enderror"
                                value="{{ old('selling_price', $product->selling_price) }}" required>
                            @error('selling_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">
                                Jumlah Stok Saat Ini <span class="text-danger">*</span>
                            </label>
                            <input type="number" min="0" name="stock"
                                class="form-control @error('stock') is-invalid @enderror"
                                value="{{ old('stock', $product->stock) }}" required>

                            <small class="text-muted" style="font-size: 0.75rem;">
                                Perubahan stok manual akan otomatis dicatat di riwayat mutasi.
                            </small>

                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Minimal Stok -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">
                                Batas Minimal Peringatan Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" min="1" name="min_stock"
                                class="form-control @error('min_stock') is-invalid @enderror"
                                value="{{ old('min_stock', $product->min_stock) }}" required>
                            @error('min_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Foto Produk -->
                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark">
                                Foto Produk
                            </label>

                            <div class="d-flex align-items-center gap-3 mb-2">
                                <img src="{{ $product->image_url }}"
                                    alt="{{ $product->name }}"
                                    class="rounded-3 border"
                                    width="70" height="70"
                                    style="object-fit: cover;">

                                <div>
                                    <input type="file" name="image"
                                        class="form-control @error('image') is-invalid @enderror"
                                        accept="image/*">

                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        Pilih gambar baru jika ingin mengganti foto saat ini.
                                    </small>
                                </div>
                            </div>

                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark">
                                Deskripsi Produk
                            </label>
                            <textarea name="description" rows="3"
                                class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('products.index') }}"
                                class="btn btn-light border rounded-pill px-4">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-emerald rounded-pill px-4">
                                <i class="bi bi-save me-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
