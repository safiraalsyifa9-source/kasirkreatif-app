<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isKasir()) {
            return $this->kasirDashboard();
        } else {
            return $this->umkmDashboard();
        }
    }

    private function adminDashboard()
    {
        $totalProducts = Product::count();
        $totalTransactions = Transaction::where('status', 'Selesai')->count();
        $totalRevenue = Transaction::where('status', 'Selesai')->sum('total_amount');
        $totalCustomers = Customer::count();
        $totalUmkm = Umkm::count();

        // Transaksi terbaru
        $recentTransactions = Transaction::with(['user', 'customer'])
            ->latest()
            ->take(6)
            ->get();

        // Peringatan stok menipis
        $lowStockProducts = Product::with(['umkm', 'category'])
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // Produk terlaris (Top Selling)
        $topProducts = TransactionDetail::select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->where('transactions.status', 'Selesai')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->take(5)
            ->get();

        // Ringkasan penjualan 7 hari terakhir
        $dailySales = Transaction::select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->where('status', 'Selesai')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return view('dashboard.admin', compact(
            'totalProducts',
            'totalTransactions',
            'totalRevenue',
            'totalCustomers',
            'totalUmkm',
            'recentTransactions',
            'lowStockProducts',
            'topProducts',
            'dailySales'
        ));
    }

    private function kasirDashboard()
    {
        $today = now()->today();

        $todayTransactionsCount = Transaction::whereDate('created_at', $today)
            ->where('status', 'Selesai')
            ->count();

        $todayRevenue = Transaction::whereDate('created_at', $today)
            ->where('status', 'Selesai')
            ->sum('total_amount');

        $myTransactionsToday = Transaction::where('user_id', Auth::id())
            ->whereDate('created_at', $today)
            ->where('status', 'Selesai')
            ->count();

        $recentTransactions = Transaction::with(['user', 'customer'])
            ->where('user_id', Auth::id())
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        return view('dashboard.kasir', compact(
            'todayTransactionsCount',
            'todayRevenue',
            'myTransactionsToday',
            'recentTransactions',
            'lowStockProducts'
        ));
    }

    private function umkmDashboard()
    {
        $user = Auth::user();
        $umkm = $user->umkm;

        if (!$umkm) {
            $totalProducts = 0;
            $lowStockCount = 0;
            $totalSoldQty = 0;
            $totalRevenue = 0;
            $products = collect();
            $recentSales = collect();
            return view('dashboard.umkm', compact('umkm', 'totalProducts', 'lowStockCount', 'totalSoldQty', 'totalRevenue', 'products', 'recentSales'));
        }

        $productIds = Product::where('umkm_id', $umkm->id)->pluck('id');

        $totalProducts = $productIds->count();
        $lowStockCount = Product::where('umkm_id', $umkm->id)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        // Penjualan produk milik UMKM ini
        $salesQuery = TransactionDetail::whereIn('product_id', $productIds)
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->where('transactions.status', 'Selesai');

        $totalSoldQty = (clone $salesQuery)->sum('quantity');
        $totalRevenue = (clone $salesQuery)->sum('subtotal');

        $products = Product::where('umkm_id', $umkm->id)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        $recentSales = TransactionDetail::with(['transaction', 'product'])
            ->whereIn('product_id', $productIds)
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard.umkm', compact(
            'umkm',
            'totalProducts',
            'lowStockCount',
            'totalSoldQty',
            'totalRevenue',
            'products',
            'recentSales'
        ));
    }
}
