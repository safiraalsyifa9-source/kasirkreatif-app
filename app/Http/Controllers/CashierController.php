<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CashierController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $customers = Customer::orderBy('name', 'asc')->get();

        $query = Product::with(['category', 'umkm'])->where('stock', '>', 0);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name', 'asc')->paginate(12)->withQueryString();

        return view('cashier.index', compact('categories', 'customers', 'products'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:Tunai,Transfer Bank,QRIS',
            'customer_id' => 'nullable|exists:customers,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ], [
            'items.required' => 'Keranjang transaksi masih kosong.',
            'paid_amount.required' => 'Nominal uang yang dibayarkan wajib diisi.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        $user = Auth::user();

        try {
            $transaction = DB::transaction(function () use ($request, $user) {
                // 1. Tangani Customer jika ada input nama pelanggan baru
                $customerId = $request->customer_id;
                if (!$customerId && $request->filled('customer_name')) {
                    $newCust = Customer::create([
                        'name' => $request->customer_name,
                        'phone' => $request->customer_phone ?? null,
                        'address' => 'Di Tempat',
                    ]);
                    $customerId = $newCust->id;
                }

                // 2. Hitung total amount dan verifikasi stok setiap produk
                $totalAmount = 0;
                $detailsToInsert = [];

                foreach ($request->items as $itemData) {
                    $product = Product::lockForUpdate()->findOrFail($itemData['product_id']);

                    $qty = (int) $itemData['quantity'];
                    if ($product->stock < $qty) {
                        throw new \Exception("Stok produk '{$product->name}' tidak mencukupi (sisa: {$product->stock}, diminta: {$qty}).");
                    }

                    $subtotal = $product->selling_price * $qty;
                    $totalAmount += $subtotal;

                    $detailsToInsert[] = [
                        'product' => $product,
                        'quantity' => $qty,
                        'price' => $product->selling_price,
                        'subtotal' => $subtotal,
                    ];
                }

                $paidAmount = (float) $request->paid_amount;
                if ($paidAmount < $totalAmount && $request->payment_method === 'Tunai') {
                    throw new \Exception('Jumlah uang tunai yang dibayarkan (Rp ' . number_format($paidAmount, 0, ',', '.') . ') kurang dari total belanja (Rp ' . number_format($totalAmount, 0, ',', '.') . ').');
                }

                $changeAmount = max(0, $paidAmount - $totalAmount);

                // 3. Generate nomor invoice unik: TRX-YYYYMMDD-XXXX
                $todayDate = date('Ymd');
                $lastTrxToday = Transaction::whereDate('created_at', now()->today())->count();
                $invoiceNumber = 'TRX-' . $todayDate . '-' . str_pad($lastTrxToday + 1, 4, '0', STR_PAD_LEFT);

                // 4. Simpan transaksi utama
                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => $user->id,
                    'customer_id' => $customerId,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'payment_method' => $request->payment_method,
                    'status' => 'Selesai',
                    'notes' => $request->notes ?? null,
                ]);

                // 5. Simpan detail transaksi & kurangi stok & catat history stok
                foreach ($detailsToInsert as $detail) {
                    $prod = $detail['product'];
                    $qty = $detail['quantity'];
                    $stockBefore = $prod->stock;
                    $stockAfter = $stockBefore - $qty;

                    // Detail transaksi
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $prod->id,
                        'price' => $detail['price'],
                        'quantity' => $qty,
                        'subtotal' => $detail['subtotal'],
                    ]);

                    // Kurangi stok produk
                    $prod->stock = $stockAfter;
                    $prod->save();

                    // Catat ke stock_histories
                    StockHistory::create([
                        'product_id' => $prod->id,
                        'user_id' => $user->id,
                        'type' => 'penjualan',
                        'quantity' => -$qty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'notes' => 'Penjualan Kasir #' . $invoiceNumber,
                    ]);
                }

                return $transaction;
            });

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil diproses!',
                    'transaction_id' => $transaction->id,
                    'invoice_number' => $transaction->invoice_number,
                    'receipt_url' => route('cashier.receipt', $transaction->id),
                ]);
            }

            return redirect()->route('cashier.receipt', $transaction->id)
                ->with('success', 'Transaksi ' . $transaction->invoice_number . ' berhasil disimpan!');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function receipt($id)
    {
        $transaction = Transaction::with(['user', 'customer', 'details.product.umkm'])
            ->findOrFail($id);

        return view('cashier.receipt', compact('transaction'));
    }
}
