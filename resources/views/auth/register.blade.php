@extends('layouts.auth')

@section('title', 'Daftar Akun Baru - KASIRKREATIF')

@section('content')
<div class="auth-card" style="max-width: 950px;">
    <div class="row g-0">
        <!-- Brand Info Sidebar -->
        <div class="col-lg-5 p-4 p-md-5 d-none d-lg-flex flex-column justify-content-between text-white" style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%);">
            <div>
                <a href="{{ route('landing') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 fw-bold fs-4 mb-4">
                    <i class="bi bi-shop-window fs-2"></i>
                    <span>KASIRKREATIF</span>
                </a>
                <h3 class="fw-bold mb-3">Mulai Digitalisasi Bisnis Anda</h3>
                <p class="text-white-50 small mb-4">
                    Daftarkan usaha UMKM atau bergabung sebagai kasir untuk mengelola produk dan transaksi digital secara profesional, akurat, dan transparan.
                </p>
                <div class="d-flex flex-column gap-3 small text-white-50">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-emerald-light fs-5"></i>
                        <span>Sistem kasir cepat & cetak struk instan.</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-emerald-light fs-5"></i>
                        <span>Peringatan stok barang menipis otomatis.</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-emerald-light fs-5"></i>
                        <span>Wadah kolaborasi komunitas kreatif lokal.</span>
                    </div>
                </div>
            </div>

            <div class="small text-white-50 mt-4">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-white fw-bold text-decoration-underline">Masuk di sini</a>
            </div>
        </div>

        <!-- Form Register -->
        <div class="col-lg-7 p-4 p-md-5 bg-white overflow-y-auto" style="max-height: 90vh;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Daftar Akun Baru</h3>
                    <p class="text-muted small mb-0">Isi data di bawah ini untuk memulai.</p>
                </div>
                <a href="{{ route('landing') }}" class="btn btn-sm btn-light rounded-circle p-2 text-muted" title="Kembali ke Beranda">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold text-dark">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control bg-light @error('name') is-invalid @enderror" placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Alamat Email</label>
                        <input type="email" name="email" class="form-control bg-light @error('email') is-invalid @enderror" placeholder="budi@email.com" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control bg-light @error('phone') is-invalid @enderror" placeholder="081234567890" value="{{ old('phone') }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold text-dark">Daftar Sebagai Peran</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="card p-3 border text-center h-100 cursor-pointer role-card" id="roleUmkmLabel">
                                    <input type="radio" name="role" value="pemilik_umkm" class="d-none" id="roleUmkm" {{ old('role', 'pemilik_umkm') === 'pemilik_umkm' ? 'checked' : '' }} onchange="toggleUmkmFields()">
                                    <i class="bi bi-shop fs-3 text-emerald mb-1"></i>
                                    <div class="fw-bold small text-dark">Pemilik UMKM</div>
                                    <small class="text-muted" style="font-size: 0.7rem;">Kelola produk & usaha</small>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="card p-3 border text-center h-100 cursor-pointer role-card" id="roleKasirLabel">
                                    <input type="radio" name="role" value="kasir" class="d-none" id="roleKasir" {{ old('role') === 'kasir' ? 'checked' : '' }} onchange="toggleUmkmFields()">
                                    <i class="bi bi-calculator fs-3 text-emerald mb-1"></i>
                                    <div class="fw-bold small text-dark">Kasir</div>
                                    <small class="text-muted" style="font-size: 0.7rem;">Kelola transaksi & struk</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- UMKM Profile Details (Conditional) -->
                    <div id="umkmFields" class="col-12 p-3 bg-light rounded-3 border">
                        <div class="fw-bold small text-dark mb-2"><i class="bi bi-building me-1 text-emerald"></i> Informasi Usaha / UMKM</div>
                        <div class="mb-2">
                            <label class="form-label small text-muted">Nama UMKM / Brand Usaha</label>
                            <input type="text" name="umkm_name" class="form-control @error('umkm_name') is-invalid @enderror" placeholder="Contoh: Kriya Kayu Jati Mandiri" value="{{ old('umkm_name') }}">
                            @error('umkm_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label small text-muted">Alamat Usaha</label>
                            <input type="text" name="umkm_address" class="form-control" placeholder="Jl. Melati No. 5, Sleman" value="{{ old('umkm_address') }}">
                        </div>
                        <div>
                            <label class="form-label small text-muted">Deskripsi Singkat Produk</label>
                            <textarea name="umkm_description" rows="2" class="form-control" placeholder="Produk kerajinan dan dekorasi kreatif lokal...">{{ old('umkm_description') }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Kata Sandi</label>
                        <input type="password" name="password" class="form-control bg-light @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control bg-light" placeholder="Ulangi kata sandi" required>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-emerald w-100 py-2 rounded-pill fw-semibold">
                            <i class="bi bi-person-plus-fill me-1"></i> Buat Akun KASIRKREATIF
                        </button>
                    </div>

                    <div class="col-12 text-center small text-muted">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-emerald fw-semibold text-decoration-none">Masuk di sini</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleUmkmFields() {
        const isUmkm = document.getElementById('roleUmkm').checked;
        const umkmBox = document.getElementById('umkmFields');
        const umkmLabel = document.getElementById('roleUmkmLabel');
        const kasirLabel = document.getElementById('roleKasirLabel');

        if (isUmkm) {
            umkmBox.style.display = 'block';
            umkmLabel.classList.add('border-emerald', 'bg-emerald-subtle');
            kasirLabel.classList.remove('border-emerald', 'bg-emerald-subtle');
        } else {
            umkmBox.style.display = 'none';
            kasirLabel.classList.add('border-emerald', 'bg-emerald-subtle');
            umkmLabel.classList.remove('border-emerald', 'bg-emerald-subtle');
        }
    }
    document.addEventListener('DOMContentLoaded', toggleUmkmFields);
</script>
@endpush
@endsection
