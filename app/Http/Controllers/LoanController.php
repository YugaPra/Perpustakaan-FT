<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * =========================================
     * FUNGSI UNTUK MAHASISWA
     * =========================================
     */
    
    // Menyimpan pengajuan pinjam dari Mahasiswa
    public function store(Request $request, $book_id)
    {
        $book = Book::findOrFail($book_id);

        if ($book->stok < 1) {
            return redirect()->back()->with('error', 'Maaf, stok buku habis!');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'status' => 'Pending',
            'tanggal_pinjam' => now(),
        ]);

        $book->decrement('stok');

        return redirect()->back()->with('success', 'Pengajuan pinjam berhasil! Menunggu konfirmasi admin.');
    }

    // Melihat riwayat pinjaman Mahasiswa
    public function index()
    {
        $loans = Loan::where('user_id', Auth::id())->latest()->get();
        return view('mahasiswa.riwayatPinjam', compact('loans'));
    }


    /**
     * =========================================
     * FUNGSI UNTUK ADMIN
     * =========================================
     */

    // 1. Menampilkan Halaman Peminjaman Admin (DENGAN FITUR PENCARIAN)
    public function adminIndex(Request $request)
    {
        // Menangkap kata kunci dari form pencarian (?search=...)
        $search = $request->input('search');

        // Mengambil semua data peminjaman beserta data user dan bukunya
        $loans = Loan::with(['user', 'book'])
            ->when($search, function ($query, $search) {
                // Mencari berdasarkan nama user (di tabel users) atau judul buku (di tabel books)
                return $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('book', function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.daftarPeminjaman', compact('loans'));
    }

    // 2. Admin Menyetujui Peminjaman
    public function approve($id)
    {
        $loan = Loan::findOrFail($id);
        
        $loan->update([
            'status' => 'Approved',
            // Set otomatis tanggal kembali 7 hari dari sekarang
            'tanggal_kembali' => now()->addDays(7) 
        ]);

        return redirect()->back()->with('success', 'Peminjaman buku disetujui!');
    }

    // 3. Admin Menolak Peminjaman
    public function reject($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update(['status' => 'Rejected']);
        
        // Kembalikan stok buku yang sempat ditahan saat Pending
        $loan->book->increment('stok'); 

        return redirect()->back()->with('success', 'Peminjaman buku ditolak!');
    }

    // 4. Admin Mengonfirmasi Buku Dikembalikan
    public function returnBook($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update(['status' => 'Returned']);
        
        // Kembalikan stok buku ke perpustakaan
        $loan->book->increment('stok'); 

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan ke perpustakaan!');
    }

    // Riwayat Pinjam Mahasiswa (Eager Loading)
    public function history()
    {
        // Hanya ambil data pinjam milik user yang sedang login saja
        $loans = Loan::where('user_id', Auth::id())
                    ->with('book')
                    ->latest()
                    ->get();
                    
        return view('mahasiswa.riwayatPinjam', compact('loans'));
    }
}