<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityPost;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $community = Community::first() ?? Community::create([
            'name' => 'Keluarga Kreatif UMKM Mandiri (KREATIF-HUB)',
            'description' => 'Komunitas kolaboratif bagi para pelaku UMKM, pengrajin kriya, desainer lokal, dan wirausaha kreatif untuk saling berbagi inspirasi, menjalin sinergi, dan bertumbuh bersama.',
        ]);

        $query = CommunityPost::with(['user.umkm', 'community']);

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest()->paginate(8)->withQueryString();
        $members = Umkm::with('user')->withCount('products')->latest()->take(6)->get();

        $categories = [
            'Semua',
            'Kolaborasi',
            'Kriya & Kerajinan',
            'Fashion & Tekstil',
            'Kuliner Kreatif',
            'Desain Grafis & Media',
            'Tips Bisnis UMKM',
        ];

        return view('community.index', compact('community', 'posts', 'members', 'categories'));
    }

    public function storePost(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'title.required' => 'Judul ide atau postingan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'content.required' => 'Isi postingan atau ajakan kolaborasi wajib diisi.',
        ]);

        $user = Auth::user();
        $community = Community::first();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('community_posts', 'public');
        }

        CommunityPost::create([
            'community_id' => $community?->id,
            'user_id' => $user->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'likes_count' => 0,
        ]);

        return redirect()->route('community.index')
            ->with('success', 'Ide kreatif / ajakan kolaborasi Anda berhasil dibagikan ke komunitas!');
    }

    public function likePost($id)
    {
        $post = CommunityPost::findOrFail($id);
        $post->increment('likes_count');

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'likes_count' => $post->likes_count,
            ]);
        }

        return back()->with('success', 'Terima kasih atas apresiasi Anda!');
    }
}
