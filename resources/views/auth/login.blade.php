@extends('layouts.auth')

@section('title', 'Masuk ke KASIRKREATIF')

@section('content')
<div class="auth-card">
    <div class="row g-0">
        <!-- Brand Info Sidebar -->
        <div class="col-lg-5 p-4 p-md-5 d-none d-lg-flex flex-column justify-content-between text-white" style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%);">
            <div>
                <a href="{{ route('landing') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 fw-bold fs-4 mb-4">
                    <i class="bi bi-shop-window fs-2"></i>
                    <span>KASIRKREATIF</span>
                </a>
                <h3 class="fw-bold mb-3">Platform Kasir & Komunitas Kreatif</h3>
                <p class="text-white-50 small mb-4">
                    Kelola produk UMKM, lakukan transaksi kasir secara digital, catat stok otomatis, dan jalin kolaborasi bisnis dalam satu sistem terpadu.
                </p>
            </div>

            <!-- Quick Demo Credentials Card -->
            <div class="bg-black bg-opacity-25 p-3 rounded-4">
                <div class="fw-bold small text-white mb-2"><i class="bi bi-key-fill text-warning me-1"></i> Akun Uji Coba Cepat:</div>
                <div class="small text-white-50 mb-1"><strong>Kasir:</strong> safiralsyifa9@gmail.com</div>
                <div class="small text-white-50 mb-2"><strong>UMKM:</strong> nufus7568@gmail.com</div>
                <div class="badge bg-white text-dark small">Password kasir: safira-08</div>
                <div class="badge bg-white text-dark small">Password Admin: nufus-00</div>
            </div>

            <div class="small text-white-50 mt-4">
                &copy; {{ date('Y') }} KASIRKREATIF UMKM
            </div>
        </div>

        <!-- Form Login -->
        <div class="col-lg-7 p-4 p-md-5 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Selamat Datang!</h3>
                    <p class="text-muted small mb-0">Silakan masukkan akun Anda untuk melanjutkan.</p>
                </div>
                <a href="{{ route('landing') }}" class="btn btn-sm btn-light rounded-circle p-2 text-muted" title="Kembali ke Beranda">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 small" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 small" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" name="email" id="emailInput" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label small fw-semibold text-dark">Kata Sandi</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
                    <label class="form-check-label small text-muted" for="rememberMe">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn btn-emerald w-100 py-2 rounded-pill fw-semibold mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                </button>

                

                <div class="text-center small text-muted">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-emerald fw-semibold text-decoration-none">Daftar Akun Baru</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function fillLogin(email) {
        document.getElementById('emailInput').value = email;
        document.getElementById('passwordInput').value = 'password123';
    }
</script>
@endpush
@endsection
