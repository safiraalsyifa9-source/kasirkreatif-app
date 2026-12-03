@extends('layouts.app')

@section('title', 'Kasir Digital (POS)')
@section('page_title', 'Sistem Kasir Digital (POS)')

@section('content')
<div class="row g-3">
    <!-- Panel Kiri: Katalog & Pencarian Produk -->
    <div class="col-lg-7">
        <div class="card card-custom h-100 d-flex flex-column">
            <!-- Filter & Search Bar -->
            <div class="card-header bg-white p-3 border-bottom">
                <div class="row g-2 align-items-center mb-2">
                    <div class="col-12">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="posSearchInput" class="form-control bg-light border-start-0" placeholder="Ketik nama produk atau scan barcode / kode SKU..." autofocus>
                        </div>
                    </div>
                </div>

                <!-- Category Pills -->
                <div class="d-flex gap-1 overflow-x-auto pb-1" style="white-space: nowrap;">
                    <button type="button" class="btn btn-sm btn-outline-emerald active cat-filter-btn" data-category="">Semua Kategori</button>
                    @foreach($categories as $cat)
                    <button type="button" class="btn btn-sm btn-outline-emerald cat-filter-btn" data-category="{{ $cat->id }}">{{ $cat->name }}</button>
                    @endforeach
                </div>
            </div>

            <!-- Product Grid -->
            <div class="card-body p-3 overflow-y-auto" style="max-height: calc(100vh - 240px);" id="posProductGrid">
                <div class="row g-3">
                    @forelse($products as $product)
                    <div class="col-sm-6 col-md-4 product-item" data-category="{{ $product->category_id }}" data-name="{{ strtolower($product->name) }}" data-code="{{ strtolower($product->code) }}">
                        <div class="pos-product-card p-2 d-flex flex-column" onclick="addToCart({{ json_encode($product) }})">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="pos-product-img mb-2">
                            <span class="badge bg-light text-muted border align-self-start mb-1" style="font-size: 0.65rem;">
                                {{ $product->umkm?->name ?? 'UMKM' }}
                            </span>
                            <h6 class="fw-bold text-dark small text-truncate mb-1" title="{{ $product->name }}">{{ $product->name }}</h6>
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-1">
                                <span class="fw-bold text-emerald small">{{ $product->formatted_selling_price }}</span>
                                <span class="badge bg-{{ $product->stock_badge_color }}" style="font-size: 0.65rem;">
                                    Sisa {{ $product->stock }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="bi bi-box-seam fs-1 d-block mb-2 text-muted"></i>
                        Tidak ada produk yang memiliki stok tersedia saat ini.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Pagination jika banyak -->
            @if($products->hasPages())
            <div class="card-footer bg-white py-2 px-3 border-top d-flex justify-content-end">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>

    <!-- Panel Kanan: Keranjang Transaksi & Pembayaran -->
    <div class="col-lg-5">
        <div class="pos-cart-container p-3">
            <!-- Header Kasir & Customer Selector -->
            <div class="border-bottom pb-3 mb-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold text-dark"><i class="bi bi-cart3 text-emerald me-1"></i> Keranjang Transaksi</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="clearCart()" title="Kosongkan Keranjang">
                        <i class="bi bi-trash"></i> Bersihkan
                    </button>
                </div>

                <!-- Pilihan Pelanggan -->
                <div class="row g-2">
                    <div class="col-8">
                        <select id="customerSelect" class="form-select form-select-sm">
                            <option value="">Pelanggan Umum (Walk-in)</option>
                            @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone ?? 'Di Tempat' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4">
                        <button type="button" class="btn btn-sm btn-outline-secondary w-100" data-bs-toggle="collapse" data-bs-target="#newCustomerBox">
                            <i class="bi bi-person-plus"></i> Baru
                        </button>
                    </div>
                </div>

                <!-- Input Pelanggan Baru (Optional) -->
                <div class="collapse mt-2" id="newCustomerBox">
                    <div class="p-2 bg-light rounded-3 border">
                        <input type="text" id="newCustomerName" class="form-control form-control-sm mb-1" placeholder="Nama Pelanggan Baru">
                        <input type="text" id="newCustomerPhone" class="form-control form-control-sm" placeholder="No. Telp / WA (Opsional)">
                    </div>
                </div>
            </div>

            <!-- List Item Keranjang -->
            <div class="pos-cart-items px-1" id="cartItemList">
                <div class="text-center py-5 text-muted empty-cart-msg">
                    <i class="bi bi-cart-x fs-1 d-block mb-2 text-muted"></i>
                    Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambahkan.
                </div>
            </div>

            <!-- Summary & Pembayaran Form -->
            <form id="checkoutForm" action="{{ route('cashier.checkout') }}" method="POST" class="border-top pt-3 mt-auto">
                @csrf
                <div id="hiddenCartInputs"></div>
                <input type="hidden" name="customer_id" id="hiddenCustomerId" value="">
                <input type="hidden" name="customer_name" id="hiddenCustomerName" value="">
                <input type="hidden" name="customer_phone" id="hiddenCustomerPhone" value="">

                <!-- Total Row -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold text-muted">Total Pembayaran:</span>
                    <span class="fw-extrabold text-emerald fs-4" id="cartTotalDisplay">Rp 0</span>
                </div>

                <!-- Pilihan Metode Pembayaran -->
                <div class="mb-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Metode Pembayaran:</label>
                    <div class="d-flex gap-1">
                        <input type="radio" class="btn-check" name="payment_method" id="payTunai" value="Tunai" checked onchange="updatePaymentMethod()">
                        <label class="btn btn-sm btn-outline-secondary flex-grow-1" for="payTunai"><i class="bi bi-cash me-1"></i> Tunai</label>

                        <input type="radio" class="btn-check" name="payment_method" id="payQRIS" value="QRIS" onchange="updatePaymentMethod()">
                        <label class="btn btn-sm btn-outline-secondary flex-grow-1" for="payQRIS"><i class="bi bi-qr-code me-1"></i> QRIS</label>

                        <input type="radio" class="btn-check" name="payment_method" id="payTransfer" value="Transfer Bank" onchange="updatePaymentMethod()">
                        <label class="btn btn-sm btn-outline-secondary flex-grow-1" for="payTransfer"><i class="bi bi-bank me-1"></i> Transfer</label>
                    </div>
                </div>

                <!-- Quick Cash Presets (Khusus Tunai) -->
                <div id="cashPresets" class="mb-2">
                    <div class="d-flex gap-1 flex-wrap">
                        <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="setCashAmount('pas')">Uang Pas</button>
                        <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="setCashAmount(20000)">20k</button>
                        <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="setCashAmount(50000)">50k</button>
                        <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="setCashAmount(100000)">100k</button>
                        <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="setCashAmount(200000)">200k</button>
                    </div>
                </div>

                <!-- Input Uang Diterima & Kembalian -->
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small text-muted mb-0">Uang Diterima (Rp):</label>
                        <input type="number" name="paid_amount" id="paidAmountInput" class="form-control form-control-sm fw-bold" min="0" placeholder="0" oninput="calculateChange()">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-0">Kembalian (Rp):</label>
                        <div class="form-control form-control-sm bg-light fw-bold text-success" id="changeAmountDisplay">Rp 0</div>
                    </div>
                </div>

                <!-- Catatan Transaksi Opsional -->
                <div class="mb-3">
                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan transaksi (opsional)...">
                </div>

                <!-- Tombol Eksekusi Transaksi -->
                <button type="submit" id="checkoutBtn" class="btn btn-emerald w-100 py-2 rounded-pill fw-bold" disabled>
                    <i class="bi bi-check2-circle me-1"></i> Proses Transaksi & Cetak Struk
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // In-memory cart array
    let cart = [];

    // Format Rupiah
    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    // Add Product to Cart
    function addToCart(product) {
        const existing = cart.find(item => item.id === product.id);
        if (existing) {
            if (existing.quantity >= product.stock) {
                alert(`Stok produk "${product.name}" hanya tersedia ${product.stock} unit.`);
                return;
            }
            existing.quantity += 1;
        } else {
            if (product.stock < 1) {
                alert(`Stok produk "${product.name}" habis.`);
                return;
            }
            cart.push({
                id: product.id,
                name: product.name,
                price: parseFloat(product.selling_price),
                stock: parseInt(product.stock),
                quantity: 1
            });
        }
        renderCart();
    }

    // Update Quantity
    function updateQty(productId, delta) {
        const item = cart.find(i => i.id === productId);
        if (!item) return;

        const newQty = item.quantity + delta;
        if (newQty <= 0) {
            removeFromCart(productId);
            return;
        }
        if (newQty > item.stock) {
            alert(`Maksimal pembelian untuk stok "${item.name}" adalah ${item.stock} unit.`);
            return;
        }
        item.quantity = newQty;
        renderCart();
    }

    // Direct Qty Input
    function setItemQty(productId, val) {
        const item = cart.find(i => i.id === productId);
        if (!item) return;
        let qty = parseInt(val) || 1;
        if (qty < 1) qty = 1;
        if (qty > item.stock) {
            alert(`Stok tersedia hanya ${item.stock} unit.`);
            qty = item.stock;
        }
        item.quantity = qty;
        renderCart();
    }

    // Remove item
    function removeFromCart(productId) {
        cart = cart.filter(i => i.id !== productId);
        renderCart();
    }

    // Clear whole cart
    function clearCart() {
        if (cart.length > 0 && confirm('Kosongkan keranjang belanja?')) {
            cart = [];
            renderCart();
        }
    }

    // Render Cart HTML
    function renderCart() {
        const container = document.getElementById('cartItemList');
        const hiddenInputs = document.getElementById('hiddenCartInputs');
        const totalDisplay = document.getElementById('cartTotalDisplay');
        const checkoutBtn = document.getElementById('checkoutBtn');

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5 text-muted empty-cart-msg">
                    <i class="bi bi-cart-x fs-1 d-block mb-2 text-muted"></i>
                    Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambahkan.
                </div>
            `;
            totalDisplay.innerText = 'Rp 0';
            hiddenInputs.innerHTML = '';
            checkoutBtn.disabled = true;
            document.getElementById('paidAmountInput').value = '';
            document.getElementById('changeAmountDisplay').innerText = 'Rp 0';
            return;
        }

        let html = '';
        let hiddenHtml = '';
        let total = 0;

        cart.forEach((item, index) => {
            const subtotal = item.price * item.quantity;
            total += subtotal;

            html += `
                <div class="p-2 mb-2 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                    <div style="max-width: 50%;">
                        <div class="fw-bold small text-dark text-truncate">${item.name}</div>
                        <small class="text-muted">${formatRupiah(item.price)}</small>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="btn btn-sm btn-white border px-2 py-0" onclick="updateQty(${item.id}, -1)">-</button>
                        <input type="number" class="form-control form-control-sm text-center p-0" style="width: 42px;" value="${item.quantity}" min="1" max="${item.stock}" onchange="setItemQty(${item.id}, this.value)">
                        <button type="button" class="btn btn-sm btn-white border px-2 py-0" onclick="updateQty(${item.id}, 1)">+</button>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold small text-dark">${formatRupiah(subtotal)}</div>
                        <button type="button" class="btn btn-link text-danger p-0 small text-decoration-none" onclick="removeFromCart(${item.id})">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                </div>
            `;

            hiddenHtml += `
                <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            `;
        });

        container.innerHTML = html;
        hiddenInputs.innerHTML = hiddenHtml;
        totalDisplay.innerText = formatRupiah(total);
        checkoutBtn.disabled = false;

        calculateChange();
    }

    // Calculate Change Realtime
    function calculateChange() {
        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const paidInput = document.getElementById('paidAmountInput');
        const changeDisplay = document.getElementById('changeAmountDisplay');
        const method = document.querySelector('input[name="payment_method"]:checked')?.value || 'Tunai';

        const paid = parseFloat(paidInput.value) || 0;

        if (method !== 'Tunai') {
            // Non tunai otomatis pas
            paidInput.value = total;
            changeDisplay.innerText = 'Rp 0';
            changeDisplay.className = 'form-control form-control-sm bg-light fw-bold text-muted';
            return;
        }

        const change = paid - total;
        if (paid === 0 && total > 0) {
            changeDisplay.innerText = 'Rp 0';
            changeDisplay.className = 'form-control form-control-sm bg-light fw-bold text-muted';
        } else if (change >= 0) {
            changeDisplay.innerText = formatRupiah(change);
            changeDisplay.className = 'form-control form-control-sm bg-light fw-bold text-success';
        } else {
            changeDisplay.innerText = 'Kurang ' + formatRupiah(Math.abs(change));
            changeDisplay.className = 'form-control form-control-sm bg-light fw-bold text-danger';
        }
    }

    // Presets Nominal
    function setCashAmount(val) {
        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const paidInput = document.getElementById('paidAmountInput');
        if (val === 'pas') {
            paidInput.value = total;
        } else {
            paidInput.value = val;
        }
        calculateChange();
    }

    // Toggle Payment Method
    function updatePaymentMethod() {
        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const presets = document.getElementById('cashPresets');
        const paidInput = document.getElementById('paidAmountInput');

        if (method !== 'Tunai') {
            presets.style.display = 'none';
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            paidInput.value = total;
            paidInput.readOnly = true;
        } else {
            presets.style.display = 'block';
            paidInput.readOnly = false;
        }
        calculateChange();
    }

    // Sync Customer Inputs on Checkout
    document.getElementById('checkoutForm').addEventListener('submit', function (e) {
        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const paid = parseFloat(document.getElementById('paidAmountInput').value) || 0;
        const method = document.querySelector('input[name="payment_method"]:checked').value;

        if (cart.length === 0) {
            e.preventDefault();
            alert('Keranjang belanja masih kosong.');
            return;
        }

        if (method === 'Tunai' && paid < total) {
            e.preventDefault();
            alert('Jumlah uang pembayaran tunai kurang dari total belanja.');
            return;
        }

        document.getElementById('hiddenCustomerId').value = document.getElementById('customerSelect').value;
        document.getElementById('hiddenCustomerName').value = document.getElementById('newCustomerName')?.value || '';
        document.getElementById('hiddenCustomerPhone').value = document.getElementById('newCustomerPhone')?.value || '';
    });

    // Realtime Search & Category Filters on Product Grid
    document.getElementById('posSearchInput').addEventListener('input', function (e) {
        filterProducts();
    });

    document.querySelectorAll('.cat-filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.cat-filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterProducts();
        });
    });

    function filterProducts() {
        const query = document.getElementById('posSearchInput').value.toLowerCase().trim();
        const activeCat = document.querySelector('.cat-filter-btn.active')?.dataset.category || '';

        document.querySelectorAll('.product-item').forEach(el => {
            const cat = el.dataset.category;
            const name = el.dataset.name;
            const code = el.dataset.code;

            const matchCat = (!activeCat || cat === activeCat);
            const matchQuery = (!query || name.includes(query) || code.includes(query));

            if (matchCat && matchQuery) {
                el.style.display = 'block';
            } else {
                el.style.display = 'none';
            }
        });
    }
</script>
@endpush
