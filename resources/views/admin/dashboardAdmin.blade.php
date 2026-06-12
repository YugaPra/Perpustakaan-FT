<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Admin Dashboard | E-Lib FT Uhamka</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        /* Konfigurasi Tailwind kamu tetap sama persis seperti yang kamu kirim... */
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "tertiary-fixed": "#ffd8ec", "inverse-surface": "#313030", "on-tertiary": "#ffffff", "error-container": "#ffdad6", "surface-container-lowest": "#ffffff", "outline": "#787588", "background": "#fcf9f8", "text-navy": "#1A1A1A", "surface-dim": "#dcd9d9", "accent-pink": "#FF33CC", "background-cream": "#FDFBF5", "on-tertiary-fixed-variant": "#87006b", "surface-container-high": "#eae7e7", "on-tertiary-container": "#ffd8ec", "secondary": "#4f6600", "tertiary": "#920073", "on-surface-variant": "#474556", "on-secondary-container": "#546d00", "on-error": "#ffffff", "primary-fixed-dim": "#c7bfff", "primary-fixed": "#e4dfff", "surface-container-highest": "#e5e2e1", "surface-container-low": "#f6f3f2", "outline-variant": "#c8c4d9", "accent-lime": "#CCFF33", "on-surface": "#1c1b1b", "tertiary-container": "#bc0095", "primary": "#4414e5", "on-secondary-fixed": "#161f00", "on-background": "#1c1b1b", "tertiary-fixed-dim": "#ffaede", "on-secondary": "#ffffff", "on-primary-fixed-variant": "#3d00dd", "secondary-fixed-dim": "#a8d700", "surface-variant": "#e5e2e1", "surface-tint": "#5636f6", "inverse-on-surface": "#f3f0ef", "on-primary-container": "#e4dfff", "primary-container": "#5d3ffc", "error": "#ba1a1a", "on-error-container": "#93000a", "surface-container": "#f0eded", "surface": "#fcf9f8", "secondary-container": "#c2f425", "surface-bright": "#fcf9f8", "on-tertiary-fixed": "#3b002d", "on-primary": "#ffffff", "on-primary-fixed": "#170065", "inverse-primary": "#c7bfff", "secondary-fixed": "#c2f425", "on-secondary-fixed-variant": "#3b4d00"
                    },
                    borderRadius: { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" },
                    spacing: { "gap-large": "40px", "section-margin": "80px", "container-padding": "32px", "gap-default": "24px" },
                    fontFamily: { "headline-lg": ["Plus Jakarta Sans"], "headline-md": ["Plus Jakarta Sans"], "label-bold": ["Plus Jakarta Sans"], "headline-xl": ["Plus Jakarta Sans"], "body-lg": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"] }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        body { background-color: #FDFBF5; color: #1A1A1A; font-family: 'Plus Jakarta Sans', sans-serif; }
        .bento-shadow { box-shadow: 8px 8px 0px 0px rgba(26, 26, 26, 0.05); }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #FDFBF5; }
        ::-webkit-scrollbar-thumb { background: #4414e5; border-radius: 10px; }
    </style>
</head>
<body class="bg-background-cream text-text-navy">

<aside class="fixed left-0 top-0 h-full w-64 border-r-2 border-on-surface bg-primary dark:bg-primary-container flex flex-col p-6 gap-gap-default z-50">
    <div class="mb-8">
        <h1 class="font-headline-md text-headline-md font-black text-on-primary">Admin Panel</h1>
        <p class="text-on-primary/70 font-label-bold text-label-bold">FT Uhamka Library</p>
    </div>
    <nav class="flex flex-col gap-2 flex-grow">
        <a href="/dashboardAdmin" class="bg-accent-lime text-text-navy rounded-DEFAULT font-bold flex items-center gap-3 p-3 transition-transform duration-200 hover:scale-105">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-label-bold text-label-bold">Dashboard</span>
        </a>
        <a href="/daftarBuku" class="text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
            <span class="material-symbols-outlined">menu_book</span> Books
        </a>
        <a href="/daftarPeminjaman" class="text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
            <span class="material-symbols-outlined">currency_exchange</span>
            <span class="font-label-bold text-label-bold">Loans</span>
        </a>
        <a href="/members" class="text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
            <span class="material-symbols-outlined">group</span>
            <span class="font-label-bold text-label-bold">Members</span>
        </a>
        <a href="/setings" class="text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT transition-transform duration-200 hover:scale-105">
            <span class="material-symbols-outlined">settings</span>
            <span class="font-label-bold text-label-bold">Settings</span>
        </a>
    </nav>
    <div class="mt-auto border-t border-on-primary/20 pt-6">
        <form action="{{ route('logout') }}" method="POST" class="mb-4">
            @csrf
            <button type="submit" class="w-full text-left text-on-primary/80 flex items-center gap-3 p-3 hover:bg-on-primary/10 rounded-DEFAULT">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-label-bold text-label-bold">Logout</span>
            </button>
        </form>

        <div class="flex items-center gap-3 px-3">
            <div class="w-10 h-10 rounded-full bg-accent-pink flex items-center justify-center text-white font-bold border-2 border-on-surface uppercase">
                {{ substr($admin->name, 0, 2) }}
            </div>
            <div>
                <p class="text-on-primary text-sm font-bold">{{ $admin->name }}</p>
                <p class="text-on-primary/60 text-xs">FT Uhamka</p>
            </div>
        </div>
    </div>
</aside>

<main class="ml-64 min-h-screen p-container-padding flex flex-col gap-gap-large">
    
    <header class="flex justify-between items-center w-full max-w-7xl mx-auto">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Dashboard Overview</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Real-time statistics for E-Lib FT Uhamka Management.</p>
        </div>
    </header>

    <section class="grid grid-cols-12 gap-gap-default max-w-7xl w-full mx-auto">
        
        <div class="col-span-12 md:col-span-4 bg-white border-2 border-text-navy rounded-lg p-container-padding flex flex-col justify-between relative overflow-hidden group hover:bg-primary-fixed-dim transition-colors duration-300">
            <div class="relative z-10">
                <p class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-widest mb-2">Total Collection</p>
                <h3 class="font-headline-xl text-headline-xl text-text-navy">{{ number_format($totalBooks) }}</h3>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <span class="material-symbols-outlined !text-[120px]">menu_book</span>
            </div>
        </div>

        <div class="col-span-12 md:col-span-4 bg-accent-pink text-white border-2 border-text-navy rounded-lg p-container-padding flex flex-col justify-between relative overflow-hidden group">
            <div class="relative z-10">
                <p class="font-label-bold text-label-bold text-white/80 uppercase tracking-widest mb-2">Active Loans</p>
                <h3 class="font-headline-xl text-headline-xl">{{ number_format($activeLoans) }}</h3>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-20">
                <span class="material-symbols-outlined !text-[120px]">currency_exchange</span>
            </div>
        </div>

        <div class="col-span-12 md:col-span-4 bg-primary text-white border-2 border-text-navy rounded-lg p-container-padding flex flex-col justify-between relative overflow-hidden group">
            <div class="relative z-10">
                <p class="font-label-bold text-label-bold text-white/80 uppercase tracking-widest mb-2">Active Members</p>
                <h3 class="font-headline-xl text-headline-xl">{{ number_format($activeMembers) }}</h3>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-20">
                <span class="material-symbols-outlined !text-[120px]">group</span>
            </div>
        </div>
    </section>

    <section class="max-w-7xl w-full mx-auto bg-white border-2 border-text-navy rounded-xl overflow-hidden bento-shadow">
        <div class="p-8 border-b-2 border-text-navy flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-surface-container-low">
            <div>
                <h3 class="font-headline-md text-headline-md text-text-navy">Book Inventory</h3>
                <p class="text-on-surface-variant">Manage and organize the library's physical collection.</p>
            </div>
            <!-- <div class="flex gap-4 w-full md:w-auto">
                <a href="/tambahBuku" class="bg-primary text-white p-3 rounded-full border-2 border-text-navy hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">add</span>
                </a>
            </div> -->
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-background-cream border-b-2 border-text-navy">
                        <th class="px-8 py-6 font-label-bold text-label-bold text-text-navy">TITLE & AUTHOR</th>
                        <th class="px-8 py-6 font-label-bold text-label-bold text-text-navy">ISBN</th>
                        <th class="px-8 py-6 font-label-bold text-label-bold text-text-navy">CATEGORY</th>
                        <th class="px-8 py-6 font-label-bold text-label-bold text-text-navy">STOCK</th>
                        <th class="px-8 py-6 font-label-bold text-label-bold text-text-navy">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline/20">
                    
                    @forelse($books as $book)
                    <tr class="hover:bg-background transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-16 bg-primary-fixed border border-text-navy rounded flex-shrink-0 flex items-center justify-center text-primary overflow-hidden">
                                    <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://ui-avatars.com/api/?name='.urlencode($book->judul).'&background=random&color=fff' }}" class="w-full h-full object-cover" alt="Cover">
                                </div>
                                <div>
                                    <p class="font-bold text-text-navy">{{ $book->judul }}</p>
                                    <p class="text-sm text-on-surface-variant">{{ $book->penulis }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 font-mono text-sm">{{ $book->isbn }}</td>
                        <td class="px-8 py-6">
                            <span class="bg-primary-fixed text-primary px-3 py-1 rounded-full text-xs font-bold border border-primary/20">{{ $book->kategori }}</span>
                        </td>
                        <td class="px-8 py-6 font-bold">{{ $book->stok }}</td>
                        <td class="px-8 py-6">
                            @if($book->stok > 0)
                                <div class="flex items-center gap-2 text-secondary font-bold text-sm">
                                    <div class="w-2 h-2 rounded-full bg-secondary"></div> In Stock
                                </div>
                            @else
                                <div class="flex items-center gap-2 text-error font-bold text-sm">
                                    <div class="w-2 h-2 rounded-full bg-error"></div> Out of Stock
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center font-bold text-on-surface-variant">Belum ada buku di perpustakaan.</td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
        <div class="p-8 border-t-2 border-text-navy flex justify-between items-center bg-surface-container-low">
            <a href="/daftarBuku" class="text-sm text-primary font-bold hover:underline">Lihat Semua Buku &rarr;</a>
        </div>
    </section>

    <section class="grid grid-cols-12 gap-gap-default max-w-7xl w-full mx-auto pb-10">
        </section>

</main>

<script>
    document.querySelectorAll('.bento-shadow').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translate(-4px, -4px)';
            card.style.boxShadow = '12px 12px 0px 0px rgba(26, 26, 26, 1)';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translate(0px, 0px)';
            card.style.boxShadow = '8px 8px 0px 0px rgba(26, 26, 26, 0.05)';
        });
        card.style.transition = 'all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
    });
</script>
</body>
</html>