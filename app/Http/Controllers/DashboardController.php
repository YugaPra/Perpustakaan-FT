<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung total buku di perpustakaan
        $totalBooks = Book::count();

        // 2. Hitung pinjaman aktif (misal: yang statusnya masih Pending atau Approved)
        $activeLoans = Loan::whereIn('status', ['Pending', 'Approved'])->count();

        // 3. Hitung total anggota (hanya yang role-nya mahasiswa)
        $activeMembers = User::where('role', 'mahasiswa')->count();

        // 4. Ambil 5 data buku terbaru untuk ditampilkan di tabel inventaris
        $books = Book::latest()->take(5)->get();

        // 5. Ambil data admin yang sedang login (untuk nama dan foto profil)
        $admin = Auth::user();

        // Kirim semua variabel di atas ke file dashboardAdmin.blade.php
        return view('admin.dashboardAdmin', compact('totalBooks', 'activeLoans', 'activeMembers', 'books', 'admin'));
    }
}