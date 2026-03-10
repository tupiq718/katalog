<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // 1. Menampilkan Halaman Login
    public function login()
    {
        return view('auth.login');
    }

    // 2. Proses Login (Hanya satu fungsi postLogin)
// ... bagian atas tetap sama ...
    public function postLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $role = strtolower(Auth::user()->role);

            if ($role == 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
            
            // Siswa/User langsung ke katalog utama
            return redirect()->route('home'); 
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }
// ... bagian bawah tetap sama ...

    // 3. Menampilkan Halaman Register
    public function register()
    {
        return view('auth.register');
    }

    // 4. Proses Register
    public function postRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role untuk pendaftar baru adalah user/siswa
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // 5. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}