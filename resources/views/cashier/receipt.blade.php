@extends('layouts.app')

@section('title', 'Struk Pembayaran #' . $transaction->invoice_number)
@section('page_title', 'Struk Pembayaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <!-- Action Buttons (Hidden on Print) -->
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="{{ route('cashier.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left"></i> Kasir Baru
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-light border rounded-pill">
                    <i class="bi bi-receipt"></i> Riwayat
                </a>
                <button type="button" class="btn btn-sm btn-emerald rounded-pill px-3" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak Struk
                </button>
            </div>
        </div>

        <!-- Thermal Receipt Container -->
        <div class="card card-custom p-4 printable-receipt shadow-sm" style="max-width: 420px; margin: 0 auto; background: #ffffff;">
            <!-- Receipt Header -->
            <div class="text-center pb-3 border-bottom border-dashed">
                <div class="d-flex justify-content-center align-items-center gap-2 mb-1">
                    <i class="bi bi-shop-window text-emerald fs-4"></i>
                    <h5 class="fw-extrabold text-dark mb-0">KASIRKREATIF</h5>
                </div>
                <small class="text-muted d-block font-monospace">Pusat Kreatif & Produk UMKM Lokal</small>
                <small class="text-muted d-block" style="font-size: 0.75rem;">Jl. Kreatif Nusantara No. 10 | Telp: 0812-3456-7890</small>
            </div>

            <!-- Receipt Meta -->
            <div class="py-2 border-bottom border-dashed small font-monospace">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">No. Struk:</span>
                    <span class="fw-bold">{{ $transaction->invoice_number }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Tanggal:</span>
                    <span>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Kasir:</span>
                    <span>{{ $transaction->user?->name ?? 'Kasir' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Pelanggan:</span>
                    <span>{{ $transaction->customer?->name ?? 'Pelanggan Umum' }}</span>
                </div>
            </div>

            <!-- Items List -->
            <div class="py-2 border-bottom border-dashed small font-monospace">
                @foreach($transaction->details as $item)
                <div class="mb-2">
                    <div class="fw-bold text-dark text-truncate">{{ $item->product?->name }}</div>
                    <div class="d-flex justify-content-between text-muted" style="font-size: 0.8rem;">
                        <span>{{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}</span>
                        <span class="text-dark fw-semibold">{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Payment Summary -->
            <div class="py-2 border-bottom border-dashed small font-monospace">
                <div class="d-flex justify-content-between fw-bold fs-6 my-1">
                    <span>TOTAL:</span>
                    <span class="text-dark">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between text-muted">
                    <span>Metode Bayar:</span>
                    <span class="badge bg-light text-dark border">{{ $transaction->payment_method }}</span>
                </div>
                <div class="d-flex justify-content-between text-muted">
                    <span>Bayar (Diterima):</span>
                    <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between text-muted">
                    <span>Kembalian:</span>
                    <span class="fw-bold text-dark">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Receipt Footer -->
            <div class="text-center pt-3 small text-muted font-monospace" style="font-size: 0.75rem;">
                <p class="mb-1">Terima kasih telah berbelanja & mendukung kemandirian produk UMKM lokal!</p>
                <p class="mb-0 text-muted">-- KASIRKREATIF DIGITAL --</p>
            </div>
        </div>
    </div>
</div>
@endsection
