@extends('layouts.app')

@section('title', 'Profil Pengguna')
@section('page_title', 'Profil Akun & Informasi Usaha')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-person-circle me-2 text-emerald"></i> Pengaturan Profil Pengguna</h6>
                <span class="badge bg-emerald-subtle text-emerald">{{ $user->role_label }}</span>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Foto & Identitas Utama -->
                    <div class="d-flex align-items-center gap-4 mb-4 pb-4 border-bottom">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border" width="90" height="90" style="object-fit: cover;">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                            <div class="text-muted small mb-2">{{ $user->email }}</div>
                            <input type="file" name="avatar" class="form-control form-control-sm" accept="image/*">
                            <small class="text-muted" style="font-size: 0.75rem;">Unggah avatar baru (Maks. 2MB)</small>
                        </div>
                    </div>

                    <!-- Informasi Akun -->
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person me-2 text-emerald"></i> Informasi Pribadi</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="081234567890">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Peran Akun</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->role_label }}" readonly>
                        </div>
                    </div>

                    <!-- Informasi UMKM (Khusus Pemilik UMKM) -->
                    @if($user->isPemilikUmkm())
                    <h6 class="fw-bold text-dark mb-3 pt-3 border-top" id="umkm"><i class="bi bi-shop me-2 text-emerald"></i> Informasi Usaha / Brand UMKM</h6>
                    <div class="row g-3 mb-4 p-3 bg-light rounded-4 border">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nama UMKM / Brand Kreatif <span class="text-danger">*</span></label>
                            <input type="text" name="umkm_name" class="form-control bg-white" value="{{ old('umkm_name', $user->umkm?->name) }}" placeholder="Nama Usaha Anda">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">No. Kontak Usaha</label>
                            <input type="text" name="umkm_phone" class="form-control bg-white" value="{{ old('umkm_phone', $user->umkm?->phone) }}" placeholder="Nomor telepon toko">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Alamat Lengkap Workshop / Usaha</label>
                            <input type="text" name="umkm_address" class="form-control bg-white" value="{{ old('umkm_address', $user->umkm?->address) }}" placeholder="Alamat fisik usaha...">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Deskripsi Produk & Usaha</label>
                            <textarea name="umkm_description" rows="2" class="form-control bg-white" placeholder="Jelaskan produk kerajinan, bahan baku, atau spesialisasi usaha Anda...">{{ old('umkm_description', $user->umkm?->description) }}</textarea>
                        </div>
                    </div>
                    @endif

                    <!-- Ganti Password Opsional -->
                    <h6 class="fw-bold text-dark mb-3 pt-3 border-top"><i class="bi bi-shield-lock me-2 text-emerald"></i> Ganti Kata Sandi (Kosongkan jika tidak ingin mengubah)</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-dark">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" placeholder="••••••••">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-dark">Kata Sandi Baru</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Minimal 6 karakter">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-dark">Ulangi Kata Sandi Baru</label>
                            <input type="password" name="new_password_confirmation" class="form-control" placeholder="Konfirmasi kata sandi">
                        </div>
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="pt-3 border-top d-flex justify-content-end">
                        <button type="submit" class="btn btn-emerald rounded-pill px-4">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Pembaruan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
