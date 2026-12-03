<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Community;
use App\Models\CommunityPost;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Umkm;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $totalUmkm = Umkm::count();
        $totalProducts = Product::count();
        $totalTransactions = Transaction::where('status', 'Selesai')->count();

        // Produk unggulan untuk katalog landing
        $featuredProducts = Product::with(['category', 'umkm'])
            ->where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount('products')->get();
        $community = Community::first();
        $latestPosts = CommunityPost::with('user.umkm')->latest()->take(3)->get();
        $umkms = Umkm::withCount('products')->latest()->take(6)->get();

        return view('landing.index', compact(
            'totalUmkm',
            'totalProducts',
            'totalTransactions',
            'featuredProducts',
            'categories',
            'community',
            'latestPosts',
            'umkms'
        ));
    }
}
