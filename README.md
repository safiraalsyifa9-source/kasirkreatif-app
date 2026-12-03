# kasirkreatif-app

# KASIRKREATIF – Platform Komunitas Kreatif & Sistem Kasir Digital UMKM

**KASIRKREATIF** adalah platform digital berbasis web yang menggabungkan ekosistem komunitas wirausaha kreatif dengan sistem kasir digital modern (*Point of Sale* / POS) untuk membantu pelaku UMKM mengelola katalog produk, transaksi penjualan, stok barang otomatis, laporan keuangan, dan kolaborasi bisnis.

## 1. Fitur Utama Aplikasi

### A. Autentikasi & Otorisasi
- Registrasi akun baru dengan pilihan peran (*Pemilik UMKM* atau *Kasir*).
- Form registrasi dinamis: jika memilih peran *Pemilik UMKM*, otomatis memunculkan kolom nama toko/UMKM, alamat, dan deskripsi produk.
- Login dengan fitur "Ingat Saya" dan tombol shortcut akun demo.
- Proteksi route berbasis role menggunakan Middleware Laravel (`role:admin,kasir,pemilik_umkm`).
- Fitur profil pengguna untuk mengganti nama, telepon, avatar, password, dan informasi UMKM.

### B. Dashboard Berbasis Peran
- **Dashboard Admin:** Ringkasan total pendapatan, total transaksi, total produk, total pelanggan, peringatan stok menipis, aktivitas penjualan terbaru, dan daftar produk paling laris terjual (*Top 5 Best Sellers*).
- **Dashboard Kasir:** Total pendapatan hari ini, jumlah transaksi hari ini, tombol cepat satu klik langsung ke Kasir Digital POS, riwayat transaksi terakhir kasir ini, dan pantauan stok menipis.
- **Dashboard Pemilik UMKM:** Ringkasan khusus untuk produk milik UMKM tersebut: jumlah produk terdaftar, total unit terjual, akumulasi pendapatan penjualan produk miliknya, dan riwayat transaksi pembeli.

### C. Manajemen Produk & Kategori
- CRUD Produk lengkap: Nama, Kode/SKU unik, Kategori, UMKM Pemilik, Harga Beli/Modal, Harga Jual, Stok Awal, Batas Minimal Stok (*Alert Warning*), Deskripsi, dan Upload Foto Produk.
- Upload foto produk otomatis tersimpan di `storage/app/public/products` dan dapat diakses melalui symlink `public/storage`.
- Filter produk berdasarkan kategori dan status persediaan stok (*Aman*, *Menipis*, atau *Habis*).
- CRUD Kategori produk (khusus Admin).

### D. Sistem Kasir Digital (POS)
- Tampilan kasir split-panel modern dan responsif:
  - **Panel Kiri:** Katalog produk visual dengan pencarian instan nama/SKU dan filter kategori produk. Klik kartu produk untuk langsung menambah ke keranjang belanja.
  - **Panel Kanan:** Keranjang transaksi realtime. Pengaturan jumlah item (+ / - / input langsung), validasi otomatis tidak boleh melebihi stok yang tersedia, subtotal otomatis, dan pilihan pelanggan (*Pelanggan Umum / Walk-in* atau pelanggan terdaftar).
- Multi-metode pembayaran: **Tunai**, **QRIS**, dan **Transfer Bank**.
- Tombol cepat nominal uang tunai (*Uang Pas*, *20k*, *50k*, *100k*, *200k*).
- Perhitungan uang kembalian otomatis secara realtime.
- Penyimpanan transaksi di database menggunakan `DB::transaction` untuk menjamin integritas data:
  1. Menyimpan data transaksi ke tabel `transactions`.
  2. Menyimpan rincian produk ke tabel `transaction_details`.
  3. Mengurangi stok produk di tabel `products`.
  4. Mencatat mutasi keluar ke tabel `stock_histories`.
- Cetak struk pembayaran format kasir/thermal siap cetak melalui tombol *Print* (`window.print()`).

### E. Manajemen Transaksi
- Menampilkan riwayat transaksi lengkap dengan filter rentang tanggal, kasir, dan metode pembayaran.
- Nomor invoice unik otomatis dengan format: `TRX-YYYYMMDD-XXXX`.
- Detail transaksi lengkap menampilkan rincian produk yang dibeli, harga satuan, kuantitas, subtotal, uang diterima, dan kembalian.
- Cetak ulang struk pembayaran kapan saja.

### F. Manajemen Stok
- Pemantauan stok produk realtime dengan indikator badge warna:
  - **Hijau:** Stok Aman (di atas batas minimal).
  - **Kuning:** Peringatan Stok Menipis (stok &le; batas minimum).
  - **Merah:** Stok Habis (stok = 0).
