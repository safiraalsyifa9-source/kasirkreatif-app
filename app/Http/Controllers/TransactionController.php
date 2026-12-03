<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Transaction::with(['user', 'customer', 'details.product.umkm']);

        // Jika user adalah Pemilik UMKM, hanya tampilkan transaksi yang memuat produk miliknya
        if ($user->isPemilikUmkm()) {
            if ($user->umkm) {
                $umkmId = $user->umkm->id;
                $query->whereHas('details.product', function ($q) use ($umkmId) {
                    $q->where('umkm_id', $umkmId);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->isKasir()) {
            // Kasir dapat melihat transaksi miliknya atau semua transaksi
            if ($request->filled('only_me')) {
                $query->where('user_id', $user->id);
            }
        }

        // Filter nomor invoice
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter metode pembayaran
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter tanggal mulai dan akhir
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();
        $cashiers = User::whereIn('role', ['admin', 'kasir'])->get();

        return view('transactions.index', compact('transactions', 'cashiers'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['user', 'customer', 'details.product.umkm', 'details.product.category'])
            ->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }

    public function printReceipt($id)
    {
        $transaction = Transaction::with(['user', 'customer', 'details.product.umkm'])
            ->findOrFail($id);

        return view('cashier.receipt', compact('transaction'));
    }
}
