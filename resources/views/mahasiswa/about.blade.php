<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>E-Lib FT Uhamka | Public Book Catalog</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "accent-lime": "#CCFF33",
                    "secondary-fixed-dim": "#a8d700",
                    "inverse-surface": "#313030",
                    "background-cream": "#FDFBF5",
                    "on-tertiary-fixed-variant": "#87006b",
                    "surface-container-low": "#f6f3f2",
                    "primary-fixed": "#e4dfff",
                    "on-primary": "#ffffff",
                    "surface-bright": "#fcf9f8",
                    "tertiary-fixed-dim": "#ffaede",
                    "on-secondary-fixed-variant": "#3b4d00",
                    "tertiary-container": "#bc0095",
                    "on-primary-fixed": "#170065",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary": "#ffffff",
                    "primary": "#4414e5",
                    "text-navy": "#1A1A1A",
                    "surface-variant": "#e5e2e1",
                    "error": "#ba1a1a",
                    "on-secondary-container": "#546d00",
                    "surface-tint": "#5636f6",
                    "surface-container-highest": "#e5e2e1",
                    "on-primary-container": "#e4dfff",
                    "tertiary": "#920073",
                    "surface-dim": "#dcd9d9",
                    "on-secondary": "#ffffff",
                    "on-surface": "#1c1b1b",
                    "on-error": "#ffffff",
                    "secondary": "#4f6600",
                    "inverse-on-surface": "#f3f0ef",
                    "accent-pink": "#FF33CC",
                    "surface-container": "#f0eded",
                    "secondary-fixed": "#c2f425",
                    "on-error-container": "#93000a",
                    "primary-fixed-dim": "#c7bfff",
                    "on-secondary-fixed": "#161f00",
                    "error-container": "#ffdad6",
                    "background": "#fcf9f8",
                    "primary-container": "#5d3ffc",
                    "surface": "#fcf9f8",
                    "surface-container-high": "#eae7e7",
                    "outline": "#787588",
                    "on-background": "#1c1b1b",
                    "on-tertiary-fixed": "#3b002d",
                    "tertiary-fixed": "#ffd8ec",
                    "secondary-container": "#c2f425",
                    "on-surface-variant": "#474556",
                    "outline-variant": "#c8c4d9",
                    "on-primary-fixed-variant": "#3d00dd",
                    "inverse-primary": "#c7bfff",
                    "on-tertiary-container": "#ffd8ec"
            },
            "borderRadius": {
                    "DEFAULT": "1rem",
                    "lg": "2rem",
                    "xl": "3rem",
                    "full": "9999px"
            },
            "spacing": {
                    "section-margin": "80px",
                    "gap-default": "24px",
                    "container-padding": "32px",
                    "gap-large": "40px"
            },
            "fontFamily": {
                    "body-md": ["Plus Jakarta Sans"],
                    "headline-lg": ["Plus Jakarta Sans"],
                    "label-bold": ["Plus Jakarta Sans"],
                    "headline-md": ["Plus Jakarta Sans"],
                    "headline-xl": ["Plus Jakarta Sans"],
                    "body-lg": ["Plus Jakarta Sans"]
            },
            "fontSize": {
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.01em", "fontWeight": "800"}],
                    "label-bold": ["14px", {"lineHeight": "1.2", "fontWeight": "700"}],
                    "headline-md": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                    "headline-xl": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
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
        body {
            background-color: #FDFBF5;
        }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }
        .book-card {
            border: 2px solid #1c1b1b;
            border-radius: 2rem;
            transition: transform 0.2s ease-in-out;
        }
        .book-card:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body class="font-body-md text-on-background selection:bg-accent-lime">

<header class="w-full top-0 sticky z-50 bg-background-cream border-b-2 border-on-background">
    <div class="flex justify-between items-center px-container-padding py-4 w-full max-w-7xl mx-auto">
        <div class="font-headline-md text-headline-md font-extrabold text-on-background">
            E-Lib FT Uhamka
        </div>
        <nav class="hidden md:flex gap-8 items-center">
            <a class="text-primary font-bold border-b-2 border-primary font-body-md text-body-md hover:scale-105 transition-transform duration-200" href="#">Catalog</a>
            <a class="text-on-surface-variant font-body-md text-body-md hover:text-primary transition-colors hover:scale-105 duration-200" href="research">Research</a>
            <a class="text-on-surface-variant font-body-md text-body-md hover:text-primary transition-colors hover:scale-105 duration-200" href="#">About</a>
        </nav>
        <a href="dashboardMhs" class="bg-primary text-on-primary px-6 py-2 rounded-full font-label-bold text-label-bold hover:scale-105 transition-transform">Home</a>
    </div>
