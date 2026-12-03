<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '! (' . $user->role_label . ')');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:pemilik_umkm,kasir',
            'phone' => 'nullable|string|max:20',
            // Field khusus jika mendaftar sebagai Pemilik UMKM
            'umkm_name' => 'required_if:role,pemilik_umkm|nullable|string|max:255',
            'umkm_address' => 'nullable|string',
            'umkm_description' => 'nullable|string',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'umkm_name.required_if' => 'Nama UMKM wajib diisi untuk peran Pemilik UMKM.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if ($user->role === 'pemilik_umkm') {
            $umkm = Umkm::create([
                'user_id' => $user->id,
                'name' => $validated['umkm_name'] ?? 'UMKM ' . $user->name,
                'owner_name' => $user->name,
                'phone' => $user->phone,
                'address' => $validated['umkm_address'] ?? null,
                'description' => $validated['umkm_description'] ?? null,
            ]);

            $user->update(['umkm_id' => $umkm->id]);
        }

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran akun berhasil! Selamat datang di platform KASIRKREATIF.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar (logout).');
    }

    public function profile()
    {
        $user = Auth::user()->load('umkm');
        return view('profile.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
            // Informasi UMKM jika ada
            'umkm_name' => 'nullable|string|max:255',
            'umkm_phone' => 'nullable|string|max:20',
            'umkm_address' => 'nullable|string',
            'umkm_description' => 'nullable|string',
        ]);

        // Cek jika ganti password
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi lama tidak sesuai.']);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();

        // Update info UMKM jika user adalah pemilik UMKM
        if ($user->isPemilikUmkm()) {
            $umkm = $user->umkm ?? new Umkm(['user_id' => $user->id]);
            $umkm->name = $validated['umkm_name'] ?? $umkm->name ?? 'UMKM ' . $user->name;
            $umkm->owner_name = $user->name;
            $umkm->phone = $validated['umkm_phone'] ?? $user->phone;
            $umkm->address = $validated['umkm_address'] ?? $umkm->address;
            $umkm->description = $validated['umkm_description'] ?? $umkm->description;
            $umkm->save();

            $user->update(['umkm_id' => $umkm->id]);
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
