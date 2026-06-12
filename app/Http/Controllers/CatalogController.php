<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class CatalogController extends Controller
{
    // Buat fungsi-fungsi Anda di sini
public function index()
{
    $books = Book::all();
    
    // Pastikan tulisannya 'catalog' (sesuai nama file tanpa .blade.php)
    return view('mahasiswa.catalog', compact('books')); 
}
}