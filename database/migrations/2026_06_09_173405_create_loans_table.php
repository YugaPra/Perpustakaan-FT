<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users dan books
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            
            // Status peminjaman
            $table->enum('status', ['Pending', 'Approved', 'Returned', 'Rejected'])->default('Pending');
            
            // Tanggal peminjaman dan pengembalian
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable(); // Boleh kosong saat baru pinjam
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
