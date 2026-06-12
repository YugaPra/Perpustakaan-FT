<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>E-Lib FT Uhamka - User Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        /* Konfigurasi Tailwind kamu tetap dipertahankan */
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "secondary": "#4f6600", "on-secondary-fixed": "#161f00", "secondary-fixed": "#c2f425", "primary-fixed": "#e4dfff", "tertiary-fixed-dim": "#ffaede", "surface-container-low": "#f6f3f2", "background-cream": "#FDFBF5", "surface-tint": "#5636f6", "on-tertiary-container": "#ffd8ec", "primary-container": "#5d3ffc", "inverse-on-surface": "#f3f0ef", "on-error": "#ffffff", "inverse-primary": "#c7bfff", "primary-fixed-dim": "#c7bfff", "surface-container-highest": "#e5e2e1", "surface": "#fcf9f8", "error-container": "#ffdad6", "on-secondary-container": "#546d00", "surface-dim": "#dcd9d9", "on-primary-container": "#e4dfff", "surface-bright": "#fcf9f8", "tertiary-container": "#bc0095", "text-navy": "#1A1A1A", "on-tertiary-fixed-variant": "#87006b", "on-secondary-fixed-variant": "#3b4d00", "primary": "#4414e5", "outline": "#787588", "secondary-container": "#c2f425", "on-tertiary-fixed": "#3b002d", "on-tertiary": "#ffffff", "tertiary-fixed": "#ffd8ec", "surface-container": "#f0eded", "on-error-container": "#93000a", "secondary-fixed-dim": "#a8d700", "on-surface": "#1c1b1b", "on-surface-variant": "#474556", "on-background": "#1c1b1b", "outline-variant": "#c8c4d9", "on-primary-fixed": "#170065", "on-primary-fixed-variant": "#3d00dd", "inverse-surface": "#313030", "surface-variant": "#e5e2e1", "background": "#fcf9f8", "on-secondary": "#ffffff", "accent-lime": "#CCFF33", "surface-container-lowest": "#ffffff", "on-primary": "#ffffff", "tertiary": "#920073", "accent-pink": "#FF33CC", "surface-container-high": "#eae7e7", "error": "#ba1a1a"
                    },
                    borderRadius: { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" },
                    spacing: { "gap-large": "40px", "section-margin": "80px", "container-padding": "32px", "gap-default": "24px" },
                    fontFamily: { "headline-lg": ["Plus Jakarta Sans"], "headline-xl": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"], "headline-md": ["Plus Jakarta Sans"], "label-bold": ["Plus Jakarta Sans"], "body-lg": ["Plus Jakarta Sans"] }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .notification-dropdown { box-shadow: 0 10px 40px -10px rgba(26, 26, 26, 0.15); }
        body { background-color: #FDFBF5; }
    </style>
</head>
<body class="font-body-md text-on-background">

<header class="bg-background-cream dark:bg-background border-b-2 border-on-surface dark:border-outline sticky top-0 z-50">
    <nav class="flex justify-between items-center w-full px-container-padding py-4 max-w-7xl mx-auto">
        <div class="font-headline-md text-headline-md font-extrabold text-primary dark:text-inverse-primary">
            E-Lib FT Uhamka
        </div>
        <div class="hidden md:flex items-center gap-8 font-body-md text-body-md">
            <a class="text-on-surface-variant hover:scale-105 transition-transform duration-200" href="/catalog">Catalog</a>
            <a class="text-on-surface-variant hover:scale-105 transition-transform duration-200" href="/research">Read Online</a>
            <a class="text-on-surface-variant hover:scale-105 transition-transform duration-200" href="/riwayatPinjam">Riwayat</a>
        </div>
        <div class="flex items-center gap-6 relative">
            <!-- <button class="relative p-2 rounded-full hover:bg-primary/10 transition-colors duration-200 text-primary" onclick="toggleNotifications()">
                <span class="material-symbols-outlined text-[28px]">notifications</span>
            </button> -->
            
            <form action="{{ route('logout') }}" method="POST" class="hidden md:block">
                @csrf
                <button type="submit" class="py-2 px-6 rounded-full bg-primary text-white font-label-bold text-label-bold hover:scale-105 transition-transform duration-200">
                    LogOut
                </button>
            </form>
        </div>
    </nav>
</header>

<main class="max-w-7xl mx-auto px-container-padding py-10">
    <div class="grid grid-cols-12 gap-gap-default">
        
        <div class="col-span-12 lg:col-span-8 h-[400px] bg-primary rounded-lg overflow-hidden relative p-container-padding flex flex-col justify-end group">
            <div class="absolute inset-0 opacity-40 bg-gradient-to-t from-primary via-transparent to-transparent z-10"></div>
            <img class="absolute inset-0 w-full h-full object-cover grayscale transition-all duration-700 group-hover:grayscale-0 group-hover:scale-110" src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=2070&auto=format&fit=crop" alt="Library"/>
            <div class="relative z-20">
                <h1 class="font-headline-xl text-headline-xl text-white mb-4">Welcome back,<br/>{{ explode(' ', $user->name)[0] }}</h1>
                <p class="font-body-lg text-body-lg text-primary-fixed max-w-lg">Access over 50,000 digital resources and academic papers in our newest collection.</p>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-4 bg-white rounded-lg p-container-padding border-2 border-on-surface flex flex-col justify-center items-center text-center">
            <div class="w-24 h-24 rounded-full border-4 border-accent-lime overflow-hidden mb-4">
                <img class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4414e5&color=fff&size=150" alt="Profile"/>
            </div>
            <h2 class="font-headline-md text-headline-md text-text-navy">{{ $user->name }}</h2>
            <p class="text-on-surface-variant mb-6 font-body-md uppercase tracking-wider text-sm">{{ $user->role }}</p>
            <div class="flex gap-4">
                <div class="bg-secondary-container px-4 py-2 rounded-full text-on-secondary-container font-label-bold text-label-bold">
                    Status: {{ ucfirst($user->status) }}
                </div>
            </div>
        </div>

        <div class="col-span-12 md:col-span-4 lg:col-span-3 bg-accent-lime rounded-lg p-8 flex flex-col justify-between hover:rotate-2 transition-transform cursor-pointer">
            <span class="material-symbols-outlined text-4xl text-text-navy">auto_stories</span>
            <div>
                <p class="text-6xl font-extrabold text-text-navy">{{ $totalLoans ?? 0 }}</p>
                <p class="font-label-bold text-label-bold text-text-navy/60 uppercase">Books Borrowed</p>
            </div>
        </div>

        <div class="col-span-12 md:col-span-4 lg:col-span-3 bg-accent-pink rounded-lg p-8 flex flex-col justify-between hover:-rotate-2 transition-transform cursor-pointer">
            <span class="material-symbols-outlined text-4xl text-white">science</span>
            <div>
                <p class="text-6xl font-extrabold text-white">{{ $activeLoans ?? 0 }}</p>
                <p class="font-label-bold text-label-bold text-white/80 uppercase">Active Loans</p>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-6 bg-surface-container-low rounded-lg p-8 border-2 border-outline-variant">
            <div class="flex justify-between items-center mb-8">
                <h2 class="font-headline-md text-headline-md text-text-navy">My Activity</h2>
                <a href="/riwayatPinjam" class="p-2 rounded-full border-2 border-primary text-primary hover:bg-primary hover:text-white transition-all">
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
            <div class="space-y-6">
                
                @forelse($recentActivities as $activity)
                <div class="flex items-center gap-6 group cursor-pointer">
                    <div class="w-12 h-16 bg-white rounded shadow-sm overflow-hidden flex-shrink-0 group-hover:scale-110 transition-transform">
                        <div class="w-full h-full bg-primary/20 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary/40">book</span>
                        </div>
                    </div>
                    <div class="flex-grow">
                        <h4 class="font-bold text-text-navy">{{ $activity->book->judul ?? 'Judul Buku' }}</h4>
                        <p class="text-sm text-on-surface-variant">
                            {{ $activity->status === 'Returned' ? 'Returned on' : 'Borrowed on' }} 
                            {{ $activity->created_at->format('M d, Y') }}
                        </p>
                    </div>
                    
                    @if(in_array($activity->status, ['Pending', 'Approved', 'Dipinjam']))
                        <span class="px-3 py-1 bg-surface-container-highest rounded-full text-xs font-bold text-on-surface-variant">Ongoing</span>
                    @else
                        <span class="px-3 py-1 bg-secondary-fixed text-on-secondary-fixed rounded-full text-xs font-bold">Returned</span>
                    @endif
                </div>
                @empty
                <div class="text-center py-4">
                    <p class="text-on-surface-variant font-bold">Belum ada aktivitas peminjaman.</p>
                </div>
                @endforelse

            </div>
        </div>

        <!-- <div class="col-span-12 bg-surface-container-highest rounded-lg p-container-padding flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-center gap-4">
                <div class="bg-primary text-white p-3 rounded-full">
                    <span class="material-symbols-outlined">help</span>
                </div>
                <div>
                    <h4 class="font-bold text-text-navy">Need assistance with your thesis?</h4>
                    <p class="text-on-surface-variant">Our librarians are available for virtual consultations.</p>
                </div>
            </div>
            <button class="px-8 py-3 bg-text-navy text-white rounded-full font-label-bold text-label-bold hover:bg-primary transition-colors">
                Schedule a Meeting
            </button>
        </div> -->
    </div>
</main>

<script>
    // Efek parallax ringan
    document.querySelectorAll('.col-span-12').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / 50;
            const rotateY = (centerX - x) / 50;
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
        });
    });
</script>
</body>
</html>