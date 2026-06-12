<!DOCTYPE html><html lang="id" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>LibraPlay - Manajemen Peminjaman</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "surface-tint": "#5636f6", "secondary-fixed-dim": "#a8d700", "on-background": "#1c1b1b",
                    "error": "#ba1a1a", "outline-variant": "#c8c4d9", "accent-lime": "#CCFF33",
                    "surface-container-lowest": "#ffffff", "outline": "#787588", "inverse-on-surface": "#f3f0ef",
                    "on-error": "#ffffff", "on-primary-container": "#e4dfff", "primary": "#4414e5",
                    "on-surface": "#1c1b1b", "secondary-container": "#c2f425", "background": "#fcf9f8",
                    "tertiary": "#920073", "surface-container-highest": "#e5e2e1", "on-tertiary-fixed": "#3b002d",
                    "text-navy": "#1A1A1A", "surface-container-high": "#eae7e7", "surface": "#fcf9f8",
                    "on-secondary": "#ffffff", "primary-container": "#5d3ffc", "tertiary-fixed": "#ffd8ec",
                    "secondary-fixed": "#c2f425", "primary-fixed": "#e4dfff", "on-surface-variant": "#474556",
                    "on-secondary-fixed": "#161f00", "tertiary-fixed-dim": "#ffaede", "on-error-container": "#93000a",
                    "surface-container-low": "#f6f3f2", "accent-pink": "#FF33CC", "on-tertiary-container": "#ffd8ec",
                    "on-primary": "#ffffff", "surface-variant": "#e5e2e1", "background-cream": "#FDFBF5",
                    "primary-fixed-dim": "#c7bfff", "on-secondary-container": "#546d00", "tertiary-container": "#bc0095",
                    "surface-container": "#f0eded", "on-secondary-fixed-variant": "#3b4d00", "on-primary-fixed-variant": "#3d00dd",
                    "inverse-primary": "#c7bfff", "on-primary-fixed": "#170065", "secondary": "#4f6600",
                    "on-tertiary": "#ffffff", "error-container": "#ffdad6", "surface-dim": "#dcd9d9",
                    "surface-bright": "#fcf9f8", "on-tertiary-fixed-variant": "#87006b", "inverse-surface": "#313030"
            },
            "borderRadius": {
                    "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px"
            },
            "spacing": {
                    "gap-default": "24px", "gap-large": "40px", "section-margin": "80px", "container-padding": "32px"
            },
            "fontFamily": {
                    "body-md": ["Plus Jakarta Sans"], "headline-md": ["Plus Jakarta Sans"],
                    "body-lg": ["Plus Jakarta Sans"], "label-bold": ["Plus Jakarta Sans"],
                    "headline-lg": ["Plus Jakarta Sans"], "headline-xl": ["Plus Jakarta Sans"]
            },
            "fontSize": {
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-md": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "label-bold": ["14px", {"lineHeight": "1.2", "fontWeight": "700"}],
                    "headline-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.01em", "fontWeight": "800"}],
                    "headline-xl": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}]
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
        body { background-color: #FDFBF5; }
    </style>
</head>
<body class="font-body-md text-on-background overflow-x-hidden">
<aside class="text-on-primary-container h-screen w-64 fixed left-0 top-0 border-r-2 border-on-background flex flex-col py-8 gap-gap-default z-50" style="background-color: #4414e5;">
<div class="px-6 mb-8">
<h1 class="font-headline-md text-headline-md font-bold text-white">Admin Panel</h1>
<p class="font-label-bold text-label-bold opacity-80 text-white">FT Uhamka Library</p>
</div>
<nav class="flex flex-col gap-2">
<a href="/dashboardAdmin" class="flex items-center gap-3 px-4 py-3 hover:bg-primary/10 rounded-full mx-2 transition-transform duration-200 hover:scale-105 text-white">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<a href="/daftarBuku" class="flex items-center gap-3 px-4 py-3 hover:bg-primary/10 rounded-full mx-2 transition-transform duration-200 hover:scale-105 text-white">
<span class="material-symbols-outlined">menu_book</span>
<span class="font-body-md text-body-md">Books</span>
</a>
<a href="/daftarPeminjaman" class="flex items-center gap-3 px-4 py-3 bg-secondary-container text-on-secondary-container rounded-full mx-2 transition-transform duration-200 hover:scale-105">
<span class="material-symbols-outlined">currency_exchange</span>
<span class="font-body-md text-body-md">Loans</span>
</a>
<a href="/members" class="flex items-center gap-3 px-4 py-3 hover:bg-primary/10 rounded-full mx-2 transition-transform duration-200 hover:scale-105 text-white">
<span class="material-symbols-outlined">group</span>
<span class="font-body-md text-body-md">Members</span>
</a>
<a href="/setings" class="flex items-center gap-3 px-4 py-3 hover:bg-primary/10 rounded-full mx-2 mt-auto transition-transform duration-200 hover:scale-105 text-white">
<span class="material-symbols-outlined">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
</nav>
</aside>

<main class="ml-64 min-h-screen">
<header class="bg-background-cream sticky top-0 h-20 flex justify-between items-center px-container-padding w-full border-b-2 border-on-background z-40">
<div class="flex items-center gap-4">
<h2 class="font-headline-md text-headline-md text-text-navy">Manajemen Peminjaman</h2>
</div>
<div class="flex items-center gap-4">
<div class="flex gap-2">
<span class="material-symbols-outlined p-2 hover:bg-surface-variant rounded-full cursor-pointer">notifications</span>
<span class="material-symbols-outlined p-2 hover:bg-surface-variant rounded-full cursor-pointer">account_circle</span>
</div>
</div>
</header>

<div class="p-container-padding max-w-[1400px] mx-auto">
    
    @if(session('success'))
        <div class="bg-accent-lime border-2 border-text-navy text-text-navy p-4 rounded-xl mb-6 font-bold flex items-center gap-3">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

<section class="grid grid-cols-12 gap-gap-default mb-gap-large">
<div class="col-span-12 md:col-span-4 bg-primary text-on-primary p-8 rounded-lg transition-all hover:scale-[1.02] flex flex-col justify-between h-48">
<div class="flex justify-between items-start">
<span class="material-symbols-outlined text-4xl">inventory_2</span>
</div>
<div>
<p class="font-label-bold text-label-bold uppercase tracking-widest opacity-80">Menunggu Persetujuan</p>
<h3 class="font-headline-lg text-headline-lg">{{ isset($loans) ? $loans->where('status', 'Pending')->count() : 0 }}</h3>
</div>
</div>
<div class="col-span-12 md:col-span-4 bg-white border-2 border-on-background p-8 rounded-lg transition-all hover:scale-[1.02] flex flex-col justify-between h-48">
<div class="flex justify-between items-start">
<span class="material-symbols-outlined text-4xl text-primary">menu_book</span>
</div>
<div>
<p class="font-label-bold text-label-bold uppercase tracking-widest text-on-surface-variant">Buku Sedang Dipinjam</p>
<h3 class="font-headline-lg text-headline-lg text-primary">{{ isset($loans) ? $loans->where('status', 'Approved')->count() : 0 }}</h3>
</div>
</div>
<div class="col-span-12 md:col-span-4 bg-accent-lime text-text-navy p-8 rounded-lg transition-all hover:scale-[1.02] flex flex-col justify-between h-48">
<div class="flex justify-between items-start">
<span class="material-symbols-outlined text-4xl">assignment_return</span>
</div>
<div>
<p class="font-label-bold text-label-bold uppercase tracking-widest opacity-80">Total Selesai/Kembali</p>
<h3 class="font-headline-lg text-headline-lg">{{ isset($loans) ? $loans->where('status', 'Returned')->count() : 0 }}</h3>
</div>
</div>
</section>

<section class="bg-white rounded-lg border-2 border-on-background overflow-hidden mb-gap-large">
<div class="p-8 border-b-2 border-on-background flex justify-between items-center bg-surface-container-low">
    <form method="GET" action="" class="relative w-full max-w-md">
        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
        <input name="search" value="{{ request('search') }}" class="w-full pl-12 pr-4 py-3 bg-white border-2 border-on-background rounded-full focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="Cari peminjam atau judul buku..." type="text">
    </form>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-lowest">
<th class="px-8 py-5 font-label-bold text-label-bold border-b-2 border-on-background">Nama Peminjam</th>
<th class="px-8 py-5 font-label-bold text-label-bold border-b-2 border-on-background">Judul Buku</th>
<th class="px-8 py-5 font-label-bold text-label-bold border-b-2 border-on-background">Tgl Pinjam</th>
<th class="px-8 py-5 font-label-bold text-label-bold border-b-2 border-on-background">Jatuh Tempo</th>
<th class="px-8 py-5 font-label-bold text-label-bold border-b-2 border-on-background">Status</th>
<th class="px-8 py-5 font-label-bold text-label-bold border-b-2 border-on-background text-right">Aksi Admin</th>
</tr>
</thead>
<tbody class="divide-y divide-on-background/10">

    @if(isset($loans))
        @forelse($loans as $loan)
        <tr class="hover:bg-background-cream transition-colors group">
            <td class="px-8 py-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-tertiary-fixed flex items-center justify-center font-bold text-on-tertiary-fixed">
                        {{ strtoupper(substr($loan->user->name ?? 'US', 0, 2)) }}
                    </div>
                    <span class="font-bold">{{ $loan->user->name ?? 'User Dihapus' }}</span>
                </div>
            </td>
            
            <td class="px-8 py-6">{{ $loan->book->judul ?? 'Buku Dihapus' }}</td>
            
            <td class="px-8 py-6 text-on-surface-variant">
                {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}
            </td>
            
            <td class="px-8 py-6 text-on-surface-variant font-bold">
                {{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') : '-' }}
            </td>
            
            <td class="px-8 py-6">
                @if($loan->status == 'Pending')
                    <span class="inline-block px-4 py-1 rounded-full bg-[#fef08a] text-[#854d0e] font-label-bold text-xs uppercase tracking-wider border border-[#854d0e]">Menunggu</span>
                @elseif($loan->status == 'Approved')
                    <span class="inline-block px-4 py-1 rounded-full bg-accent-lime text-on-secondary-container font-label-bold text-xs uppercase tracking-wider border border-on-background">Dipinjam</span>
                @elseif($loan->status == 'Returned')
                    <span class="inline-block px-4 py-1 rounded-full bg-primary/20 text-primary font-label-bold text-xs uppercase tracking-wider border border-primary">Selesai</span>
                @elseif($loan->status == 'Rejected')
                    <span class="inline-block px-4 py-1 rounded-full bg-error text-white font-label-bold text-xs uppercase tracking-wider">Ditolak</span>
                @endif
            </td>
            
            <td class="px-8 py-6 text-right">
                <div class="flex justify-end gap-2">
                    @if($loan->status == 'Pending')
                        <form action="{{ route('loan.approve', $loan->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="px-4 py-2 bg-accent-lime text-text-navy border-2 border-on-background rounded-full font-label-bold text-xs hover:scale-105 transition-all">
                                Setujui
                            </button>
                        </form>
                        <form action="{{ route('loan.reject', $loan->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="px-4 py-2 bg-error text-white border-2 border-on-background rounded-full font-label-bold text-xs hover:scale-105 transition-all">
                                Tolak
                            </button>
                        </form>
                    @elseif($loan->status == 'Approved')
                        <form action="{{ route('loan.return', $loan->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="px-6 py-2 bg-accent-lime text-text-navy border-2 border-on-background rounded-full font-label-bold hover:scale-105 transition-all active:scale-95 text-xs">
                                Konfirmasi Pengembalian
                            </button>
                        </form>
                    @else
                        <button class="px-6 py-2 bg-surface-container text-on-surface-variant border-2 border-outline-variant rounded-full font-label-bold cursor-not-allowed text-xs" disabled>
                            Selesai
                        </button>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-8 py-12 text-center font-bold text-on-surface-variant text-lg">
                Belum ada data transaksi peminjaman.
            </td>
        </tr>
        @endforelse
    @endif

</tbody>
</table>
</div>
<div class="p-6 border-t-2 border-on-background flex justify-between items-center bg-surface-container-low">
<p class="font-label-bold text-label-bold text-on-surface-variant">Total Database: {{ isset($loans) ? $loans->count() : 0 }} Peminjaman</p>
</div>
</section>

<section class="grid grid-cols-12 gap-gap-default">
<div class="col-span-12 md:col-span-8 bg-tertiary-container text-on-tertiary-container rounded-lg p-12 flex items-center justify-between relative overflow-hidden">
<div class="max-w-md z-10">
<h4 class="font-headline-md text-headline-md mb-4 text-on-primary-container">Efisienkan Alur Kerja Perpustakaan Anda</h4>
<p class="font-body-lg text-body-lg opacity-90 mb-8">Gunakan sistem konfirmasi cepat untuk meminimalisir antrean di meja sirkulasi.</p>
</div>
<div class="hidden md:block w-1/3 aspect-square bg-accent-pink/20 rounded-full blur-3xl absolute -right-20 -bottom-20"></div>
<img alt="Library Illustration" class="w-48 h-48 object-cover rounded-xl border-4 border-white shadow-xl rotate-3" src="https://images.unsplash.com/photo-1541963463532-d68292c34b19?q=80&w=600&auto=format&fit=crop">
</div>
<div class="col-span-12 md:col-span-4 bg-white border-2 border-on-background rounded-lg p-8">
<h5 class="font-label-bold text-label-bold uppercase tracking-widest mb-6 border-b-2 border-on-background pb-2">Info Cepat</h5>
<ul class="space-y-6">
<li class="flex gap-4">
<div class="w-2 h-2 rounded-full bg-[#fef08a] mt-2 border border-[#854d0e]"></div>
<div>
<p class="font-body-md text-body-md"><strong>Menunggu</strong>: Mahasiswa baru saja mengajukan pinjaman.</p>
</div>
</li>
<li class="flex gap-4">
<div class="w-2 h-2 rounded-full bg-accent-lime mt-2 border border-black"></div>
<div>
<p class="font-body-md text-body-md"><strong>Dipinjam</strong>: Buku secara fisik ada di tangan mahasiswa.</p>
</div>
</li>
<li class="flex gap-4">
<div class="w-2 h-2 rounded-full bg-primary mt-2 border border-black"></div>
<div>
<p class="font-body-md text-body-md"><strong>Selesai</strong>: Buku telah dikembalikan ke perpus.</p>
</div>
</li>
</ul>
</div>
</section>
</div>
</main>
<script>
        // Simple micro-interaction for confirmation buttons
        document.querySelectorAll('button:not([disabled])').forEach(button => {
            button.addEventListener('mousedown', () => {
                button.style.transform = 'scale(0.95)';
            });
            button.addEventListener('mouseup', () => {
                button.style.transform = 'scale(1.05)';
            });
            button.addEventListener('mouseleave', () => {
                button.style.transform = 'scale(1)';
            });
        });
    </script>
</body></html>