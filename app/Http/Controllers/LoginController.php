<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Ambil data kredensial
        $credentials = $request->only('email', 'password');

        // 3. Cek login menggunakan Auth::attempt
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // --- TAMBAHAN: CEK STATUS BLOKIR ---
            if ($user->status === 'banned') {
                Auth::logout(); // Langsung keluarkan user
                
                // Hapus session agar benar-benar bersih
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'Maaf, akun Anda telah diblokir oleh Admin.');
            }
            // ------------------------------------

            // 4. Cek role setelah login berhasil dan status aman
            $request->session()->regenerate();
            
            if ($user->role == 'admin') {
                return redirect('/dashboardAdmin');
            } else {
                return redirect('/dashboardMhs');
            }
        }

        // 5. Jika gagal (password salah)
        return back()->with('error', 'Email atau Password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}