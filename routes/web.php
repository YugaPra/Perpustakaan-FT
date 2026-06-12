<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\DashboardMhsController;
use App\Http\Controllers\MemberController;
use App\Models\Book;

// halaman awal
Route::get('/', function () {
    return view('welcome');
});

// halaman login
Route::get('/login', function () {
    return view('login');
});

// proses login
Route::post('/login-proses', [LoginController::class, 'login']);

// dashboard mahasiswa
Route::get('/dashboardMhs', function () {
    return view('mahasiswa.dashboardMhs');
});
Route::get('/catalog', function () {
    return view('mahasiswa.catalog');
});
Route::get('/research', function () {
    return view('mahasiswa.research');
});
Route::get('/cite', function () {
    return view('mahasiswa.cite');
});
Route::get('/about', function () {
    return view('mahasiswa.about');
});


// dashboard admin
Route::get('/dashboardAdmin', function () {
    return view('admin.dashboardAdmin');
});

// INI YANG DIUBAH: Sekarang mengarah ke BookController
Route::get('/daftarBuku', [BookController::class, 'index'])->name('books.index');

Route::get('/daftarPeminjaman', function () {
    return view('admin.daftarPeminjaman');
});
Route::get('/members', function () {
    return view('admin.members');
});
Route::get('/setings', function () {
    return view('admin.setings');
});

// route untuk simpan buku
Route::post('/books', [BookController::class, 'store'])->name('books.store');

// rute untuk menampilkan halaman edit
Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');

// rute untuk menyimpan perubahan data (update)
Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');

// rute untuk menghapus data
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

Route::get('/catalog', [BookController::class, 'catalog'])->name('mahasiswa.catalog');

// 2. TAMBAHKAN RUTE INI DI BAGIAN BAWAH
Route::post('/loan/store/{book_id}', [LoanController::class, 'store'])->name('loan.store');
Route::get('/daftarPeminjaman', [LoanController::class, 'adminIndex'])->name('admin.loans');

// Aksi Admin untuk Peminjaman
Route::patch('/loan/approve/{id}', [LoanController::class, 'approve'])->name('loan.approve');
Route::patch('/loan/reject/{id}', [LoanController::class, 'reject'])->name('loan.reject');
Route::patch('/loan/return/{id}', [LoanController::class, 'returnBook'])->name('loan.return');

Route::get('/riwayatPinjam', [LoanController::class, 'history'])->name('mahasiswa.riwayat')->middleware('auth');

Route::get('/setings',  [SettingsController::class, 'index']);
Route::patch('/setings', [SettingsController::class, 'update'])->name('admin.settings.update');

Route::get('/members', [AdminController::class, 'members'])->name('admin.members');

Route::get('/dashboardAdmin', [DashboardController::class, 'index'])->name('admin.dashboard')->middleware('auth');

Route::get('/members/{id}/edit', [AdminController::class, 'editMember'])->name('admin.members.edit')->middleware('auth');
Route::patch('/members/{id}/toggle-status', [AdminController::class, 'toggleStatus'])->name('admin.members.toggleStatus')->middleware('auth');

Route::patch('/members/{id}', [AdminController::class, 'updateMember'])->name('admin.members.update')->middleware('auth');

Route::get('/members/create', [AdminController::class, 'createMember'])->name('admin.members.create')->middleware('auth');
Route::post('/members', [AdminController::class, 'storeMember'])->name('admin.members.store')->middleware('auth');

Route::post('/logout', [\App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

Route::get('/research', [ResearchController::class, 'index'])->name('research');

Route::get('/dashboardMhs', [DashboardMhsController::class, 'index'])->name('dashboard.mhs')->middleware('auth');

Route::get('/members', [MemberController::class, 'index']);

Route::get('/', function () {
    // Memanggil 5 buku terbaru dari database
    $books = Book::latest()->take(5)->get(); 
    return view('welcome', compact('books'));
});

