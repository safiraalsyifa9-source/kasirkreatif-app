@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->invoice_number)
@section('page_title', 'Detail Transaksi Penjualan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom">
            <!-- Header -->
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-light border rounded-pill">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <h6 class="fw-bold text-dark mb-0">Rincian Transaksi: {{ $transaction->invoice_number }}</h6>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('cashier.receipt', $transaction->id) }}" target="_blank" class="btn btn-sm btn-emerald rounded-pill px-3">
                        <i class="bi bi-printer me-1"></i> Cetak Struk
                    </a>
                </div>
            </div>

            <div class="card-body p-4">
                <!-- Info Grid -->
                <div class="row g-3 p-3 bg-light rounded-4 mb-4">
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.7rem;">Nomor Invoice</small>
                        <span class="fw-bold text-emerald fs-6">{{ $transaction->invoice_number }}</span>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.7rem;">Tanggal & Waktu</small>
                        <span class="fw-bold text-dark">{{ $transaction->created_at->format('d F Y, H:i') }} WIB</span>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.7rem;">Kasir Bertugas</small>
                        <span class="fw-bold text-dark">{{ $transaction->user?->name ?? 'Kasir' }}</span>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.7rem;">Pelanggan</small>
                        <span class="fw-bold text-dark">{{ $transaction->customer?->name ?? 'Pelanggan Umum (Walk-in)' }}</span>
                    </div>
                </div>

                <!-- Items Table -->
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-bag-check me-2 text-emerald"></i> Produk Yang Dibeli</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>UMKM Asal</th>
                                <th class="text-center">Kuantitas</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @foreach($transaction->details as $index => $detail)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $detail->product?->name }}</div>
                                    <small class="text-muted">Kode: {{ $detail->product?->code }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $detail->product?->umkm?->name ?? 'UMKM' }}</span>
                                </td>
                                <td class="text-center fw-bold">{{ $detail->quantity }}</td>
                                <td class="text-end">{{ $detail->formatted_price }}</td>
                                <td class="text-end fw-bold text-dark">{{ $detail->formatted_subtotal }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="5" class="text-end fw-bold">TOTAL PEMBAYARAN:</td>
                                <td class="text-end fw-extrabold text-emerald fs-5">{{ $transaction->formatted_total }}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end text-muted">Jumlah Uang Diterima:</td>
                                <td class="text-end fw-bold">{{ $transaction->formatted_paid }}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end text-muted">Uang Kembalian:</td>
                                <td class="text-end fw-bold text-success">{{ $transaction->formatted_change }}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end text-muted">Metode Pembayaran:</td>
                                <td class="text-end"><span class="badge bg-light text-dark border">{{ $transaction->payment_method }}</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($transaction->notes)
                <div class="p-3 bg-light rounded-3 border">
                    <small class="text-muted fw-bold d-block mb-1">Catatan Transaksi:</small>
                    <p class="mb-0 small text-dark">{{ $transaction->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
