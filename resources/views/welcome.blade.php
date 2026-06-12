<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>E-Lib FT Uhamka | Modern Library Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary-fixed": "#ffd8ec", "inverse-surface": "#313030", "on-tertiary": "#ffffff",
                        "error-container": "#ffdad6", "surface-container-lowest": "#ffffff", "outline": "#787588",
                        "background": "#fcf9f8", "text-navy": "#1A1A1A", "surface-dim": "#dcd9d9",
                        "accent-pink": "#FF33CC", "background-cream": "#FDFBF5", "on-tertiary-fixed-variant": "#87006b",
                        "surface-container-high": "#eae7e7", "on-tertiary-container": "#ffd8ec", "secondary": "#4f6600",
                        "tertiary": "#920073", "on-surface-variant": "#474556", "on-secondary-container": "#546d00",
                        "on-error": "#ffffff", "primary-fixed-dim": "#c7bfff", "primary-fixed": "#e4dfff",
                        "surface-container-highest": "#e5e2e1", "surface-container-low": "#f6f3f2", "outline-variant": "#c8c4d9",
                        "accent-lime": "#CCFF33", "on-surface": "#1c1b1b", "tertiary-container": "#bc0095",
                        "primary": "#4414e5", "on-secondary-fixed": "#161f00", "on-background": "#1c1b1b",
                        "tertiary-fixed-dim": "#ffaede", "on-secondary": "#ffffff", "on-primary-fixed-variant": "#3d00dd",
                        "secondary-fixed-dim": "#a8d700", "surface-variant": "#e5e2e1", "surface-tint": "#5636f6",
                        "inverse-on-surface": "#f3f0ef", "on-primary-container": "#e4dfff", "primary-container": "#5d3ffc",
                        "error": "#ba1a1a", "on-error-container": "#93000a", "surface-container": "#f0eded",
                        "surface": "#fcf9f8", "secondary-container": "#c2f425", "surface-bright": "#fcf9f8",
                        "on-tertiary-fixed": "#3b002d", "on-primary": "#ffffff", "on-primary-fixed": "#170065",
                        "inverse-primary": "#c7bfff", "secondary-fixed": "#c2f425", "on-secondary-fixed-variant": "#3b4d00"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px"
                    },
                    "spacing": {
                        "gap-large": "40px", "section-margin": "80px", "container-padding": "32px", "gap-default": "24px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Plus Jakarta Sans"], "headline-md": ["Plus Jakarta Sans"],
                        "label-bold": ["Plus Jakarta Sans"], "headline-xl": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "headline-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.01em", "fontWeight": "800"}],
                        "headline-md": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "label-bold": ["14px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "headline-xl": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 24px; }
        .neo-brutalist-border { border: 2px solid #1A1A1A; }
        .active-nav-border { border-bottom: 2px solid #4414e5; }
    </style>
</head>
<body class="bg-background-cream text-text-navy font-body-md overflow-x-hidden">

<header class="w-full top-0 border-b-2 border-on-surface z-50 bg-background-cream sticky">
    <nav class="flex justify-between items-center w-full px-container-padding py-4 max-w-7xl mx-auto">
        <div class="font-headline-md text-headline-md font-extrabold text-primary">
            E-Lib FT Uhamka
        </div>
        <div class="hidden md:flex items-center gap-8">
            <a class="text-primary font-body-md border-b-2 border-primary hover:scale-105 transition-transform duration-200" href="#">Catalog</a>
            <a class="text-on-surface-variant font-body-md hover:scale-105 transition-transform duration-200" href="login">Read Online</a>
        </div>
        <div class="flex items-center gap-4">
            <a href="/login">
                <button class="bg-primary text-on-primary px-6 py-2 rounded-full font-label-bold hover:scale-105 transition-transform duration-200 neo-brutalist-border shadow-[4px_4px_0px_0px_rgba(26,26,26,1)]">
                    Sign In
                </button>
            </a>
        </div>
    </nav>
</header>

<main class="max-w-7xl mx-auto px-container-padding pb-section-margin">
    <section class="py-16 md:py-24 text-center flex flex-col items-center">
        <div class="inline-block bg-accent-lime px-4 py-1 rounded-full neo-brutalist-border font-label-bold mb-6 rotate-[-2deg]">
            FAKULTAS TEKNIK UHAMKA
        </div>
        <h1 class="font-headline-xl text-headline-xl mb-6 max-w-4xl leading-none">
            Perpustakaan <span class="text-primary">FT Uhamka</span>
        </h1>
        <p class="font-body-lg text-body-lg max-w-2xl text-on-surface-variant mb-12">
            Akses ribuan literatur teknik, jurnal penelitian, dan sumber daya akademik dalam genggaman. Masa depan dimulai dari literasi digital yang kuat.
        </p>

        <div class="w-full max-w-3xl relative">
            <form action="{{ url('/daftarBuku') }}" method="GET" class="neo-brutalist-border bg-white rounded-lg p-2 flex items-center shadow-[8px_8px_0px_0px_rgba(68,20,229,1)]">
                <span class="material-symbols-outlined ml-4 text-primary" data-icon="search">search</span>
                <input name="search" class="flex-grow border-none focus:ring-0 px-4 py-4 text-body-lg font-body-md bg-transparent" placeholder="Search by title, author, or ISBN..." type="text"/>
                <button type="submit" class="bg-accent-pink text-white px-8 py-4 rounded-lg font-label-bold neo-brutalist-border hover:translate-x-1 hover:translate-y-1 transition-all duration-200">
                    SEARCH
                </button>
            </form>
            <div class="flex flex-wrap justify-center gap-3 mt-8">
                <span class="px-4 py-2 bg-surface-container-low neo-brutalist-border rounded-full text-label-bold cursor-pointer hover:bg-accent-lime transition-colors">#Engineering</span>
                <span class="px-4 py-2 bg-surface-container-low neo-brutalist-border rounded-full text-label-bold cursor-pointer hover:bg-accent-lime transition-colors">#Robotics</span>
                <span class="px-4 py-2 bg-surface-container-low neo-brutalist-border rounded-full text-label-bold cursor-pointer hover:bg-accent-lime transition-colors">#DataScience</span>
            </div>
        </div>
    </section>

    <section class="mt-section-margin">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="font-headline-lg text-headline-lg">Koleksi Terkini</h2>
                <p class="text-on-surface-variant font-body-md">Buku terbaru yang ditambahkan bulan ini</p>
            </div>
            <a href="{{ url('/login') }}" class="flex items-center gap-2 font-label-bold text-primary group">
                VIEW ALL CATALOG <span class="material-symbols-outlined group-hover:translate-x-2 transition-transform">arrow_forward</span>
            </a>
        </div>

        <div class="bento-grid">
            @if(isset($books) && $books->count() > 0)
                @foreach($books as $index => $book)
                    
                    @if($index == 0)
                        <div class="col-span-12 md:col-span-6 bg-white neo-brutalist-border rounded-lg overflow-hidden group hover:scale-[1.02] transition-all duration-300 shadow-[6px_6px_0px_0px_rgba(26,26,26,1)]">
                            <div class="flex flex-col md:flex-row h-full">
                                <div class="w-full md:w-1/2 relative min-h-[300px]">
                                    <img alt="{{ $book->judul }}" class="w-full h-full object-cover" src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://ui-avatars.com/api/?name='.urlencode($book->judul).'&background=random&size=400' }}"/>
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-accent-lime neo-brutalist-border px-3 py-1 rounded-full text-label-bold">NEW ARRIVAL</span>
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2 p-8 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 mb-4">
                                            @if($book->stok > 0)
                                                <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-[12px] font-bold">AVAILABLE</span>
                                            @else
                                                <span class="bg-error-container text-error px-3 py-1 rounded-full text-[12px] font-bold">OUT OF STOCK</span>
                                            @endif
                                        </div>
                                        <h3 class="font-headline-md text-headline-md mb-2 leading-tight">{{ $book->judul }}</h3>
                                        <p class="text-on-surface-variant mb-6">Oleh {{ $book->penulis }}</p>
                                        <p class="font-body-md line-clamp-3">{{ $book->deskripsi ?? 'Tidak ada deskripsi tersedia untuk buku ini.' }}</p>
                                    </div>
                                    <a href="/login" class="block text-center w-full bg-white text-navy neo-brutalist-border py-3 rounded-full font-label-bold hover:bg-accent-pink hover:text-white transition-colors mt-6">
                                        Pinjam Buku
                                    </a>
                                </div>
                            </div>
                        </div>

                    @elseif($index == 1)
                        <div class="col-span-12 md:col-span-3 bg-tertiary-fixed neo-brutalist-border rounded-lg p-6 group hover:scale-[1.05] transition-all duration-300 shadow-[6px_6px_0px_0px_rgba(26,26,26,1)] flex flex-col justify-between">
                            <div>
                                <div class="h-48 rounded-lg mb-4 neo-brutalist-border overflow-hidden">
                                    <img alt="{{ $book->judul }}" class="w-full h-full object-cover" src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://ui-avatars.com/api/?name='.urlencode($book->judul).'&background=random&size=400' }}"/>
                                </div>
                                @if($book->stok > 0)
                                    <span class="bg-primary text-on-primary px-2 py-0.5 rounded-full text-[10px] font-bold neo-brutalist-border inline-block mb-3">AVAILABLE</span>
                                @else
                                    <span class="bg-error-container text-on-error-container px-2 py-0.5 rounded-full text-[10px] font-bold neo-brutalist-border inline-block mb-3">BORROWED</span>
                                @endif
                                <h3 class="font-bold text-lg mb-1 leading-tight line-clamp-2">{{ $book->judul }}</h3>
                                <p class="text-on-surface-variant text-sm mb-4 line-clamp-1">{{ $book->penulis }}</p>
                            </div>
                            <a href="/login" class="block text-center w-full bg-white neo-brutalist-border py-2 rounded-full font-label-bold text-sm">
                                {{ $book->stok > 0 ? 'Pinjam Sekarang' : 'Waiting List' }}
                            </a>
                        </div>

                    @elseif($index == 2)
                        <div class="col-span-12 md:col-span-3 bg-accent-lime neo-brutalist-border rounded-lg p-6 group hover:scale-[1.05] transition-all duration-300 shadow-[6px_6px_0px_0px_rgba(26,26,26,1)] flex flex-col justify-between">
                            <div>
                                <div class="h-48 rounded-lg mb-4 neo-brutalist-border overflow-hidden">
                                    <img alt="{{ $book->judul }}" class="w-full h-full object-cover" src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://ui-avatars.com/api/?name='.urlencode($book->judul).'&background=random&size=400' }}"/>
                                </div>
                                @if($book->stok > 0)
                                    <span class="bg-primary text-on-primary px-2 py-0.5 rounded-full text-[10px] font-bold neo-brutalist-border inline-block mb-3">AVAILABLE</span>
                                @else
                                    <span class="bg-error-container text-on-error-container px-2 py-0.5 rounded-full text-[10px] font-bold neo-brutalist-border inline-block mb-3">BORROWED</span>
                                @endif
                                <h3 class="font-bold text-lg mb-1 leading-tight line-clamp-2">{{ $book->judul }}</h3>
                                <p class="text-navy text-sm mb-4 line-clamp-1">{{ $book->penulis }}</p>
                            </div>
                            <a href="/login" class="block text-center w-full bg-white neo-brutalist-border py-2 rounded-full font-label-bold text-sm">
                                {{ $book->stok > 0 ? 'Pinjam Sekarang' : 'Waiting List' }}
                            </a>
                        </div>
                    @endif

                    {{-- Insert Static Info Block After 3rd Book (Index 2) --}}
                    @if($index == 2 || ($books->count() < 3 && $loop->last))
                        <div class="col-span-12 md:col-span-4 bg-primary text-white neo-brutalist-border rounded-lg p-8 flex flex-col justify-center shadow-[6px_6px_0px_0px_rgba(255,51,204,1)]">
                            <h3 class="font-headline-md text-headline-md mb-4 leading-tight">Digital Repository</h3>
                            <p class="font-body-md opacity-90 mb-6">Akses skripsi, thesis, dan jurnal penelitian dosen FT Uhamka secara digital melalui portal Repository Uhamka.</p>
                            <a class="inline-flex items-center gap-2 font-label-bold text-accent-lime" href="#">
                                GO TO REPOSITORY <span class="material-symbols-outlined">launch</span>
                            </a>
                        </div>
                    @endif

                    @if($index == 3)
                        <div class="col-span-12 md:col-span-4 bg-white neo-brutalist-border rounded-lg p-6 group hover:scale-[1.05] transition-all duration-300 shadow-[6px_6px_0px_0px_rgba(26,26,26,1)] flex gap-6">
                            <div class="w-1/3 h-full rounded-lg neo-brutalist-border overflow-hidden">
                                <img alt="{{ $book->judul }}" class="w-full h-full object-cover" src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://ui-avatars.com/api/?name='.urlencode($book->judul).'&background=random&size=400' }}"/>
                            </div>
                            <div class="w-2/3 flex flex-col justify-between">
                                <div>
                                    @if($book->stok > 0)
                                        <span class="bg-primary text-on-primary px-2 py-0.5 rounded-full text-[10px] font-bold neo-brutalist-border inline-block mb-2">AVAILABLE</span>
                                    @else
                                        <span class="bg-error-container text-on-error-container px-2 py-0.5 rounded-full text-[10px] font-bold neo-brutalist-border inline-block mb-2">BORROWED</span>
                                    @endif
                                    <h3 class="font-bold text-lg mb-1 leading-tight line-clamp-2">{{ $book->judul }}</h3>
                                    <p class="text-on-surface-variant text-sm mb-4 line-clamp-1">{{ $book->penulis }}</p>
                                </div>
                                <a href="/login" class="block text-center w-full bg-surface-container-low neo-brutalist-border py-2 rounded-full font-label-bold text-sm hover:bg-accent-lime transition-colors">Details</a>
                            </div>
                        </div>

                    @elseif($index == 4)
                        <div class="col-span-12 md:col-span-4 bg-white neo-brutalist-border rounded-lg p-6 group hover:scale-[1.05] transition-all duration-300 shadow-[6px_6px_0px_0px_rgba(26,26,26,1)] flex gap-6">
                            <div class="w-1/3 h-full rounded-lg neo-brutalist-border overflow-hidden">
                                <img alt="{{ $book->judul }}" class="w-full h-full object-cover" src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://ui-avatars.com/api/?name='.urlencode($book->judul).'&background=random&size=400' }}"/>
                            </div>
                            <div class="w-2/3 flex flex-col justify-between">
                                <div>
                                    @if($book->stok > 0)
                                        <span class="bg-primary text-on-primary px-2 py-0.5 rounded-full text-[10px] font-bold neo-brutalist-border inline-block mb-2">AVAILABLE</span>
                                    @else
                                        <span class="bg-error-container text-on-error-container px-2 py-0.5 rounded-full text-[10px] font-bold neo-brutalist-border inline-block mb-2">BORROWED</span>
                                    @endif
                                    <h3 class="font-bold text-lg mb-1 leading-tight line-clamp-2">{{ $book->judul }}</h3>
                                    <p class="text-on-surface-variant text-sm mb-4 line-clamp-1">{{ $book->penulis }}</p>
                                </div>
                                <a href="/login" class="block text-center w-full bg-surface-container-low neo-brutalist-border py-2 rounded-full font-label-bold text-sm hover:bg-accent-pink hover:text-white transition-colors">Details</a>
                            </div>
                        </div>
                    @endif

                @endforeach
            @else
                <div class="col-span-12 p-12 bg-white neo-brutalist-border rounded-lg text-center shadow-[6px_6px_0px_0px_rgba(26,26,26,1)]">
                    <span class="material-symbols-outlined text-6xl text-outline mb-4">menu_book</span>
                    <h3 class="text-2xl font-bold text-text-navy">Belum ada buku tersedia</h3>
                    <p class="text-on-surface-variant mt-2">Koleksi buku sedang dalam proses pembaruan.</p>
                </div>
            @endif
        </div>
    </section>

    <section class="mt-section-margin grid grid-cols-1 md:grid-cols-3 gap-gap-default">
        <div class="bg-accent-pink text-white p-8 rounded-lg neo-brutalist-border shadow-[4px_4px_0px_0px_rgba(26,26,26,1)]">
            <div class="text-headline-lg font-headline-lg mb-2">12k+</div>
            <div class="font-label-bold text-lg opacity-80">Koleksi Buku Fisik</div>
        </div>
        <div class="bg-accent-lime text-text-navy p-8 rounded-lg neo-brutalist-border shadow-[4px_4px_0px_0px_rgba(26,26,26,1)]">
            <div class="text-headline-lg font-headline-lg mb-2">5k+</div>
            <div class="font-label-bold text-lg opacity-80">Jurnal & E-Book</div>
        </div>
        <div class="bg-white p-8 rounded-lg neo-brutalist-border shadow-[4px_4px_0px_0px_rgba(26,26,26,1)]">
            <div class="text-headline-lg font-headline-lg mb-2 text-primary">24/7</div>
            <div class="font-label-bold text-lg text-on-surface-variant">Akses Online</div>
        </div>
    </section>
</main>

<footer class="bg-text-navy text-white pt-16 pb-8 mt-12">
    <div class="max-w-7xl mx-auto px-container-padding">
        <div class="flex flex-col md:flex-row justify-between items-start gap-12 mb-16">
            <div class="max-w-sm">
                <div class="text-headline-md font-headline-md font-extrabold text-accent-lime mb-6">
                    E-Lib FT Uhamka
                </div>
                <p class="opacity-70 font-body-md mb-8">
                    Pusat sumber daya informasi digital Fakultas Teknik Universitas Muhammadiyah Prof. DR. HAMKA. 
                </p>
                <div class="flex gap-4">
                    <a class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-primary transition-colors neo-brutalist-border" href="#">
                        <span class="material-symbols-outlined">share</span>
                    </a>
                    <a class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-primary transition-colors neo-brutalist-border" href="#">
                        <span class="material-symbols-outlined">mail</span>
                    </a>
                    <a class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-primary transition-colors neo-brutalist-border" href="#">
                        <span class="material-symbols-outlined">public</span>
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-12">
                <div>
                    <h4 class="font-label-bold text-accent-pink mb-6 uppercase">Resources</h4>
                    <ul class="space-y-4 opacity-70">
                        <li><a class="hover:text-accent-lime" href="#">E-Books</a></li>
                        <li><a class="hover:text-accent-lime" href="#">Physical Catalog</a></li>
                        <li><a class="hover:text-accent-lime" href="#">Journals</a></li>
                        <li><a class="hover:text-accent-lime" href="#">Repository</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-label-bold text-accent-pink mb-6 uppercase">Support</h4>
                    <ul class="space-y-4 opacity-70">
                        <li><a class="hover:text-accent-lime" href="#">Help Center</a></li>
                        <li><a class="hover:text-accent-lime" href="#">How to Borrow</a></li>
                        <li><a class="hover:text-accent-lime" href="#">Rules & Policies</a></li>
                        <li><a class="hover:text-accent-lime" href="#">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-span-2 md:col-span-1">
                    <h4 class="font-label-bold text-accent-pink mb-6 uppercase">Newsletter</h4>
                    <p class="text-sm opacity-70 mb-4">Dapatkan info buku terbaru langsung di email Anda.</p>
                    <div class="flex neo-brutalist-border rounded-lg overflow-hidden bg-white/5 p-1">
                        <input class="bg-transparent border-none focus:ring-0 flex-grow px-3" placeholder="Email" type="email"/>
                        <button class="bg-accent-lime text-navy px-4 py-2 rounded-lg font-label-bold">JOIN</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4 opacity-50 text-sm">
            <p>© 2024 E-Lib FT Uhamka. All rights reserved.</p>
            <div class="flex gap-8">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Micro-interaction: Smooth scroll for links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Search Bar focus effect
    const searchInput = document.querySelector('input[type="text"]');
    const searchContainer = searchInput?.parentElement;
    
    if(searchInput && searchContainer) {
        searchInput.addEventListener('focus', () => {
            searchContainer.classList.add('scale-[1.02]');
            searchContainer.style.boxShadow = '12px 12px 0px 0px rgba(68,20,229,1)';
        });
        searchInput.addEventListener('blur', () => {
            searchContainer.classList.remove('scale-[1.02]');
            searchContainer.style.boxShadow = '8px 8px 0px 0px rgba(68,20,229,1)';
        });
    }
</script>
</body>
</html>