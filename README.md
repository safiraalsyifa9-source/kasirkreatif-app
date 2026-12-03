# kasirkreatif-app

# KASIRKREATIF – Platform Komunitas Kreatif & Sistem Kasir Digital UMKM

**KASIRKREATIF** adalah platform digital berbasis web yang menggabungkan ekosistem komunitas wirausaha kreatif dengan sistem kasir digital modern (*Point of Sale* / POS) untuk membantu pelaku UMKM mengelola katalog produk, transaksi penjualan, stok barang otomatis, laporan keuangan, dan kolaborasi bisnis.

---

## 1. Teknologi yang Digunakan
- **Framework:** Laravel 12 / Modern Architecture
- **Bahasa Pemrograman:** PHP 8.2+
- **Database:** MySQL (MariaDB XAMPP)
- **Database Management:** phpMyAdmin
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla ES6), Bootstrap 5.3, Bootstrap Icons
- **Template Engine:** Laravel Blade
- **Server Lokal:** XAMPP (Apache & MySQL) / PHP Built-in Server
- **Code Editor:** Visual Studio Code

---

## 2. Struktur Hak Akses (3 Role Pengguna)

| Peran (Role) | Akses Fitur Utama | Contoh Akun (Seeder) | Password |
|---|---|---|---|
| **Admin** | Kelola seluruh pengguna, kategori, seluruh produk UMKM, seluruh transaksi kasir, laporan penjualan global, dan komunitas kreatif. | `admin@kasirkreatif.id` | `password123` |
| **Kasir** | Akses kasir digital (POS), scan/pilih produk, hitung subtotal & kembalian, simpan transaksi ke MySQL, cetak struk pembayaran thermal, dan riwayat transaksi kasir. | `kasir@kasirkreatif.id` | `password123` |
| **Pemilik UMKM** | Kelola profil UMKM, tambah/edit produk miliknya, upload foto produk, pantau stok & restock, pantau penjualan produk miliknya, dan berpartisipasi di forum komunitas. | `budi@kriyabambu.id` | `password123` |

> *Catatan:* Semua akun contoh awal sudah disiapkan melalui Database Seeder, Anda dapat langsung masuk tanpa perlu mendaftar dari awal.

---

## 3. Fitur Utama Aplikasi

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

## 4. Struktur Database MySQL (`kasirkreatif`)

Aplikasi ini menggunakan 10 tabel yang saling terhubung dengan *foreign key* dan *indexing*:

```mermaid
erDiagram
    users ||--o{ umkms : "memiliki"
    users ||--o{ transactions : "melayani (kasir)"
    users ||--o{ stock_histories : "mencatat"
    users ||--o{ community_posts : "membuat"
    umkms ||--o{ products : "memproduksi"
    categories ||--o{ products : "mengelompokkan"
    customers ||--o{ transactions : "melakukan"
    transactions ||--|{ transaction_details : "memuat"
    products ||--|{ transaction_details : "dijual di"
    products ||--o{ stock_histories : "riwayat stok"
    communities ||--o{ community_posts : "menampung"
```

1. **`users`**: Data pengguna (id, name, email, password, role, phone, avatar, umkm_id, timestamps).
2. **`umkms`**: Data profil UMKM (id, user_id, name, owner_name, phone, address, description, logo, timestamps).
3. **`categories`**: Kategori produk kreatif (id, name, slug, description, timestamps).
4. **`products`**: Data produk (id, umkm_id, category_id, name, code, purchase_price, selling_price, stock, min_stock, description, image, timestamps).
5. **`customers`**: Data pelanggan (id, name, phone, email, address, timestamps).
6. **`transactions`**: Transaksi kasir (id, invoice_number, user_id, customer_id, total_amount, paid_amount, change_amount, payment_method, status, notes, timestamps).
7. **`transaction_details`**: Rincian item per transaksi (id, transaction_id, product_id, price, quantity, subtotal, timestamps).
8. **`stock_histories`**: Audit log perubahan stok (id, product_id, user_id, type, quantity, stock_before, stock_after, notes, timestamps).
9. **`communities`**: Informasi komunitas kreatif (id, name, description, banner_image, leader_name, contact_email, contact_phone, timestamps).
10. **`community_posts`**: Postingan forum ide dan kolaborasi (id, community_id, user_id, title, content, category, image, likes_count, timestamps).

---

## 5. Panduan Instalasi & Menjalankan Aplikasi di XAMPP

### Langkah 1: Buka XAMPP Control Panel
1. Buka aplikasi **XAMPP Control Panel** di komputer Windows Anda.
2. Klik tombol **Start** pada modul **Apache**.
3. Klik tombol **Start** pada modul **MySQL**.
4. Pastikan kedua modul berwarna hijau (*Running*).

---

### Langkah 2: Buat Database di phpMyAdmin
Ada dua cara mudah:

#### Opsi A: Menggunakan Menu phpMyAdmin (Web)
1. Buka browser dan buka alamat: `http://localhost/phpmyadmin`
2. Klik menu **Database** (atau **Basis Data**) di bagian atas.
3. Masukkan nama database: `kasirkreatif`
4. Pilih collation: `utf8mb4_unicode_ci` lalu klik tombol **Create** (Buat).
5. Klik tab **Import**, pilih file: `database/kasirkreatif.sql` yang ada di dalam proyek ini, lalu klik tombol **Import** (Kirim) di bagian bawah. Semua tabel dan data awal akan terisi otomatis!

#### Opsi B: Menggunakan Perintah Artisan Laravel
Setelah membuat database kosong bernama `kasirkreatif` di phpMyAdmin, buka terminal PowerShell dan jalankan:
```powershell
cd C:\Users\ASUS\.gemini\antigravity\scratch\kasirkreatif
C:\xampp\php\php.exe artisan migrate:fresh --seed
```
*(Atau cukup klik ganda file `MIGRATE_DATABASE.bat` di dalam folder proyek!)*

---

### Langkah 3: Jalankan Aplikasi Website
Anda dapat menjalankan website dengan salah satu cara berikut:

#### Cara 1: Menggunakan Artisan Server (Sangat Direkomendasikan)
Cukup klik ganda file **`JALANKAN_SERVER.bat`** di dalam folder proyek, atau jalankan perintah di PowerShell:
```powershell
cd C:\Users\ASUS\.gemini\antigravity\scratch\kasirkreatif
C:\xampp\php\php.exe artisan serve
```
Kemudian buka browser Anda di:
👉 **`http://127.0.0.1:8000`**

#### Cara 2: Menempatkan ke Folder `htdocs` XAMPP
Jika Anda ingin membukanya melalui web server Apache bawaan XAMPP di `http://localhost/kasirkreatif/public`:
1. Salin seluruh isi folder `C:\Users\ASUS\.gemini\antigravity\scratch\kasirkreatif` ke dalam folder `C:\xampp\htdocs\kasirkreatif`.
2. Buka browser di:
👉 **`http://localhost/kasirkreatif/public`**

---

## 6. Panduan Pengujian Fitur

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
   - Masuk menggunakan akun admin (`admin@kasirkreatif.id` / `password123`).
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
>>>>>>> 4e5e86512c52bad0a47ae75a2752a5e52cf0f062


