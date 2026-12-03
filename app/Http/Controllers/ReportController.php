<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $period = $request->get('period', 'today'); // today, week, month, custom

        $startDate = null;
        $endDate = null;

        if ($period === 'today') {
            $startDate = Carbon::today()->startOfDay();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($period === 'week') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();
        } elseif ($period === 'month') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        } elseif ($period === 'custom') {
            $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
            $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfDay();
        }

        // Query transaksi
        $trxQuery = Transaction::where('status', 'Selesai')
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($user->isPemilikUmkm() && $user->umkm) {
            $umkmId = $user->umkm->id;
            $trxQuery->whereHas('details.product', function ($q) use ($umkmId) {
                $q->where('umkm_id', $umkmId);
            });
        }

        $totalTransactions = $trxQuery->count();
        $totalRevenue = $trxQuery->sum('total_amount');
        $averageTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Breakdown metode pembayaran
        $paymentMethods = (clone $trxQuery)
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')
            ->get();

        // Detail produk terjual & laba kotor
        $detailQuery = TransactionDetail::join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->join('products', 'products.id', '=', 'transaction_details.product_id')
            ->where('transactions.status', 'Selesai')
            ->whereBetween('transactions.created_at', [$startDate, $endDate]);

        if ($user->isPemilikUmkm() && $user->umkm) {
            $detailQuery->where('products.umkm_id', $user->umkm->id);
        }

        $productSales = (clone $detailQuery)
            ->select(
                'products.id',
                'products.name',
                'products.code',
                'products.purchase_price',
                DB::raw('SUM(transaction_details.quantity) as total_qty'),
                DB::raw('SUM(transaction_details.subtotal) as total_sales'),
                DB::raw('SUM((transaction_details.price - products.purchase_price) * transaction_details.quantity) as gross_profit')
            )
            ->groupBy('products.id', 'products.name', 'products.code', 'products.purchase_price')
            ->orderByDesc('total_qty')
            ->get();

        $totalGrossProfit = $productSales->sum('gross_profit');
        $topProducts = $productSales->take(5);

        // List semua transaksi untuk tabel
        $transactions = (clone $trxQuery)
            ->with(['user', 'customer', 'details.product'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', compact(
            'period',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalRevenue',
            'totalGrossProfit',
            'averageTransaction',
            'paymentMethods',
            'productSales',
            'topProducts',
            'transactions'
        ));
    }

    public function print(Request $request)
    {
        $user = Auth::user();
        $period = $request->get('period', 'today');

        $startDate = null;
        $endDate = null;

        if ($period === 'today') {
            $startDate = Carbon::today()->startOfDay();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($period === 'week') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();
        } elseif ($period === 'month') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        } else {
            $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
            $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfDay();
        }

        $trxQuery = Transaction::where('status', 'Selesai')
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($user->isPemilikUmkm() && $user->umkm) {
            $umkmId = $user->umkm->id;
            $trxQuery->whereHas('details.product', function ($q) use ($umkmId) {
                $q->where('umkm_id', $umkmId);
            });
        }

        $totalTransactions = $trxQuery->count();
        $totalRevenue = $trxQuery->sum('total_amount');

        $detailQuery = TransactionDetail::join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->join('products', 'products.id', '=', 'transaction_details.product_id')
            ->where('transactions.status', 'Selesai')
            ->whereBetween('transactions.created_at', [$startDate, $endDate]);

        if ($user->isPemilikUmkm() && $user->umkm) {
            $detailQuery->where('products.umkm_id', $user->umkm->id);
        }

        $productSales = (clone $detailQuery)
            ->select(
                'products.name',
                'products.code',
                DB::raw('SUM(transaction_details.quantity) as total_qty'),
                DB::raw('SUM(transaction_details.subtotal) as total_sales'),
                DB::raw('SUM((transaction_details.price - products.purchase_price) * transaction_details.quantity) as gross_profit')
            )
            ->groupBy('products.id', 'products.name', 'products.code', 'products.purchase_price')
            ->orderByDesc('total_qty')
            ->get();

        $totalGrossProfit = $productSales->sum('gross_profit');

        $transactions = (clone $trxQuery)
            ->with(['user', 'customer'])
            ->latest()
            ->get();

        return view('reports.print', compact(
            'period',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalRevenue',
            'totalGrossProfit',
            'productSales',
            'transactions',
            'user'
        ));
    }
}
