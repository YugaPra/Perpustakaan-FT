<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book; // Memanggil model Book untuk interaksi dengan database

class ResearchController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inisialisasi query builder, diurutkan dari yang paling baru
        $query = Book::latest();

        // 2. Filter berdasarkan Kategori (Browse By) jika dipilih
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // 3. Filter berdasarkan kata kunci Search jika diisi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('penulis', 'like', '%' . $search . '%')
                  ->orWhere('isbn', 'like', '%' . $search . '%');
            });
        }

        // 4. Ambil data buku hasil filter
        $books = $query->get();
        
        // 5. Hitung total jumlah seluruh buku (tanpa filter) untuk ditampilkan di kotak statistik
        $totalBooks = Book::count();

        // 6. Kirim data ke file view 'resources/views/mahasiswa/research.blade.php'
        return view('mahasiswa.research', compact('books', 'totalBooks'));
    }
}