</header>

<main class="max-w-7xl mx-auto px-container-padding pb-section-margin">
    <section class="py-16 md:py-24 flex flex-col items-center text-center">
        <h1 class="font-headline-xl text-headline-xl mb-8">
            The Gateway to <span class="text-primary italic">Knowledge.</span>
        </h1>
        <div class="w-full max-w-3xl relative">
            <input class="w-full h-20 px-8 rounded-xl border-2 border-on-background text-body-lg font-body-lg focus:ring-4 focus:ring-accent-lime outline-none shadow-[8px_8px_0px_0px_rgba(28,27,27,1)] transition-all" placeholder="Search by title, author, or ISBN..." type="text"/>
            <button class="absolute right-4 top-1/2 -translate-y-1/2 bg-accent-lime p-4 rounded-full border-2 border-on-background hover:scale-110 transition-transform">
                <span class="material-symbols-outlined text-on-background" data-icon="search">search</span>
            </button>
        </div>
        <div class="mt-12 flex flex-wrap justify-center gap-4">
            <button class="bg-accent-lime text-on-background px-6 py-3 rounded-full border-2 border-on-background font-label-bold text-label-bold hover:scale-105 transition-all">Engineering</button>
            <button class="bg-white text-on-background px-6 py-3 rounded-full border-2 border-on-background font-label-bold text-label-bold hover:bg-accent-lime hover:scale-105 transition-all">Fiction</button>
            <button class="bg-white text-on-background px-6 py-3 rounded-full border-2 border-on-background font-label-bold text-label-bold hover:bg-accent-lime hover:scale-105 transition-all">Science</button>
            <button class="bg-white text-on-background px-6 py-3 rounded-full border-2 border-on-background font-label-bold text-label-bold hover:bg-accent-lime hover:scale-105 transition-all">Technology</button>
            <button class="bg-white text-on-background px-6 py-3 rounded-full border-2 border-on-background font-label-bold text-label-bold hover:bg-accent-lime hover:scale-105 transition-all">Mathematics</button>
        </div>
    </section>

    <div class="bento-grid">
        
        @forelse ($books as $book)
            
            @if ($loop->first)
                {{-- 1. Tampilan untuk Buku Pertama (Large Featured Card) --}}
                <div class="col-span-12 md:col-span-8 bg-white book-card overflow-hidden flex flex-col md:flex-row">
                    <div class="md:w-1/2 h-80 md:h-auto overflow-hidden border-b-2 md:border-b-0 md:border-r-2 border-on-background">
                        <img class="w-full h-full object-cover" alt="Cover {{ $book->title }}" src="{{ asset('storage/' . $book->cover_image) }}"/>
                    </div>
                    <div class="md:w-1/2 flex flex-col justify-between p-6">
                        <div>
                            @if ($book->status == 'Tersedia')
                                <span class="bg-accent-lime text-on-background px-4 py-1 rounded-full border-2 border-on-background font-label-bold text-label-bold inline-block mb-4">Tersedia</span>
                            @else
                                <span class="bg-on-surface-variant text-white px-4 py-1 rounded-full border-2 border-on-background font-label-bold text-label-bold inline-block mb-4">Dipinjam</span>
                            @endif
                            <h2 class="font-headline-md text-headline-md mb-2">{{ $book->title }}</h2>
                            <p class="text-on-surface-variant font-body-md mb-6">By {{ $book->author }}</p>
                        </div>
                        
                        <div>
                            @if ($book->status == 'Tersedia')
                                {{-- Tombol diubah jadi tautan membuka file PDF --}}
                                <a href="{{ asset('storage/' . $book->pdf_file) }}" target="_blank" class="bg-accent-lime w-full py-4 rounded-full border-2 border-on-background font-label-bold text-label-bold hover:scale-105 transition-all shadow-[4px_4px_0px_0px_rgba(28,27,27,1)] block text-center">
                                    Baca / Unduh PDF
                                </a>
                            @else
                                <button class="w-full py-4 rounded-full border-2 border-on-background font-label-bold text-label-bold bg-surface-variant cursor-not-allowed opacity-60 text-center" disabled>
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                {{-- 2. Tampilan Buku Kedua dan Seterusnya (Normal Card) --}}
                <div class="col-span-12 md:col-span-4 bg-white book-card p-6 flex flex-col">
                    <div class="h-64 mb-6 rounded-lg overflow-hidden border-2 border-on-background">
                        <img class="w-full h-full object-cover" alt="Cover {{ $book->title }}" src="{{ asset('storage/' . $book->cover_image) }}"/>
                    </div>
                    
                    @if ($book->status == 'Tersedia')
                        <span class="bg-accent-lime text-on-background px-3 py-1 rounded-full border-2 border-on-background font-label-bold text-[12px] inline-block mb-3 self-start">Tersedia</span>
                    @else
                        <span class="bg-on-surface-variant text-white px-3 py-1 rounded-full border-2 border-on-background font-label-bold text-[12px] inline-block mb-3 self-start">Dipinjam</span>
                    @endif
                    
                    <h3 class="font-headline-md text-[24px] mb-1">{{ $book->title }}</h3>
                    <p class="text-on-surface-variant font-body-md mb-6">By {{ $book->author }}</p>
                    
                    <div class="mt-auto">
                        @if ($book->status == 'Tersedia')
                            {{-- Tombol diubah jadi tautan membuka file PDF --}}
                            <a href="{{ asset('storage/' . $book->pdf_file) }}" target="_blank" class="bg-accent-lime w-full py-3 rounded-full border-2 border-on-background font-label-bold text-label-bold hover:scale-105 transition-all shadow-[4px_4px_0px_0px_rgba(28,27,27,1)] block text-center">
                                Baca / Unduh PDF
                            </a>
                        @else
                            <button class="w-full py-3 rounded-full border-2 border-on-background font-label-bold text-label-bold bg-surface-variant cursor-not-allowed opacity-60 text-center" disabled>
                                Tidak Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            @endif

        @empty
            <div class="col-span-12 text-center py-12 bg-white book-card p-6">
                <p class="text-on-surface-variant font-body-lg">Belum ada data buku di database.</p>
            </div>
        @endforelse

        {{-- 3. Card Request a Book --}}
        <div class="col-span-12 md:col-span-4 bg-white book-card p-6 flex flex-col border-dashed border-primary">
            <div class="h-64 mb-6 rounded-lg overflow-hidden border-2 border-on-background bg-primary-fixed-dim flex items-center justify-center">
                <span class="material-symbols-outlined text-[64px] text-primary" data-icon="book_5">book_5</span>
            </div>
            <h3 class="font-headline-md text-[24px] mb-1 text-primary">Request a Book</h3>
            <p class="text-on-surface-variant font-body-md mb-6">Cant find what you're looking for? Let us know!</p>
            <div class="mt-auto">
                <button class="bg-primary text-white w-full py-3 rounded-full border-2 border-on-background font-label-bold text-label-bold hover:scale-105 transition-all shadow-[4px_4px_0px_0px_rgba(28,27,27,1)]">
                    Make Request
                </button>
            </div>
        </div>

    </div>
