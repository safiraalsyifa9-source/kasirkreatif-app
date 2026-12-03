<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Product::with(['category', 'umkm']);

        // Jika user adalah Pemilik UMKM, hanya tampilkan produk miliknya
        if ($user->isPemilikUmkm()) {
            if ($user->umkm) {
                $query->where('umkm_id', $user->umkm->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($request->filled('umkm_id')) {
            $query->where('umkm_id', $request->umkm_id);
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter status stok
        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'habis') {
                $query->where('stock', '<=', 0);
            } elseif ($request->stock_status === 'menipis') {
                $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
            } elseif ($request->stock_status === 'tersedia') {
                $query->whereColumn('stock', '>', 'min_stock');
            }
        }

        // Pencarian nama atau SKU
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();
        $umkms = Umkm::all();

        return view('products.index', compact('products', 'categories', 'umkms'));
    }

    public function create()
    {
        $user = Auth::user();
        $categories = Category::all();
        $umkms = Umkm::all();

        return view('products.create', compact('categories', 'umkms', 'user'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:products,code',
            'category_id' => 'required|exists:categories,id',
            'umkm_id' => $user->isAdmin() ? 'required|exists:umkms,id' : 'nullable',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0|gte:purchase_price',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.gte' => 'Harga jual tidak boleh lebih kecil dari harga beli/modal.',
            'stock.required' => 'Jumlah stok awal wajib diisi.',
            'code.unique' => 'Kode SKU produk sudah digunakan.',
        ]);

        // Tentukan UMKM ID
        $umkmId = $user->isPemilikUmkm() ? ($user->umkm?->id) : $request->umkm_id;

        // Auto generate SKU jika kosong
        $code = $validated['code'] ?? ('PRD-' . strtoupper(Str::random(6)));

        // Handle upload image
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'umkm_id' => $umkmId,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'code' => $code,
            'purchase_price' => $validated['purchase_price'],
            'selling_price' => $validated['selling_price'],
            'stock' => $validated['stock'],
            'min_stock' => $validated['min_stock'],
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
        ]);

        // Catat stok awal ke stock_histories
        if ($product->stock > 0) {
            StockHistory::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'type' => 'masuk',
                'quantity' => $product->stock,
                'stock_before' => 0,
                'stock_after' => $product->stock,
                'notes' => 'Pencatatan stok awal produk baru',
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Produk "' . $product->name . '" berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $user = Auth::user();

        // Validasi hak kepemilikan jika Pemilik UMKM
        if ($user->isPemilikUmkm() && $product->umkm_id !== $user->umkm?->id) {
            abort(403, 'Anda tidak berhak mengedit produk milik UMKM lain.');
        }

        $categories = Category::all();
        $umkms = Umkm::all();

        return view('products.edit', compact('product', 'categories', 'umkms', 'user'));
    }

    public function update(Request $request, Product $product)
    {
        $user = Auth::user();

        if ($user->isPemilikUmkm() && $product->umkm_id !== $user->umkm?->id) {
            abort(403, 'Anda tidak berhak mengubah produk milik UMKM lain.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'umkm_id' => $user->isAdmin() ? 'required|exists:umkms,id' : 'nullable',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0|gte:purchase_price',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $oldStock = $product->stock;
        $newStock = (int) $validated['stock'];

        // Handle upload image
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->name = $validated['name'];
        $product->code = $validated['code'];
        $product->category_id = $validated['category_id'];
        if ($user->isAdmin() && $request->filled('umkm_id')) {
            $product->umkm_id = $request->umkm_id;
        }
        $product->purchase_price = $validated['purchase_price'];
        $product->selling_price = $validated['selling_price'];
        $product->stock = $newStock;
        $product->min_stock = $validated['min_stock'];
        $product->description = $validated['description'];
        $product->save();

        // Jika terjadi perbedaan stok, catat di history
        if ($oldStock !== $newStock) {
            $diff = $newStock - $oldStock;
            StockHistory::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'type' => $diff > 0 ? 'masuk' : 'penyesuaian',
                'quantity' => $diff,
                'stock_before' => $oldStock,
                'stock_after' => $newStock,
                'notes' => 'Penyesuaian stok manual melalui edit produk',
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Data produk "' . $product->name . '" berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $user = Auth::user();

        if ($user->isPemilikUmkm() && $product->umkm_id !== $user->umkm?->id) {
            abort(403, 'Anda tidak berhak menghapus produk milik UMKM lain.');
        }

        $name = $product->name;
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk "' . $name . '" telah berhasil dihapus.');
    }
}
