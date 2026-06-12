<!DOCTYPE html><html class="light" lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>E-Lib FT Uhamka | Manajemen Koleksi Buku</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-low": "#f6f3f2",
                        "tertiary": "#920073",
                        "accent-lime": "#CCFF33",
                        "surface": "#fcf9f8",
                        "inverse-primary": "#c7bfff",
                        "on-error": "#ffffff",
                        "secondary-container": "#c2f425",
                        "inverse-on-surface": "#f3f0ef",
                        "error": "#ba1a1a",
                        "surface-container": "#f0eded",
                        "primary-container": "#5d3ffc",
                        "accent-pink": "#FF33CC",
                        "on-secondary-fixed-variant": "#3b4d00",
                        "primary-fixed": "#e4dfff",
                        "on-tertiary": "#ffffff",
                        "outline": "#787588",
                        "error-container": "#ffdad6",
                        "tertiary-container": "#bc0095",
                        "on-secondary-fixed": "#161f00",
                        "on-surface-variant": "#474556",
                        "on-tertiary-fixed": "#3b002d",
                        "background-cream": "#FDFBF5",
                        "secondary": "#4f6600",
                        "on-secondary-container": "#546d00",
                        "secondary-fixed": "#c2f425",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-container": "#ffd8ec",
                        "on-primary-fixed-variant": "#3d00dd",
                        "surface-container-highest": "#e5e2e1",
                        "surface-dim": "#dcd9d9",
                        "secondary-fixed-dim": "#a8d700",
                        "on-primary-container": "#e4dfff",
                        "surface-variant": "#e5e2e1",
                        "on-primary-fixed": "#170065",
                        "surface-container-high": "#eae7e7",
                        "outline-variant": "#c8c4d9",
                        "text-navy": "#1A1A1A",
                        "on-primary": "#ffffff",
                        "surface-bright": "#fcf9f8",
                        "primary-fixed-dim": "#c7bfff",
                        "on-background": "#1c1b1b",
                        "primary": "#4414e5",
                        "on-tertiary-fixed-variant": "#87006b",
                        "on-secondary": "#ffffff",
                        "background": "#fcf9f8",
                        "tertiary-fixed-dim": "#ffaede",
                        "surface-tint": "#5636f6",
                        "on-error-container": "#93000a",
                        "tertiary-fixed": "#ffd8ec",
                        "inverse-surface": "#313030",
                        "on-surface": "#1c1b1b"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gap-large": "40px",
                        "gap-default": "24px",
                        "section-margin": "80px",
                        "container-padding": "32px"
                    },
                    "fontFamily": {
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "label-bold": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "headline-md": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "headline-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.01em", "fontWeight": "800"}],
                        "headline-xl": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                        "label-bold": ["14px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .bento-card {
            border: 2px solid #1A1A1A;
            box-shadow: 4px 4px 0px 0px #1A1A1A;
            transition: all 0.2s ease;
        }
        .bento-card:hover {
            box-shadow: 8px 8px 0px 0px #1A1A1A;
            transform: translate(-2px, -2px);
        }
        input, select {
            border: 2px solid #1A1A1A !important;
            border-radius: 1rem !important;
        }
        input:focus, select:focus {
            ring: 2px solid #4414e5 !important;
            outline: none !important;
        }
    </style>
</head>
<body class="bg-background-cream text-on-surface min-h-screen">
<div class="flex h-screen overflow-hidden">
<aside class="fixed left-0 top-0 h-full w-64 border-r-2 border-on-surface bg-primary dark:bg-primary-container flex flex-col p-6 gap-gap-default z-50">
<div class="mb-8">
<h1 class="font-headline-md text-headline-md font-black text-on-primary">Admin Panel</h1>
<p class="font-label-bold text-label-bold text-on-primary/70">FT Uhamka Library</p>
</div>
<nav class="flex flex-col gap-3 flex-1">
<a href="/dashboardAdmin" class="text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-label-bold">Dashboard</span>
</a>
<a class="bg-accent-lime text-text-navy rounded-DEFAULT font-bold flex items-center gap-3 p-3 transition-transform duration-200 scale-105 shadow-[4px_4px_0px_0px_#1A1A1A]" href="#">
<span class="material-symbols-outlined" data-icon="menu_book">menu_book</span>
<span class="font-label-bold">Books</span>
</a>
<a href="daftarPeminjaman" class="text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
<span class="material-symbols-outlined" data-icon="currency_exchange">currency_exchange</span>
<span class="font-label-bold">Loans</span>
</a>
<a href="members" class="text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-label-bold">Members</span>
</a>
<a href="setings" class="text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="font-label-bold">Settings</span>
</a>
</nav>
<div class="mt-auto pt-6 border-t border-on-primary/20">
<button class="w-full text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-label-bold">Logout</span>
</button>
</div>
</aside>

