<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Loan; // Ganti 'Loan' jika model peminjaman kamu namanya berbeda

class DashboardMhsController extends Controller
{
    public function index()
    {
        // 1. Ambil data user/mahasiswa yang sedang login
        $user = Auth::user();

        // 2. Hitung total buku yang pernah dipinjam oleh user ini
        // (Pastikan tabel loans memiliki kolom 'user_id')
        $totalLoans = Loan::where('user_id', $user->id)->count();

        // 3. Hitung peminjaman yang masih aktif (belum dikembalikan)
        // Sesuaikan 'status' dengan yang ada di database kamu
        $activeLoans = Loan::where('user_id', $user->id)->whereIn('status', ['Pending', 'Approved', 'Dipinjam'])->count();

        // 4. Ambil 3 riwayat aktivitas terbaru untuk ditampilkan di "My Activity"
        $recentActivities = Loan::where('user_id', $user->id)->latest()->take(3)->get();

        // Kirim semua data ke file Blade
        // Asumsi file kamu ada di resources/views/mahasiswa/dashboardMhs.blade.php
        return view('mahasiswa.dashboardMhs', compact('user', 'totalLoans', 'activeLoans', 'recentActivities'));
    }
}