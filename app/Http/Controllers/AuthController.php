<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Ambil kredensial
        $credentials = $request->only('email', 'password');

        // Coba login
        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'login' => 'Email atau password salah.',
            ])->withInput();
        }

        // Regenerasi session
        $request->session()->regenerate();

        $user = Auth::user();

        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'guru') {
            return redirect()->route('guru.dashboard');
        }

        // Default: user biasa
        return redirect()->route('user.dashboard');
    }

    /**
     * Tampilkan halaman register
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses register
     * - Buat user role = 'user'
     * - Email @admin.id & @guru.id ditolak
     * - Setelah register diarahkan ke halaman login (BUKAN auto-login)
     */
    public function register(Request $request)
    {
        // Validasi input + aturan email
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'unique:users,email',
                function ($attribute, $value, $fail) {
                    if (str_contains($value, '@admin.id') || str_contains($value, '@guru.id')) {
                        $fail('Email ini tidak diperbolehkan digunakan untuk registrasi.');
                    }
                }
            ],
            'username' => 'required|unique:users,username|max:255',
            'password' => 'required|min:6|confirmed',
        ]);

        // Buat user baru dengan role 'user'
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
            'username' => $request->username, 
        ]);

        // TIDAK auto-login
        // Auth::login($user);

        // Setelah register → balik ke halaman login
        return redirect()
            ->route('login')
            ->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}