</main>

<footer class="w-full rounded-t-lg bg-surface-container-highest border-t-2 border-on-background">
    <div class="flex flex-col md:flex-row justify-between items-center px-container-padding py-gap-large w-full max-w-7xl mx-auto pt-6">
        <div class="mb-8 md:mb-0">
            <span class="font-headline-md text-headline-md font-extrabold text-primary">E-Lib FT Uhamka</span>
            <p class="mt-2 text-on-surface font-body-md max-w-xs">Building the future of digital learning at Faculty of Technology, Uhamka.</p>
        </div>
        <div class="flex flex-wrap justify-center gap-8">
            <a class="text-on-surface-variant font-body-md text-body-md hover:text-primary transition-colors hover:scale-105 duration-200" href="#">Catalog</a>
            <a class="text-on-surface-variant font-body-md text-body-md hover:text-primary transition-colors hover:scale-105 duration-200" href="#">Research</a>
            <a class="text-on-surface-variant font-body-md text-body-md hover:text-primary transition-colors hover:scale-105 duration-200" href="#">About</a>
            <a class="text-on-surface-variant font-body-md text-body-md hover:text-primary transition-colors hover:scale-105 duration-200" href="#">Contact Us</a>
            <a class="text-on-surface-variant font-body-md text-body-md hover:text-primary transition-colors hover:scale-105 duration-200" href="#">Privacy Policy</a>
        </div>
    </div>
    <div class="w-full text-center py-6 border-t border-outline-variant">
        <p class="font-body-md text-body-md text-on-surface-variant">© 2024 E-Lib FT Uhamka (LibraPlay). All rights reserved.</p>
    </div>
</footer>

<script>
    const searchInput = document.querySelector('input');
    searchInput.addEventListener('focus', () => {
        searchInput.parentElement.style.transform = 'translateY(-4px)';
    });
    searchInput.addEventListener('blur', () => {
        searchInput.parentElement.style.transform = 'translateY(0px)';
    });

    document.querySelectorAll('.book-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.boxShadow = '12px 12px 0px 0px rgba(28,27,27,1)';
        });
        card.addEventListener('mouseleave', () => {
            card.style.boxShadow = 'none';
        });
    });
</script>
</body>
</html>