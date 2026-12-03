@extends('layouts.app')

@section('title', 'Komunitas Kreatif')
@section('page_title', 'Komunitas Kreatif & Kolaborasi UMKM')

@section('content')
<!-- Community Header Hero -->
<div class="card card-custom p-4 mb-4 text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%);">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge bg-white text-emerald fw-bold px-3 py-1 rounded-pill mb-2">
                <i class="bi bi-people-fill me-1"></i> Ekosistem Komunitas Kreatif
            </span>
            <h3 class="fw-bold mb-2">{{ $community->name }}</h3>
            <p class="text-white-50 mb-3">
                {{ $community->description }}
            </p>
            <div class="d-flex flex-wrap gap-3 small text-white-50">
                <span><i class="bi bi-person-badge me-1"></i> Ketua: <strong>{{ $community->leader_name }}</strong></span>
                <span><i class="bi bi-envelope me-1"></i> {{ $community->contact_email }}</span>
                <span><i class="bi bi-whatsapp me-1"></i> {{ $community->contact_phone }}</span>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end">
            <button type="button" class="btn btn-light text-emerald btn-lg fw-bold px-4 rounded-pill shadow" data-bs-toggle="modal" data-bs-target="#newPostModal">
                <i class="bi bi-lightbulb-fill me-1"></i> Bagikan Ide Kolaborasi
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Feed Postingan & Ide Kreatif -->
    <div class="col-lg-8">
        <!-- Filter Kategori & Pencarian Ide -->
        <div class="card card-custom mb-4">
            <div class="card-body p-3">
                <form action="{{ route('community.index') }}" method="GET" class="d-flex flex-column gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari ide, topik karya, atau ajakan kolaborasi..." value="{{ request('search') }}">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    </div>
                    <div class="d-flex gap-1 overflow-x-auto pt-1" style="white-space: nowrap;">
                        @foreach($categories as $cat)
                        <a href="{{ route('community.index', array_merge(request()->query(), ['category' => $cat])) }}" class="btn btn-sm {{ (request('category') == $cat || (!request('category') && $cat == 'Semua')) ? 'btn-emerald active' : 'btn-light border text-muted' }} rounded-pill">
                            {{ $cat }}
                        </a>
                        @endforeach
                    </div>
                </form>
            </div>
        </div>

        <!-- Feed List Postingan -->
        <div class="d-flex flex-column gap-3">
            @forelse($posts as $post)
            <div class="card card-custom p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $post->user?->avatar_url }}" alt="{{ $post->user?->name }}" class="rounded-circle" width="46" height="46" style="object-fit: cover;">
                        <div>
                            <div class="fw-bold text-dark fs-6">{{ $post->user?->name }}</div>
                            <div class="text-muted small">
                                <span class="badge bg-emerald-subtle text-emerald me-1">{{ $post->user?->role_label }}</span>
                                @if($post->user?->umkm)
                                <i class="bi bi-shop me-1"></i> {{ $post->user->umkm->name }}
                                @endif
                            </div>
                        </div>
                    </div>
                    <span class="badge bg-light text-muted border">{{ $post->category }}</span>
                </div>

                <h5 class="fw-bold text-dark mb-2">{{ $post->title }}</h5>
                <p class="text-secondary small mb-3" style="line-height: 1.6; white-space: pre-line;">{{ $post->content }}</p>

                @if($post->image_url)
                <div class="mb-3 rounded-4 overflow-hidden border">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="img-fluid w-100" style="max-height: 380px; object-fit: cover;">
                </div>
                @endif

                <div class="d-flex justify-content-between align-items-center pt-3 border-top text-muted small">
                    <span><i class="bi bi-clock me-1"></i> Dipublikasikan {{ $post->created_at->diffForHumans() }}</span>
                    <form action="{{ route('community.likePost', $post->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light border rounded-pill px-3 text-danger">
                            <i class="bi bi-heart-fill me-1"></i> {{ $post->likes_count }} Suka
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="card card-custom p-5 text-center text-muted">
                <i class="bi bi-chat-heart fs-1 text-muted d-block mb-2"></i>
                Belum ada postingan dalam kategori ini. Jadilah yang pertama membagikan ide kreatif!
            </div>
            @endforelse

            @if($posts->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>

    <!-- Kolom Kanan: Direktori Anggota UMKM Mitra -->
    <div class="col-lg-4">
        <div class="card card-custom mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-shop me-2 text-emerald"></i> Anggota UMKM Komunitas</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    @forelse($members as $m)
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="{{ $m->logo_url }}" alt="{{ $m->name }}" class="rounded-circle" width="36" height="36">
                            <div class="flex-grow-1 text-truncate">
                                <div class="fw-bold small text-dark text-truncate">{{ $m->name }}</div>
                                <small class="text-muted">{{ $m->owner_name }}</small>
                            </div>
                        </div>
                        <p class="text-muted small mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.75rem;">
                            {{ $m->description ?? 'Mitra UMKM kreatif berdedikasi.' }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="badge bg-white text-muted border">{{ $m->products_count }} Produk</span>
                            <small class="text-emerald fw-semibold"><i class="bi bi-geo-alt"></i> {{ Str::limit($m->address ?? 'Indonesia', 20) }}</small>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted small text-center mb-0">Belum ada data anggota.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Banner Ajakan Kolaborasi -->
        <div class="card card-custom p-4 text-center border-0" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);">
            <i class="bi bi-puzzle-fill fs-2 text-emerald mb-2"></i>
            <h6 class="fw-bold text-dark">Ingin Berkolaborasi?</h6>
            <p class="text-muted small mb-3">Punya ide produk gabungan, kemasan bersama, atau bazaar komunitas? Bagikan di forum sekarang.</p>
            <button type="button" class="btn btn-emerald btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#newPostModal">
                Tulis Postingan Baru
            </button>
        </div>
    </div>
</div>

<!-- Modal Tambah Postingan Baru -->
<div class="modal fade" id="newPostModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold"><i class="bi bi-lightbulb-fill text-warning me-2"></i> Bagikan Ide Kreatif / Ajakan Kolaborasi</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('community.storePost') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Judul Ide / Topik Kolaborasi <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Kolaborasi Pengadaan Bahan Baku Bambu Berkualitas" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Kategori Bidang Kreatif <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            <option value="Kolaborasi">Ajakan Kolaborasi Usaha</option>
                            <option value="Kriya & Kerajinan">Kriya & Kerajinan Tangan</option>
                            <option value="Fashion & Tekstil">Fashion & Busana Lokal</option>
                            <option value="Kuliner Kreatif">Kuliner & Minuman Herbal</option>
                            <option value="Desain Grafis & Media">Desain Grafis, Foto, & Media</option>
                            <option value="Tips Bisnis UMKM">Tips Bisnis, Stok & Kasir</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Uraian Ide / Ajakan <span class="text-danger">*</span></label>
                        <textarea name="content" rows="4" class="form-control" placeholder="Jelaskan secara detail ide yang ingin didiskusikan, peluang sinergi antar anggota, atau bantuan yang dibutuhkan..." required></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-dark">Foto Pendukung (Opsional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted" style="font-size: 0.75rem;">Maksimal 2MB (JPG, PNG, WEBP).</small>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-emerald rounded-pill px-4">
                        <i class="bi bi-send-fill me-1"></i> Publikasikan ke Komunitas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
