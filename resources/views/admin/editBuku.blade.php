<!DOCTYPE html><html class="light" lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Edit Buku | FT Uhamka</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<style>
    .bento-card { border: 2px solid #1A1A1A; box-shadow: 4px 4px 0px 0px #1A1A1A; }
    input, select { border: 2px solid #1A1A1A !important; border-radius: 1rem !important; }
</style>
</head>
<body class="bg-[#FDFBF5] text-[#1c1b1b] p-8">

    <div class="max-w-4xl mx-auto">
        <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 mb-6 font-bold hover:underline">
            <span class="material-symbols-outlined">arrow_back</span> Kembali
        </a>

        <section class="bg-white p-8 rounded-lg bento-card">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 bg-[#CCFF33] rounded-full flex items-center justify-center border-2 border-[#1A1A1A]">
                    <span class="material-symbols-outlined text-[#1A1A1A]">edit</span>
                </div>
                <h3 class="text-3xl font-bold text-[#1A1A1A]">Edit Koleksi Buku</h3>
            </div>

            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="font-bold">Judul Buku</label>
                        <input name="judul" value="{{ old('judul', $book->judul) }}" class="w-full p-4" type="text" required>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold">Penulis</label>
                        <input name="penulis" value="{{ old('penulis', $book->penulis) }}" class="w-full p-4" type="text" required>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold">ISBN</label>
                        <input name="isbn" value="{{ old('isbn', $book->isbn) }}" class="w-full p-4" type="text" required>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold">Kategori</label>
                        <select name="kategori" class="w-full p-4" required>
                            <option value="Teknik Informatika" {{ $book->kategori == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                            <option value="Teknik Elektro" {{ $book->kategori == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
                            <option value="Teknik Industri" {{ $book->kategori == 'Teknik Industri' ? 'selected' : '' }}>Teknik Industri</option>
                            <option value="Teknik Mesin" {{ $book->kategori == 'Teknik Mesin' ? 'selected' : '' }}>Teknik Mesin</option>
                            <option value="Sains Terapan" {{ $book->kategori == 'Sains Terapan' ? 'selected' : '' }}>Sains Terapan</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold">Stok</label>
                        <input name="stok" value="{{ old('stok', $book->stok) }}" class="w-full p-4" type="number" min="0" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="space-y-2">
                        <label class="font-bold">Ganti Cover (Opsional)</label>
                        <input type="file" name="cover" accept="image/*" class="w-full p-4 bg-[#f6f3f2]" />
                        @if($book->cover)
                            <p class="text-sm text-gray-500 mt-2">Buku ini sudah memiliki cover. Upload file baru untuk mengganti.</p>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold">Ganti File PDF (Opsional)</label>
                        <input type="file" name="file_pdf" accept=".pdf" class="w-full p-4 bg-[#f6f3f2]" />
                        @if($book->file_pdf)
                            <p class="text-sm text-gray-500 mt-2">Buku ini sudah memiliki PDF. Upload file baru untuk mengganti.</p>
                        @endif
                    </div>
                </div>

                <div class="flex justify-end pt-6">
                    <button class="bg-[#CCFF33] font-bold text-xl px-10 py-4 rounded-full bento-card hover:-translate-y-1 transition-transform" type="submit">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </div>

</body></html>