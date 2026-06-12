<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    // Tabel yang diizinkan untuk diisi datanya
    protected $fillable = ['user_id', 'book_id', 'status', 'tanggal_pinjam', 'tanggal_kembali'];

    // Relasi ke tabel Buku (Satu peminjaman punya satu buku)
    public function book() {
        return $this->belongsTo(Book::class, 'book_id');
    }

    // Relasi ke tabel User/Mahasiswa (Satu peminjaman dilakukan oleh satu mahasiswa)
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}