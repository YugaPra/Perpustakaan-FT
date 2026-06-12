<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>UniLibrary | Research & Journals FT Uhamka</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-dim": "#dcd9d9", "tertiary-container": "#bc0095", "outline-variant": "#c8c4d9", "surface-container": "#f0eded", "on-secondary": "#ffffff", "surface-variant": "#e5e2e1", "accent-pink": "#FF33CC", "inverse-on-surface": "#f3f0ef", "on-surface-variant": "#474556", "tertiary-fixed": "#ffd8ec", "on-tertiary-container": "#ffd8ec", "on-primary-container": "#e4dfff", "secondary-fixed": "#c2f425", "primary-fixed": "#e4dfff", "surface-tint": "#5636f6", "inverse-primary": "#c7bfff", "on-background": "#1c1b1b", "accent-lime": "#CCFF33", "primary": "#4414e5", "on-error-container": "#93000a", "on-primary-fixed-variant": "#3d00dd", "on-primary-fixed": "#170065", "surface-container-low": "#f6f3f2", "on-error": "#ffffff", "secondary": "#4f6600", "secondary-container": "#c2f425", "on-tertiary-fixed": "#3b002d", "error": "#ba1a1a", "background": "#fcf9f8", "surface-container-lowest": "#ffffff", "on-surface": "#1c1b1b", "primary-fixed-dim": "#c7bfff", "primary-container": "#5d3ffc", "surface-bright": "#fcf9f8", "on-secondary-fixed": "#161f00", "on-tertiary": "#ffffff", "tertiary-fixed-dim": "#ffaede", "surface-container-high": "#eae7e7", "surface": "#fcf9f8", "inverse-surface": "#313030", "surface-container-highest": "#e5e2e1", "outline": "#787588", "secondary-fixed-dim": "#a8d700", "on-secondary-fixed-variant": "#3b4d00", "tertiary": "#920073", "text-navy": "#1A1A1A", "on-tertiary-fixed-variant": "#87006b", "background-cream": "#FDFBF5", "error-container": "#ffdad6", "on-primary": "#ffffff", "on-secondary-container": "#546d00"
                    },
                    borderRadius: { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" },
                    spacing: { "section-margin": "80px", "gap-default": "24px", "container-padding": "32px", "gap-large": "40px" },
                    fontFamily: { "headline-xl": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "label-bold": ["Plus Jakarta Sans"], "headline-md": ["Plus Jakarta Sans"], "body-lg": ["Plus Jakarta Sans"] }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { transition: transform 0.2s ease-in-out; border: 2px solid #1c1b1b; }
        .bento-card:hover { transform: scale(1.05); }
        .bg-pattern { background-image: radial-gradient(circle at 2px 2px, #e5e2e1 1px, transparent 0); background-size: 40px 40px; }
        .abstract-shape { position: absolute; z-index: -1; opacity: 0.1; }
    </style>
</head>
<body class="bg-background-cream text-on-background font-body-md selection:bg-accent-lime">

<header class="bg-background-cream border-b-2 border-on-background sticky top-0 z-50">
    <div class="flex justify-between items-center w-full px-container-padding py-4 max-w-7xl mx-auto">
        <div class="font-headline-md text-headline-md font-extrabold text-primary">E-Lib FT Uhamka</div>
        <nav class="hidden md:flex gap-8 items-center">
            <a class="font-label-bold text-label-bold text-on-background hover:text-tertiary transition-transform duration-200 hover:scale-105" href="/catalog">Catalog</a>
            <a class="font-label-bold text-label-bold text-primary border-b-2 border-primary hover:text-tertiary transition-transform duration-200 hover:scale-105" href="/research">Read Online</a>
            <a class="font-label-bold text-label-bold text-on-background hover:text-tertiary transition-transform duration-200 hover:scale-105" href="/riwayatPinjam">Riwayat</a>
        </nav>
        <div class="flex items-center gap-4">
            <a href="/dashboardMhs" class="bg-primary text-on-primary px-6 py-2 rounded-full font-label-bold text-label-bold hover:scale-105 transition-transform">Home</a>
        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto px-container-padding py-12 relative overflow-hidden">
    <div class="abstract-shape top-20 -left-20 text-accent-pink">
        <span class="material-symbols-outlined text-[200px]" style="font-variation-settings: 'wght' 200;">settings</span>
    </div>
    <div class="abstract-shape bottom-20 -right-20 text-primary">
        <span class="material-symbols-outlined text-[180px]" style="font-variation-settings: 'wght' 200;">terminal</span>
    </div>

    <section class="mb-section-margin">
        
        <form action="/research" method="GET" class="relative max-w-3xl">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            
            <input name="search" value="{{ request('search') }}" class="w-full bg-white border-2 border-on-background rounded-lg px-8 py-6 text-body-lg font-body-lg focus:outline-none focus:ring-4 focus:ring-primary/20 placeholder:text-outline/60" placeholder="Search by Title, Author, or Keywords..." style="border-radius: 32px;" type="text">
            <button type="submit" class="absolute right-3 top-3 bg-primary text-on-primary p-4 rounded-full hover:scale-105 transition-transform flex items-center justify-center">
                <span class="material-symbols-outlined">search</span>
            </button>
        </form>

        <div class="mt-10 flex flex-wrap gap-4 items-center">
            <span class="font-label-bold text-label-bold uppercase tracking-wider text-on-background">Browse By:</span>
            
            <a href="/research{{ request('search') ? '?search=' . request('search') : '' }}" 
               class="px-6 py-2 rounded-full border-2 border-on-background font-label-bold hover:scale-105 transition-transform {{ !request('kategori') ? 'bg-accent-lime text-on-background' : 'bg-white text-on-background hover:bg-surface-container' }}">
               Semua
            </a>

            @php
                $kategoriList = [
                    'Teknik Informatika', 
                    'Teknik Elektro', 
                    'Teknik Industri', 
                    'Teknik Mesin', 
                    'Sistem Informasi'
                ];
            @endphp

            @foreach($kategoriList as $kategori)
                @php
                    $queryParams = ['kategori' => $kategori];
                    if(request('search')) {
                        $queryParams['search'] = request('search');
                    }
                    $url = '/research?' . http_build_query($queryParams);
                @endphp
                <a href="{{ $url }}" 
                   class="px-6 py-2 rounded-full border-2 border-on-background font-label-bold hover:scale-105 transition-transform {{ request('kategori') == $kategori ? 'bg-accent-lime text-on-background' : 'bg-white text-on-background hover:bg-surface-container' }}">
                    {{ $kategori }}
                </a>
            @endforeach
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gap-large mb-section-margin">
        
        @forelse($books as $book)
            @if($loop->iteration % 4 == 2)
                <article class="bento-card bg-primary p-8 flex flex-col justify-between lg:col-span-1" style="border-radius: 32px;">
                    <div class="text-on-primary">
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-primary-container px-3 py-1 rounded-full font-label-bold text-xs uppercase flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span> Featured
                            </span>
                        </div>
                        <h3 class="font-headline-md text-headline-md mb-3 leading-tight">{{ $book->judul }}</h3>
                        <p class="text-primary-fixed font-label-bold text-sm mb-4">
                            {{ $book->created_at->format('d M Y') }} • {{ $book->penulis }} • {{ $book->kategori }}
                        </p>
                        <p class="text-on-primary-container opacity-90 line-clamp-3 mb-6">
                            Buku ini berisi wawasan komprehensif mengenai {{ $book->kategori }} yang ditulis langsung oleh pakar di bidangnya. ISBN: {{ $book->isbn }}
                        </p>
                    </div>
                    <div class="flex gap-3">
                        @if($book->file_pdf)
                            <a href="{{ asset('storage/' . $book->file_pdf) }}" target="_blank" class="flex-1 bg-accent-lime text-text-navy font-label-bold py-3 px-4 rounded-full border-2 border-on-background flex items-center justify-center gap-2 hover:scale-105 transition-transform">
                                <span class="material-symbols-outlined text-sm">visibility</span> Buka PDF
                            </a>
                        @else
                            <button disabled class="flex-1 bg-gray-400 text-white font-label-bold py-3 px-4 rounded-full border-2 border-gray-500 flex items-center justify-center gap-2 cursor-not-allowed opacity-70">
                                <span class="material-symbols-outlined text-sm">visibility_off</span> Kosong
                            </button>
                        @endif
                    </div>
                </article>

            @elseif($loop->iteration % 4 == 0)
                <article class="bento-card bg-white p-8 flex flex-col justify-between lg:col-span-2" style="border-radius: 32px;">
                    <div class="flex flex-col md:flex-row gap-8">
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-4">
                                    <span class="bg-surface-container px-3 py-1 rounded-full font-label-bold text-xs uppercase text-on-surface-variant flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">menu_book</span> {{ $book->kategori }}
                                    </span>
                                </div>
                                <h3 class="font-headline-md text-headline-md text-primary mb-3 leading-tight">{{ $book->judul }}</h3>
                                <p class="text-on-surface-variant font-label-bold text-sm mb-4">
                                    {{ $book->created_at->format('d M Y') }} • {{ $book->penulis }}
                                </p>
                                <p class="text-body-md text-on-surface-variant line-clamp-2 mb-6">
                                    Dapatkan referensi utama terkait {{ $book->judul }}. Stok tersedia saat ini: {{ $book->stok }} eksemplar.
                                </p>
                            </div>
                            <div class="flex gap-3">
                                @if($book->file_pdf)
                                    <a href="{{ asset('storage/' . $book->file_pdf) }}" target="_blank" class="bg-accent-lime text-text-navy font-label-bold py-3 px-8 rounded-full border-2 border-on-background flex items-center justify-center gap-2 hover:scale-105 transition-transform">
                                        <span class="material-symbols-outlined text-sm">visibility</span> Baca PDF
                                    </a>
                                @else
                                    <button disabled class="bg-gray-300 text-gray-500 font-label-bold py-3 px-8 rounded-full border-2 border-gray-400 flex items-center justify-center gap-2 cursor-not-allowed">
                                        <span class="material-symbols-outlined text-sm">visibility_off</span> PDF Kosong
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="w-full md:w-1/3 rounded-lg overflow-hidden border-2 border-on-background flex-shrink-0">
                            <img class="w-full h-full object-cover" src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://ui-avatars.com/api/?name='.urlencode($book->judul).'&background=random&color=fff' }}" alt="Cover">
                        </div>
                    </div>
                </article>

            @else
                <article class="bento-card bg-white p-8 flex flex-col justify-between" style="border-radius: 32px;">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-surface-container px-3 py-1 rounded-full font-label-bold text-xs uppercase text-on-surface-variant flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">description</span> {{ $book->kategori }}
                            </span>
                        </div>
                        <h3 class="font-headline-md text-headline-md text-primary mb-3 leading-tight">{{ $book->judul }}</h3>
                        <p class="text-on-surface-variant font-label-bold text-sm mb-4">
                            {{ $book->created_at->format('d M Y') }} • {{ $book->penulis }}
                        </p>
                        <p class="text-body-md text-on-surface-variant line-clamp-3 mb-6">
                            Koleksi perpustakaan FT Uhamka. ISBN/ISSN referensi: {{ $book->isbn }}. Tersedia {{ $book->stok }} buku fisik.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        @if($book->file_pdf)
                            <a href="{{ asset('storage/' . $book->file_pdf) }}" target="_blank" class="flex-1 bg-accent-lime text-text-navy font-label-bold py-3 px-4 rounded-full border-2 border-on-background flex items-center justify-center gap-2 hover:scale-105 transition-transform">
                                <span class="material-symbols-outlined text-sm">visibility</span> Buka PDF
                            </a>
                        @else
                            <button disabled class="flex-1 bg-gray-300 text-gray-500 font-label-bold py-3 px-4 rounded-full border-2 border-gray-400 flex items-center justify-center gap-2 cursor-not-allowed">
                                <span class="material-symbols-outlined text-sm">visibility_off</span> PDF Kosong
                            </button>
                        @endif
                    </div>
                </article>
            @endif

        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 bg-white rounded-2xl border-2 border-on-background p-8">
                <p class="text-on-surface-variant font-bold text-lg">Maaf, buku atau riset yang Anda cari tidak ditemukan.</p>
                <a href="/research" class="mt-4 inline-block text-primary font-bold hover:underline">Reset Semua Filter</a>
            </div>
        @endforelse

        <article class="bento-card bg-accent-pink p-8 flex flex-col justify-center items-center text-center" style="border-radius: 32px;">
            <span class="material-symbols-outlined text-6xl text-white mb-4" style="font-variation-settings: 'wght' 700;">analytics</span>
            <h4 class="font-headline-md text-headline-md text-white">{{ number_format($totalBooks ?? 0) }}+</h4>
            <p class="font-label-bold text-white/90">Koleksi Tersedia</p>
            <div class="mt-6 w-full h-2 bg-black/10 rounded-full overflow-hidden">
                <div class="h-full bg-white w-3/4"></div>
            </div>
            <p class="mt-2 text-xs text-white/80 font-label-bold">Terus bertambah setiap harinya</p>
        </article>

    </section>
</main>

<footer class="bg-surface-container-highest border-t-2 border-on-background w-full rounded-t-lg">
    <div class="flex flex-col md:flex-row justify-between items-center w-full px-container-padding py-section-margin gap-gap-default max-w-7xl mx-auto">
        <div class="flex flex-col gap-4">
            <div class="font-headline-sm text-headline-sm font-black text-on-background">UniLibrary</div>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xs">
                © {{ date('Y') }} E-Lib FT Uhamka Repository. Built for the future of academia.
            </p>
        </div>
        <div class="flex flex-wrap gap-8 justify-center">
            <a class="font-label-bold text-label-bold text-on-surface-variant hover:text-accent-pink transition-colors opacity-80 hover:opacity-100" href="#">Open Access Policy</a>
            <a class="font-label-bold text-label-bold text-on-surface-variant hover:text-accent-pink transition-colors opacity-80 hover:opacity-100" href="#">Privacy</a>
            <a class="font-label-bold text-label-bold text-on-surface-variant hover:text-accent-pink transition-colors opacity-80 hover:opacity-100" href="#">Terms of Service</a>
        </div>
    </div>
</footer>

</body>
</html>