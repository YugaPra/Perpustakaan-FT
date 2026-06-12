<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * FUNGSI INDEX: Mengambil data dan menampilkan halaman daftar buku (dengan fitur PENCARIAN Admin)
     */
    public function index(Request $request)
    {
        // 1. Ambil keyword pencarian dari input URL (?search=...)
        $search = $request->input('search');

        // 2. Jalankan query ke database, filter data jika keyword diisi
        $books = Book::when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        })->latest()->get(); 

        // 3. Kembalikan ke halaman view admin dengan data hasil filter
        return view('admin.daftarBuku', compact('books')); 
    }

    /**
     * FUNGSI STORE: Menyimpan data dari form ke MySQL
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul'    => 'required|string|max:255',
            'penulis'  => 'required|string|max:255',
            'isbn'     => 'required|string|max:50|unique:books,isbn', 
            'kategori' => 'required|string',
            'stok'     => 'required|integer|min:0',
            'cover'    => 'nullable|image|mimes:jpeg,png,jpg|max:5120', 
            'file_pdf' => 'required|mimes:pdf|max:10240', 
        ]);

        if ($request->hasFile('cover')) {
            $validatedData['cover'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->hasFile('file_pdf')) {
            $validatedData['file_pdf'] = $request->file('file_pdf')->store('pdfs', 'public');
        }

        Book::create($validatedData);

        return redirect()->back()->with('success', 'Buku beserta file PDF berhasil ditambahkan!');
    }

    /**
     * FUNGSI EDIT & UPDATE
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.editBuku', compact('book'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validatedData = $request->validate([
            'judul'    => 'required|string|max:255',
            'penulis'  => 'required|string|max:255',
            'isbn'     => 'required|string|max:50|unique:books,isbn,' . $id, 
            'kategori' => 'required|string',
            'stok'     => 'required|integer|min:0',
            'cover'    => 'nullable|image|mimes:jpeg,png,jpg|max:5120', 
            'file_pdf' => 'nullable|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover) Storage::disk('public')->delete($book->cover);
            $validatedData['cover'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->hasFile('file_pdf')) {
            if ($book->file_pdf) Storage::disk('public')->delete($book->file_pdf);
            $validatedData['file_pdf'] = $request->file('file_pdf')->store('pdfs', 'public');
        }

        $book->update($validatedData);
        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * FUNGSI DESTROY
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        if ($book->cover) Storage::disk('public')->delete($book->cover);
        if ($book->file_pdf) Storage::disk('public')->delete($book->file_pdf);
        $book->delete();
        return redirect()->back()->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * FUNGSI CATALOG: Menampilkan buku untuk Mahasiswa dengan fitur PENCARIAN
     */
    public function catalog(Request $request)
    {
        // Menangkap kata kunci dari input form pencarian
        $search = $request->input('search');

        // Query: jika ada input 'search', filter judul/penulis/kategori/isbn
        $books = Book::when($search, function ($query, $search) {
            return $query->where('judul', 'like', "%{$search}%")
                         ->orWhere('penulis', 'like', "%{$search}%")
                         ->orWhere('kategori', 'like', "%{$search}%")
                         ->orWhere('isbn', 'like', "%{$search}%");
        })->latest()->get();

        // Hitung total untuk statistik (optional)
        $totalBooks = Book::count();

        return view('mahasiswa.catalog', compact('books', 'totalBooks'));
    }
}