<main class="flex-1 ml-64 overflow-y-auto p-container-padding">
<header class="flex justify-between items-end mb-gap-large">
<div class="max-w-2xl">
<button class="bg-primary text-on-primary font-label-bold px-6 py-3 rounded-full flex items-center gap-2 hover:scale-105 transition-all mb-4 shadow-[4px_4px_0px_0px_#1A1A1A] active:translate-y-1 active:shadow-none">
<span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
                        Back to Dashboard
                    </button>
<h2 class="font-headline-lg text-headline-lg text-primary">Manajemen Koleksi Buku</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-2">Tambah, perbarui, dan kelola database literatur digital Fakultas Teknik Uhamka.</p>
</div>
<div class="flex gap-4">
<div class="bg-accent-pink text-white font-headline-md px-6 py-4 rounded-lg bento-card flex items-center gap-4">
<span class="material-symbols-outlined scale-150" data-icon="library_books">library_books</span>
<div>
<p class="text-xs uppercase font-black opacity-80 tracking-widest">Total Koleksi</p>
<p class="font-extrabold leading-none">{{ isset($books) ? $books->count() : 0 }}</p>
</div>
</div>
</div>
</header>

<div class="grid grid-cols-12 gap-gap-default">
<section class="col-span-12 lg:col-span-8 bg-white p-8 rounded-lg bento-card">
<div class="flex items-center gap-3 mb-8">
<div class="w-12 h-12 bg-accent-lime rounded-full flex items-center justify-center border-2 border-text-navy">
<span class="material-symbols-outlined text-text-navy" data-icon="add_circle">add_circle</span>
</div>
<h3 class="font-headline-md text-headline-md text-text-navy">Tambah Koleksi Baru</h3>
</div>