- Fitur penyesuaian stok (*Stock Adjustment / Restock*) langsung dari tabel melalui modal pop-up:
  - Masuk (Restock barang dari pengrajin/produsen).
  - Keluar (Barang rusak / kadaluarsa / retur).
  - Penyesuaian fisik (Opname stok).
- Riwayat mutasi stok (`stock_histories`) yang mencatat setiap penambahan, pengurangan, maupun penjualan kasir secara transparan.

### G. Laporan Penjualan & Laba Kotor
- Filter laporan penjualan: **Hari Ini (Harian)**, **Minggu Ini (Mingguan)**, **Bulan Ini (Bulanan)**, atau **Rentang Tanggal Khusus**.
- Perhitungan otomatis: Total Pendapatan (*Gross Sales*), Estimasi Laba Kotor (*Gross Profit = Harga Jual - Harga Beli*), Total Transaksi, dan Rata-rata Nominal per Transaksi.
- Daftar produk paling banyak terjual (*Top Selling Products*).
- Breakdown metode pembayaran (Tunai vs QRIS vs Transfer).
- Halaman cetak laporan resmi yang rapi dengan kop KASIRKREATIF dan kolom tanda tangan penanggung jawab.

### H. Komunitas Kreatif & Kolaborasi
- Halaman profil Komunitas Kreatif KASIRKREATIF (*KREATIF-HUB*).
- Direktori anggota UMKM mitra komunitas beserta etalase produknya.
- Forum berbagi ide kreatif & ajakan kolaborasi bisnis:
  - Kategori ide: *Kolaborasi*, *Kriya & Kerajinan*, *Fashion & Tekstil*, *Kuliner Kreatif*, *Desain Grafis*, dan *Tips Bisnis UMKM*.
  - Pembuatan postingan ide baru dilengkapi upload gambar pendukung.
  - Fitur apresiasi (*Like*) postingan karya.


---

## 2. Panduan Pengujian Fitur

1. **Uji Coba Halaman Depan (Landing Page):**
   - Buka `http://127.0.0.1:8000`
   - Amati hero section, statistik, katalog produk unggulan, dan showcase ide komunitas.

2. **Uji Coba Kasir Digital (POS):**
   - Masuk menggunakan akun kasir (`kasir@kasirkreatif.id` / `password123`).
   - Masuk ke menu **Kasir Digital (POS)**.
   - Ketik nama produk di kolom pencarian atau klik tab kategori.
   - Klik salah satu produk (misal: *Kotak Tisu Anyaman Bambu*). Produk otomatis masuk ke keranjang di sebelah kanan.
   - Klik tombol `+` untuk menambah kuantitas. Perhatikan subtotal dan total harga terhitung otomatis.
   - Pilih metode bayar **Tunai**, lalu klik tombol nominal preset (misal: `50k` atau `100k`).
   - Perhatikan display **Kembalian (Rp)** langsung terhitung secara realtime.
   - Klik tombol **Proses Transaksi & Cetak Struk**.
   - Halaman struk pembayaran bergaya thermal akan terbuka lengkap dengan tombol **Cetak Struk**.

3. **Uji Coba Pemantauan Stok & Restock:**
   - Masuk menggunakan akun admin (`safiraalsyifa@gmail.com` / `safira-08`).
   - Buka menu **Manajemen Stok**.
   - Amati produk yang stoknya di bawah batas minimal (memiliki tanda kuning/merah).
   - Klik tombol **Sesuaikan / Restock** pada salah satu produk.
   - Masukkan kuantitas (misal: +15 unit) dengan alasan "Pasokan baru pengrajin".
   - Klik simpan, lalu buka **Riwayat Mutasi Stok** untuk melihat pencatatan audit log mutasi.

4. **Uji Coba Laporan Penjualan:**
   - Buka menu **Laporan Penjualan**.
   - Ubah filter periode antara *Hari Ini*, *Minggu Ini*, atau *Bulan Ini*.
   - Periksa ringkasan laba kotor, produk paling laris terjual, dan tabel rincian transaksi.
   - Klik tombol **Cetak Laporan** untuk melihat pratinjau cetak resmi dengan kop surat.

5. **Uji Coba Komunitas Kreatif:**
   - Buka menu **Komunitas Kreatif**.
   - Klik tombol **Bagikan Ide Kolaborasi**.
   - Masukkan judul, pilih kategori, ketik pesan ajakan kerja sama, lalu klik simpan.
   - Postingan Anda akan langsung muncul di beranda forum komunitas dan anggota lain dapat memberikan apresiasi *Like*.
=======
# kasirkreatif-app
Platform Komunitas Kreatif dan Kasir Digital UMKM



