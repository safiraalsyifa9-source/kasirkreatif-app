<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Product::with(['category', 'umkm']);

        if ($user->isPemilikUmkm()) {
            if ($user->umkm) {
                $query->where('umkm_id', $user->umkm->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Filter status stok
        if ($request->filled('status')) {
            if ($request->status === 'habis') {
                $query->where('stock', '<=', 0);
            } elseif ($request->status === 'menipis') {
                $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
            } elseif ($request->status === 'tersedia') {
                $query->whereColumn('stock', '>', 'min_stock');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('stock', 'asc')->paginate(10)->withQueryString();

        // Hitung ringkasan
        $baseQuery = Product::query();
        if ($user->isPemilikUmkm() && $user->umkm) {
            $baseQuery->where('umkm_id', $user->umkm->id);
        }

        $lowStockCount = (clone $baseQuery)->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0)->count();
        $outOfStockCount = (clone $baseQuery)->where('stock', '<=', 0)->count();
        $availableStockCount = (clone $baseQuery)->whereColumn('stock', '>', 'min_stock')->count();

        return view('stocks.index', compact('products', 'lowStockCount', 'outOfStockCount', 'availableStockCount'));
    }

    public function history(Request $request)
    {
        $user = Auth::user();
        $query = StockHistory::with(['product.umkm', 'user']);

        if ($user->isPemilikUmkm() && $user->umkm) {
            $umkmId = $user->umkm->id;
            $query->whereHas('product', function ($q) use ($umkmId) {
                $q->where('umkm_id', $umkmId);
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $histories = $query->latest()->paginate(15)->withQueryString();
        $products = Product::orderBy('name', 'asc')->get();

        return view('stocks.history', compact('histories', 'products'));
    }

    public function adjust(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:masuk,keluar,penyesuaian',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ], [
            'quantity.required' => 'Jumlah stok wajib diisi.',
            'quantity.min' => 'Jumlah minimal 1 unit.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($user->isPemilikUmkm() && $product->umkm_id !== $user->umkm?->id) {
            abort(403, 'Anda tidak berhak mengubah stok produk UMKM lain.');
        }

        $stockBefore = $product->stock;
        $qty = (int) $validated['quantity'];

        if ($validated['type'] === 'masuk') {
            $stockAfter = $stockBefore + $qty;
            $delta = $qty;
        } elseif ($validated['type'] === 'keluar') {
            if ($stockBefore < $qty) {
                return back()->with('error', 'Stok saat ini (' . $stockBefore . ') kurang dari jumlah yang dikeluarkan (' . $qty . ').');
            }
            $stockAfter = $stockBefore - $qty;
            $delta = -$qty;
        } else {
            // Penyesuaian ke nominal tertentu
            $stockAfter = $qty;
            $delta = $stockAfter - $stockBefore;
        }

        $product->stock = $stockAfter;
        $product->save();

        StockHistory::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => $validated['type'],
            'quantity' => $delta,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'notes' => $validated['notes'] ?? 'Penyesuaian stok manual (' . ucfirst($validated['type']) . ')',
        ]);

        return back()->with('success', 'Stok produk "' . $product->name . '" berhasil diperbarui menjadi ' . $stockAfter . ' unit.');
    }
}
