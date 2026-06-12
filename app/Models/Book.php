<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Sesuaikan jika nama tabelmu bukan 'books'
    protected $table = 'books'; 

    // WAJIB: Daftarkan semua kolom yang boleh diisi dari form
    protected $fillable = [
        'judul',
        'penulis',
        'isbn',
        'kategori',
        'stok',
        'cover',
        'file_pdf' 
    ];
}