@if(session('success'))
    <div class="bg-accent-lime text-text-navy p-4 rounded-lg mb-6 border-2 border-text-navy font-label-bold flex items-center gap-2">
        <span class="material-symbols-outlined">check_circle</span>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-error-container text-error p-4 rounded-lg mb-6 border-2 border-error">
        <div class="font-label-bold flex items-center gap-2 mb-2">
            <span class="material-symbols-outlined">error</span>
            Gagal menyimpan data:
        </div>
        <ul class="list-disc pl-8 font-label-bold text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-2">
            <label class="font-label-bold block text-text-navy">Judul Buku</label>
            <input name="judul" value="{{ old('judul') }}" class="w-full p-4 font-body-md bg-white" placeholder="Contoh: Dasar-Dasar Elektro" type="text" required>
        </div>

        <div class="space-y-2">
            <label class="font-label-bold block text-text-navy">Penulis</label>
            <input name="penulis" value="{{ old('penulis') }}" class="w-full p-4 font-body-md bg-white" placeholder="Contoh: Dr. Ir. Soetomo" type="text" required>
        </div>

        <div class="space-y-2">
            <label class="font-label-bold block text-text-navy">ISBN</label>
            <input name="isbn" value="{{ old('isbn') }}" class="w-full p-4 font-body-md bg-white" placeholder="978-602-..." type="text" required>
        </div>

        <div class="space-y-2">
            <label class="font-label-bold block text-text-navy">Kategori</label>
            <select name="kategori" class="w-full p-4 font-body-md bg-white appearance-none" required>
                <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>Pilih Kategori...</option>
                <option value="Teknik Informatika" {{ old('kategori') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                <option value="Teknik Elektro" {{ old('kategori') == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
                <option value="Teknik Industri" {{ old('kategori') == 'Teknik Industri' ? 'selected' : '' }}>Teknik Industri</option>
                <option value="Teknik Mesin" {{ old('kategori') == 'Teknik Mesin' ? 'selected' : '' }}>Teknik Mesin</option>
                <option value="Sains Terapan" {{ old('kategori') == 'Sains Terapan' ? 'selected' : '' }}>Sains Terapan</option>
            </select>
        </div>

        <div class="space-y-2">
            <label class="font-label-bold block text-text-navy">Stok</label>
            <input name="stok" value="{{ old('stok') }}" class="w-full p-4 font-body-md bg-white" placeholder="Jumlah stok fisik/lisensi" type="number" min="0" required>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
        <div class="space-y-2">
            <label class="font-label-bold block text-text-navy">Upload Cover Buku</label>
            <label class="border-2 border-dashed border-text-navy p-8 rounded-lg flex flex-col items-center justify-center bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer group h-full">
                <span class="material-symbols-outlined text-primary text-5xl mb-3 group-hover:scale-110 transition-transform">image</span>
                <p class="font-label-bold">Unggah Cover</p>
                <p class="text-sm text-on-surface-variant">PNG, JPG (Max 5MB)</p>
                <input type="file" name="cover" accept="image/*" class="hidden" />
            </label>
        </div>

        <div class="space-y-2">
            <label class="font-label-bold block text-text-navy">Upload File PDF</label>
            <label class="border-2 border-dashed border-text-navy p-8 rounded-lg flex flex-col items-center justify-center bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer group h-full">
                <span class="material-symbols-outlined text-accent-pink text-5xl mb-3 group-hover:scale-110 transition-transform">picture_as_pdf</span>
                <p class="font-label-bold">Unggah File PDF</p>
                <p class="text-sm text-on-surface-variant">Dokumen PDF (Max 10MB)</p>
                <input type="file" name="file_pdf" accept=".pdf" class="hidden" required />
            </label>
        </div>
    </div>

    <div class="flex justify-end pt-6">
        <button class="bg-accent-lime text-text-navy font-headline-md px-10 py-4 rounded-full shadow-[4px_4px_0px_0px_#1A1A1A] hover:scale-105 active:translate-y-1 active:shadow-none transition-all flex items-center gap-3" type="submit">
            <span class="font-bold">Simpan Koleksi</span>
            <span class="material-symbols-outlined" data-icon="save">save</span>
        </button>
    </div>
</form> 
</section>

<aside class="col-span-12 lg:col-span-4 space-y-gap-default">
<div class="bg-primary text-on-primary p-8 rounded-lg bento-card relative overflow-hidden h-full">
<div class="relative z-10">
<h3 class="font-headline-md text-headline-md mb-4">Draft Preview</h3>
<div class="aspect-[4/5] bg-white rounded-lg p-2 mb-4 bento-card">
<img alt="Book Cover Preview" class="w-full h-full object-cover rounded-md" src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=600&auto=format&fit=crop">
</div>
<p class="font-label-bold text-center">Preview Tampilan di Mobile App</p>
</div>
<div class="absolute -bottom-10 -right-10 w-40 h-40 bg-accent-pink rounded-full blur-3xl opacity-50"></div>
</div>
</aside>

<section class="col-span-12 bg-white rounded-lg bento-card overflow-hidden">
<div class="p-8 border-b-2 border-text-navy flex justify-between items-center bg-surface-container-lowest">
<h3 class="font-headline-md text-headline-md text-text-navy">Daftar Koleksi Aktif</h3>

<form action="" method="GET" class="relative w-80">
    <input name="search" value="{{ request('search') }}" class="w-full pl-12 p-3 font-body-md bg-white border-2 border-text-navy rounded-xl" placeholder="Cari buku..." type="text">
    <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center">
        <span class="material-symbols-outlined" data-icon="search">search</span>
    </button>
</form>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low font-label-bold text-text-navy uppercase tracking-wider text-xs">
<th class="p-6 border-b-2 border-text-navy">Cover</th>
<th class="p-6 border-b-2 border-text-navy">Judul & Penulis</th>
<th class="p-6 border-b-2 border-text-navy">ISBN</th>
<th class="p-6 border-b-2 border-text-navy">Kategori</th>
<th class="p-6 border-b-2 border-text-navy text-center">Stok</th>
<th class="p-6 border-b-2 border-text-navy text-right">Aksi</th>
</tr>
</thead>

<tbody class="font-body-md divide-y-2 divide-surface-container">
    @if(isset($books))
        @forelse($books as $buku)
        <tr class="hover:bg-background-cream transition-colors">
            <td class="p-6">
                @if($buku->cover)
                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover Buku" class="w-16 h-20 object-cover rounded border border-text-navy shadow-sm">
                @else
                    <div class="w-16 h-20 bg-surface-container flex items-center justify-center rounded border border-text-navy shadow-sm text-xs font-bold text-on-surface-variant text-center">
                        No Cover
                    </div>
                @endif
            </td>

            <td class="p-6">
                <p class="font-bold text-text-navy">{{ $buku->judul }}</p>
                <p class="text-sm text-on-surface-variant mb-2">{{ $buku->penulis }}</p>
                
                <a href="{{ asset('storage/' . $buku->file_pdf) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-primary bg-primary/10 px-2 py-1 rounded-md font-bold hover:bg-primary/20 transition-colors">
                    <span class="material-symbols-outlined text-sm">menu_book</span>
                    Buka File PDF
                </a>
            </td>

            <td class="p-6 font-mono text-sm">{{ $buku->isbn }}</td>

            <td class="p-6">
                <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold border border-primary/20">
                    {{ $buku->kategori }}
                </span>
            </td>

            <td class="p-6 text-center font-extrabold">{{ $buku->stok }}</td>

            <td class="p-6 text-right">
                <div class="flex justify-end gap-2">
                    <a href="{{ route('books.edit', $buku->id) }}" class="w-10 h-10 rounded-full border-2 border-text-navy flex items-center justify-center hover:bg-accent-lime transition-all hover:scale-110 active:translate-y-1">
                        <span class="material-symbols-outlined text-sm" data-icon="edit">edit</span>
                    </a>

                    <form action="{{ route('books.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini secara permanen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-10 h-10 rounded-full border-2 border-text-navy flex items-center justify-center hover:bg-accent-pink hover:text-white transition-all hover:scale-110 active:translate-y-1">
                            <span class="material-symbols-outlined text-sm" data-icon="delete">delete</span>
                        </button>
                    </form>
                </div>
            </td>
            </tr>
        @empty
        <tr>
            <td colspan="6" class="p-10 text-center font-label-bold text-on-surface-variant">
                Belum ada data koleksi buku di dalam database atau hasil pencarian tidak ditemukan.
            </td>
        </tr>
        @endforelse
    @endif
</tbody>
</table>
</div>
<div class="p-6 bg-surface-container-low flex justify-between items-center">
<p class="font-label-bold text-on-surface-variant">Total Database: {{ isset($books) ? $books->count() : 0 }} Buku</p>
<div class="flex gap-2 opacity-50 pointer-events-none">
<button class="w-10 h-10 rounded-full border-2 border-text-navy flex items-center justify-center hover:bg-white transition-all active:scale-95">
<span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
</button>
<button class="w-10 h-10 rounded-full border-2 border-text-navy flex items-center justify-center bg-primary text-on-primary font-bold">1</button>
<button class="w-10 h-10 rounded-full border-2 border-text-navy flex items-center justify-center hover:bg-white transition-all active:scale-95">
<span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</section>
</div>
</main>
</div>
<script>
        // Simple micro-interactions
        document.querySelectorAll('button:not([type="submit"])').forEach(btn => {
            btn.addEventListener('mousedown', () => {
                btn.style.transform = 'translateY(2px)';
            });
            btn.addEventListener('mouseup', () => {
                btn.style.transform = '';
            });
        });

        // Hover effect for table rows
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', () => {
                row.style.boxShadow = 'inset 4px 0px 0px 0px #4414e5';
            });
            row.addEventListener('mouseleave', () => {
                row.style.boxShadow = 'none';
            });
        });
    </script>
</body></html>