<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Community;
use App\Models\CommunityPost;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Utama
        $admin = User::create([
            'name' => 'Administrator KasirKreatif',
            'email' => 'admin@kasirkreatif.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // 2. Akun Kasir
        $kasir = User::create([
            'name' => 'Rian Kasir Ramah',
            'email' => 'kasir@kasirkreatif.id',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
            'phone' => '081298765432',
        ]);

        // 3. Akun Pemilik UMKM 1
        $userUmkm1 = User::create([
            'name' => 'Budi Hartono',
            'email' => 'budi@kriyabambu.id',
            'password' => Hash::make('password123'),
            'role' => 'pemilik_umkm',
            'phone' => '081311223344',
        ]);

        // 4. Akun Pemilik UMKM 2
        $userUmkm2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@batikkita.id',
            'password' => Hash::make('password123'),
            'role' => 'pemilik_umkm',
            'phone' => '081355667788',
        ]);

        // 5. Akun Pemilik UMKM 3
        $userUmkm3 = User::create([
            'name' => 'Dian Pratama',
            'email' => 'dian@kulinerkreatif.id',
            'password' => Hash::make('password123'),
            'role' => 'pemilik_umkm',
            'phone' => '081399887766',
        ]);

        // 6. Data UMKM
        $umkm1 = Umkm::create([
            'user_id' => $userUmkm1->id,
            'name' => 'Kriya Bambu Nusantara',
            'owner_name' => 'Budi Hartono',
            'phone' => '081311223344',
            'address' => 'Jl. Pengrajin No. 12, Sleman, DI Yogyakarta',
            'description' => 'Kerajinan anyaman bambu premium, wadah multifungsi, dan dekorasi interior ramah lingkungan.',
        ]);
        $userUmkm1->update(['umkm_id' => $umkm1->id]);

        $umkm2 = Umkm::create([
            'user_id' => $userUmkm2->id,
            'name' => 'Batik Canting Modern',
            'owner_name' => 'Siti Aminah',
            'phone' => '081355667788',
            'address' => 'Jl. Tirtonadi No. 45, Solo, Jawa Tengah',
            'description' => 'Busana dan kain batik cap kontemporer dengan pewarna alam bernuansa modern.',
        ]);
        $userUmkm2->update(['umkm_id' => $umkm2->id]);

        $umkm3 = Umkm::create([
            'user_id' => $userUmkm3->id,
            'name' => 'Dapur Rasa Kreatif',
            'owner_name' => 'Dian Pratama',
            'phone' => '081399887766',
            'address' => 'Jl. Sukajadi No. 88, Bandung, Jawa Barat',
            'description' => 'Camilan sehat berbahan pangan lokal, kopi artisan nusantara, dan selai buah alami.',
        ]);
        $userUmkm3->update(['umkm_id' => $umkm3->id]);

        // 7. Kategori Produk
        $categories = [
            ['name' => 'Kriya & Kerajinan', 'slug' => 'kriya-kerajinan', 'description' => 'Produk anyaman, kayu, gerabah, dan kerajinan tangan.'],
            ['name' => 'Fashion & Tekstil', 'slug' => 'fashion-tekstil', 'description' => 'Pakaian etnik, batik kontemporer, scarf, dan tas kanvas.'],
            ['name' => 'Kuliner Kreatif', 'slug' => 'kuliner-kreatif', 'description' => 'Makanan ringan, camilan sehat, kopi, dan minuman rempah.'],
            ['name' => 'Dekorasi & Aksesoris', 'slug' => 'dekorasi-aksesoris', 'description' => 'Hiasan meja, gantungan kunci etnik, lilin aromaterapi.'],
            ['name' => 'Seni & Ilustrasi', 'slug' => 'seni-ilustrasi', 'description' => 'Art print, postcard, stiker kreatif, dan merchandise seni.'],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $created = Category::create($cat);
            $catMap[$created->slug] = $created->id;
        }

        // 8. Data Pelanggan
        $custWalkIn = Customer::create([
            'name' => 'Pelanggan Umum (Walk-in)',
            'phone' => '-',
            'email' => null,
            'address' => 'Di Tempat',
        ]);

        $cust1 = Customer::create([
            'name' => 'Rina Wijaya',
            'phone' => '081211112222',
            'email' => 'rina.wijaya@gmail.com',
            'address' => 'Jl. Cempaka Putih No. 10, Jakarta Pusat',
        ]);

        $cust2 = Customer::create([
            'name' => 'Hendra Gunawan',
            'phone' => '081233334444',
            'email' => 'hendra.g@yahoo.com',
            'address' => 'Jl. Gejayan No. 25, Yogyakarta',
        ]);

        $cust3 = Customer::create([
            'name' => 'Maya Safitri',
            'phone' => '081255556666',
            'email' => 'maya.safitri@gmail.com',
            'address' => 'Jl. Dago Asri No. 7, Bandung',
        ]);

        // 9. Produk-Produk UMKM
        $productsData = [
            // Kriya Bambu
            [
                'umkm_id' => $umkm1->id,
                'category_id' => $catMap['kriya-kerajinan'],
                'name' => 'Kotak Tisu Anyaman Bambu Natural',
                'code' => 'KBY-001',
                'purchase_price' => 25000,
                'selling_price' => 45000,
                'stock' => 25,
                'min_stock' => 5,
                'description' => 'Wadah tisu anyaman bambu halus dengan vernis water-based natural ramah lingkungan.',
            ],
            [
                'umkm_id' => $umkm1->id,
                'category_id' => $catMap['kriya-kerajinan'],
                'name' => 'Tumbler Bambu Stainless 500ml',
                'code' => 'KBY-002',
                'purchase_price' => 55000,
                'selling_price' => 95000,
                'stock' => 14,
                'min_stock' => 5,
                'description' => 'Botol minum insulasi stainless steel dilapisi serat bambu estetik berukir.',
            ],
            [
                'umkm_id' => $umkm1->id,
                'category_id' => $catMap['dekorasi-aksesoris'],
                'name' => 'Lampu Meja Siluet Bambu',
                'code' => 'KBY-003',
                'purchase_price' => 70000,
                'selling_price' => 135000,
                'stock' => 3, // Peringatan Stok Menipis (< min_stock 5)
                'min_stock' => 5,
                'description' => 'Lampu tidur meja dengan pola cahaya hangat menenangkan.',
            ],
            // Batik Canting Modern
            [
                'umkm_id' => $umkm2->id,
                'category_id' => $catMap['fashion-tekstil'],
                'name' => 'Kemeja Batik Katun Prisima Modern',
                'code' => 'BTK-001',
                'purchase_price' => 90000,
                'selling_price' => 175000,
                'stock' => 18,
                'min_stock' => 5,
                'description' => 'Kemeja pria batik motif parang kontemporer bahan katun prisima adem.',
            ],
            [
                'umkm_id' => $umkm2->id,
                'category_id' => $catMap['fashion-tekstil'],
                'name' => 'Outer Kimono Batik Cap Indigo',
                'code' => 'BTK-002',
                'purchase_price' => 110000,
                'selling_price' => 210000,
                'stock' => 8,
                'min_stock' => 5,
                'description' => 'Outer casual model kimono dengan warna pewarna alam daun nila (indigo).',
            ],
            [
                'umkm_id' => $umkm2->id,
                'category_id' => $catMap['fashion-tekstil'],
                'name' => 'Tote Bag Kanvas Kombinasi Batik',
                'code' => 'BTK-003',
                'purchase_price' => 35000,
                'selling_price' => 65000,
                'stock' => 2, // Peringatan Stok Menipis (< min_stock 5)
                'min_stock' => 5,
                'description' => 'Tas jinjing multifungsi bahan kanvas tebal dengan aksen saku batik.',
            ],
            // Dapur Rasa Kreatif
            [
                'umkm_id' => $umkm3->id,
                'category_id' => $catMap['kuliner-kreatif'],
                'name' => 'Kopi Arabika Java Preanger 200gr',
                'code' => 'KUL-001',
                'purchase_price' => 38000,
                'selling_price' => 65000,
                'stock' => 30,
                'min_stock' => 6,
                'description' => 'Biji kopi sangrai specialty dengan notes floral & karamel manis.',
            ],
            [
                'umkm_id' => $umkm3->id,
                'category_id' => $catMap['kuliner-kreatif'],
                'name' => 'Keripik Tempe Renyah Daun Jeruk',
                'code' => 'KUL-002',
                'purchase_price' => 12000,
                'selling_price' => 22000,
                'stock' => 45,
                'min_stock' => 10,
                'description' => 'Camilan tempe kedelai lokal renyah dengan bumbu rempah daun jeruk segar.',
            ],
            [
                'umkm_id' => $umkm3->id,
                'category_id' => $catMap['kuliner-kreatif'],
                'name' => 'Selai Buah Stroberi Organik 250gr',
                'code' => 'KUL-003',
                'purchase_price' => 20000,
                'selling_price' => 38000,
                'stock' => 1, // Peringatan Stok Menipis!
                'min_stock' => 5,
                'description' => 'Selai buah segar Ciwidey tanpa pengawet sintetis dan rendah gula.',
            ],
            // Seni & Ilustrasi
            [
                'umkm_id' => $umkm1->id,
                'category_id' => $catMap['seni-ilustrasi'],
                'name' => 'Set Postcard Seri Flora Nusantara',
                'code' => 'ART-001',
                'purchase_price' => 8000,
                'selling_price' => 18000,
                'stock' => 50,
                'min_stock' => 10,
                'description' => 'Paket isi 5 kartu pos ilustrasi botani nusantara cetak kertas daur ulang.',
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $pData) {
            $prod = Product::create($pData);
            $createdProducts[] = $prod;

            // Catat stok awal ke stock_histories
            StockHistory::create([
                'product_id' => $prod->id,
                'user_id' => $admin->id,
                'type' => 'masuk',
                'quantity' => $prod->stock,
                'stock_before' => 0,
                'stock_after' => $prod->stock,
                'notes' => 'Pencatatan persediaan awal produk',
            ]);
        }

        // 10. Data Komunitas Kreatif
        $community = Community::create([
            'name' => 'Keluarga Kreatif UMKM Mandiri (KREATIF-HUB)',
            'description' => 'Komunitas kolaboratif bagi pengrajin kriya, desainer, pelaku fashion etnik, dan inovator kuliner lokal Indonesia untuk berbagi ilmu, riset pasar bersama, dan memperluas pemasaran produk UMKM.',
            'leader_name' => 'Budi Hartono',
            'contact_email' => 'halo@kasirkreatif.id',
            'contact_phone' => '081234567890',
        ]);

        // 11. Postingan Komunitas (Berbagi Ide & Kolaborasi)
        CommunityPost::create([
            'community_id' => $community->id,
            'user_id' => $userUmkm1->id,
            'title' => 'Ajakan Kolaborasi: Kemasan Anyaman Bambu untuk Produk Hampers Lebaran & Natal',
            'content' => 'Halo rekan-rekan UMKM KASIRKREATIF! Menjelang musim perayaan akhir tahun dan persiapan hari raya mendatang, Kriya Bambu Nusantara membuka kolaborasi bagi kawan-kawan produsen kuliner (kopi, kue kering, selai) dan kerajinan untuk membuat paket hampers bersama dengan wadah ramah lingkungan. Mari bersinergi agar nilai jual produk kita naik bersama!',
            'category' => 'Kolaborasi',
            'likes_count' => 16,
        ]);

        CommunityPost::create([
            'community_id' => $community->id,
            'user_id' => $userUmkm2->id,
            'title' => 'Eksplorasi Pewarna Alam: Mengurangi Jejak Karbon dalam Industri Fashion Kreatif',
            'content' => 'Kemarin kami berhasil menyelesaikan uji coba pewarnaan kain batik menggunakan limbah kulit buah jengkol dan sabut kelapa yang menghasilkan gradasi warna bumi (earth tone) yang sangat hangat. Kami senang sekali jika ada kawan desainer yang ingin bertukar ide atau mencoba aplikasi motif bersama.',
            'category' => 'Fashion & Tekstil',
            'likes_count' => 24,
        ]);

        CommunityPost::create([
            'community_id' => $community->id,
            'user_id' => $userUmkm3->id,
            'title' => 'Tips Memilih Biji Kopi Lokal yang Cocok untuk Teman Bekerja Kreatif',
            'content' => 'Untuk teman-teman pengrajin dan desainer yang sering bekerja malam hari, memilih roasting profile kopi medium-to-dark dengan kadar asam rendah sangat membantu menjaga lambung tetap nyaman tanpa kehilangan fokus dan inspirasi. Kunjungi booth kami ya untuk seduh gratis!',
            'category' => 'Kuliner Kreatif',
            'likes_count' => 19,
        ]);

        CommunityPost::create([
            'community_id' => $community->id,
            'user_id' => $admin->id,
            'title' => 'Jadwal Meetup Bulanan: Optimasi Arus Kas & Pengelolaan Stok Digital KasirKreatif',
            'content' => 'Salam kreatif! Minggu depan kita akan mengadakan sesi sharing santai seputar membaca laporan laba kotor, memantau perputaran stok barang, dan pemanfaatan sistem kasir digital agar pembukuan tidak lagi selisih. Tempat: Creative Lounge Lt. 2. Jangan lupa hadir!',
            'category' => 'Kolaborasi',
            'likes_count' => 31,
        ]);

        // 12. Sampel Transaksi Penjualan Awal (untuk dashboard & laporan)
        // Transaksi 1
        $t1 = Transaction::create([
            'invoice_number' => 'TRX-' . date('Ymd') . '-0001',
            'user_id' => $kasir->id,
            'customer_id' => $cust1->id,
            'total_amount' => 140000,
            'paid_amount' => 150000,
            'change_amount' => 10000,
            'payment_method' => 'Tunai',
            'status' => 'Selesai',
            'notes' => 'Pembelian di kasir toko kreatif',
            'created_at' => now()->subHours(5),
            'updated_at' => now()->subHours(5),
        ]);

        TransactionDetail::create([
            'transaction_id' => $t1->id,
            'product_id' => $createdProducts[0]->id, // Kotak Tisu Anyaman 45k x 1
            'price' => 45000,
            'quantity' => 1,
            'subtotal' => 45000,
            'created_at' => now()->subHours(5),
            'updated_at' => now()->subHours(5),
        ]);

        TransactionDetail::create([
            'transaction_id' => $t1->id,
            'product_id' => $createdProducts[1]->id, // Tumbler Bambu 95k x 1
            'price' => 95000,
            'quantity' => 1,
            'subtotal' => 95000,
            'created_at' => now()->subHours(5),
            'updated_at' => now()->subHours(5),
        ]);

        // Transaksi 2
        $t2 = Transaction::create([
            'invoice_number' => 'TRX-' . date('Ymd') . '-0002',
            'user_id' => $kasir->id,
            'customer_id' => $cust2->id,
            'total_amount' => 240000,
            'paid_amount' => 240000,
            'change_amount' => 0,
            'payment_method' => 'QRIS',
            'status' => 'Selesai',
            'notes' => 'Pembayaran via QRIS Dinamis',
            'created_at' => now()->subHours(3),
            'updated_at' => now()->subHours(3),
        ]);

        TransactionDetail::create([
            'transaction_id' => $t2->id,
            'product_id' => $createdProducts[3]->id, // Kemeja Batik 175k x 1
            'price' => 175000,
            'quantity' => 1,
            'subtotal' => 175000,
            'created_at' => now()->subHours(3),
            'updated_at' => now()->subHours(3),
        ]);

        TransactionDetail::create([
            'transaction_id' => $t2->id,
            'product_id' => $createdProducts[6]->id, // Kopi Arabika 65k x 1
            'price' => 65000,
            'quantity' => 1,
            'subtotal' => 65000,
            'created_at' => now()->subHours(3),
            'updated_at' => now()->subHours(3),
        ]);

        // Transaksi 3
        $t3 = Transaction::create([
            'invoice_number' => 'TRX-' . date('Ymd') . '-0003',
            'user_id' => $kasir->id,
            'customer_id' => $custWalkIn->id,
            'total_amount' => 109000,
            'paid_amount' => 120000,
            'change_amount' => 11000,
            'payment_method' => 'Tunai',
            'status' => 'Selesai',
            'notes' => 'Pembelian langsung pelanggan umum',
            'created_at' => now()->subHours(1),
            'updated_at' => now()->subHours(1),
        ]);

        TransactionDetail::create([
            'transaction_id' => $t3->id,
            'product_id' => $createdProducts[7]->id, // Keripik Tempe 22k x 2 = 44k
            'price' => 22000,
            'quantity' => 2,
            'subtotal' => 44000,
            'created_at' => now()->subHours(1),
            'updated_at' => now()->subHours(1),
        ]);

        TransactionDetail::create([
            'transaction_id' => $t3->id,
            'product_id' => $createdProducts[6]->id, // Kopi Arabika 65k x 1 = 65k
            'price' => 65000,
            'quantity' => 1,
            'subtotal' => 65000,
            'created_at' => now()->subHours(1),
            'updated_at' => now()->subHours(1),
        ]);
    }
}
