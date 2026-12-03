<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan KASIRKREATIF ({{ $startDate->format('d-m-Y') }} s/d {{ $endDate->format('d-m-Y') }})</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1e293b;
            background: #ffffff;
            padding: 20px;
        }
        .report-header {
            border-bottom: 2px solid #059669;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Top Action Toolbar -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded no-print border">
        <div>
            <strong>Mode Cetak Laporan Penjualan</strong>
            <div class="small text-muted">Gunakan tombol cetak atau kombinasi Ctrl+P / Cmd+P</div>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-success px-4 rounded-pill">
                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary rounded-pill">
                Tutup
            </button>
        </div>
    </div>

    <!-- Official Report Header -->
    <div class="report-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-0 text-success" style="color: #059669 !important;">KASIRKREATIF</h2>
            <div class="fw-semibold">Platform Komunitas Kreatif & Sistem Informasi Kasir Digital UMKM</div>
            <div class="small text-muted">Jl. Kreatif Nusantara No. 10 | Telp: 0812-3456-7890 | Website: kasirkreatif.id</div>
        </div>
        <div class="text-end">
            <h5 class="fw-bold mb-1">LAPORAN PENJUALAN</h5>
            <div class="small text-muted">Periode: {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}</div>
            <div class="small text-muted">Dicetak pada: {{ date('d/m/Y H:i') }} WIB</div>
        </div>
    </div>

    <!-- Summary Box -->
    <div class="row g-3 mb-4">
        <div class="col-3">
            <div class="p-3 border rounded">
                <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.75rem;">Total Pendapatan</small>
                <h5 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h5>
            </div>
        </div>
        <div class="col-3">
            <div class="p-3 border rounded">
                <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.75rem;">Total Laba Kotor</small>
                <h5 class="fw-bold mb-0 text-success">Rp {{ number_format($totalGrossProfit, 0, ',', '.') }}</h5>
            </div>
        </div>
        <div class="col-3">
            <div class="p-3 border rounded">
                <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.75rem;">Total Transaksi</small>
                <h5 class="fw-bold mb-0">{{ number_format($totalTransactions) }} Transaksi</h5>
            </div>
        </div>
        <div class="col-3">
            <div class="p-3 border rounded">
                <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.75rem;">Petugas Pencetak</small>
                <h5 class="fw-bold mb-0 text-truncate">{{ $user->name }}</h5>
            </div>
        </div>
    </div>

    <!-- Rincian Produk Terjual -->
    <h6 class="fw-bold mb-2">1. Rincian Penjualan Berdasarkan Produk</h6>
    <table class="table table-bordered table-sm small align-middle mb-4">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th class="text-center">Kuantitas Terjual</th>
                <th class="text-end">Total Penjualan (Rp)</th>
                <th class="text-end">Estimasi Laba Kotor (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productSales as $idx => $ps)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="font-monospace">{{ $ps->code }}</td>
                <td class="fw-bold">{{ $ps->name }}</td>
                <td class="text-center">{{ $ps->total_qty }} unit</td>
                <td class="text-end">{{ number_format($ps->total_sales, 0, ',', '.') }}</td>
                <td class="text-end text-success fw-bold">{{ number_format($ps->gross_profit, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-3 text-muted">Tidak ada penjualan produk pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot class="table-light fw-bold">
            <tr>
                <td colspan="4" class="text-end">TOTAL KESELURUHAN:</td>
                <td class="text-end">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                <td class="text-end text-success">Rp {{ number_format($totalGrossProfit, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <!-- Rincian Transaksi -->
    <h6 class="fw-bold mb-2">2. Riwayat Transaksi Pada Periode Ini</h6>
    <table class="table table-bordered table-sm small align-middle mb-4">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>No. Invoice</th>
                <th>Waktu Transaksi</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th class="text-end">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $idx => $t)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="fw-bold font-monospace">{{ $t->invoice_number }}</td>
                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $t->user?->name ?? 'Kasir' }}</td>
                <td>{{ $t->customer?->name ?? 'Pelanggan Umum' }}</td>
                <td>{{ $t->payment_method }}</td>
                <td class="text-end fw-bold">{{ number_format($t->total_amount, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-3 text-muted">Tidak ada transaksi tercatat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Block -->
    <div class="row mt-5 pt-4">
        <div class="col-6 text-center">
            <div class="small text-muted mb-5">Mengetahui, Pengelola Komunitas Kreatif</div>
            <div class="fw-bold text-decoration-underline">( Safira Al Syifa )</div>
            <small class="text-muted">Koordinator KASIRKREATIF Hub</small>
        </div>
        <div class="col-6 text-center">
            <div class="small text-muted mb-5">Dibuat Oleh, Petugas Penanggung Jawab</div>
            <div class="fw-bold text-decoration-underline">( {{ $user->name }} )</div>
            <small class="text-muted">{{ $user->role_label }}</small>
        </div>
    </div>
</body>
</html>
