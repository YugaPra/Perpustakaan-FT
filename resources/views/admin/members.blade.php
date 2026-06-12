<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Member Management - E-Lib FT Uhamka</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        body { background-color: #FDFBF5; color: #1c1b1b; }
        .bento-card { border: 2px solid #1c1b1b; transition: transform 0.2s ease-out; }
        .bento-card:hover { transform: scale(1.01); }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#4414e5", "primary-container": "#5d3ffc", "on-primary": "#ffffff",
                        secondary: "#4f6600", "secondary-container": "#c2f425", "on-surface": "#1c1b1b",
                        "surface-container-low": "#f6f3f2", "background-cream": "#FDFBF5",
                        "accent-lime": "#CCFF33", error: "#ba1a1a", "error-container": "#ffdad6",
                        "text-navy": "#1A1A1A", "on-surface-variant": "#474556", "outline": "#787588"
                    },
                    fontFamily: {
                        "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"], "label-bold": ["Plus Jakarta Sans"]
                    }
                }
            }
        }
    </script>
</head>
<body class="font-body-md text-body-md overflow-x-hidden">

<aside class="fixed left-0 top-0 h-full w-64 border-r-2 border-on-surface bg-primary flex flex-col p-6 gap-6 z-50">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-white">Admin Panel</h1>
        <p class="font-bold text-white/70">FT Uhamka Library</p>
    </div>
    <nav class="flex flex-col gap-2 flex-grow">
        <a href="/dashboardAdmin" class="text-white/80 flex items-center gap-3 p-3 hover:bg-white/10 rounded-lg transition-all">
            <span class="material-symbols-outlined">dashboard</span> <span class="font-bold">Dashboard</span>
        </a>
        <a href="/daftarBuku" class="text-white/80 flex items-center gap-3 p-3 hover:bg-white/10 rounded-lg transition-all">
            <span class="material-symbols-outlined">menu_book</span> <span class="font-bold">Books</span>
        </a>
        <a href="/daftarPeminjaman" class="text-white/80 flex items-center gap-3 p-3 hover:bg-white/10 rounded-lg transition-all">
            <span class="material-symbols-outlined">currency_exchange</span> <span class="font-bold">Loans</span>
        </a>
        <a href="/members" class="bg-accent-lime text-text-navy rounded-lg font-bold flex items-center gap-3 p-3 transform scale-105">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">group</span> <span>Members</span>
        </a>
        <a href="/setings" class="text-white/80 flex items-center gap-3 p-3 hover:bg-white/10 rounded-lg transition-all">
            <span class="material-symbols-outlined">settings</span> <span class="font-bold">Settings</span>
        </a>
    </nav>
</aside>

<main class="ml-64 p-8 min-h-screen">
    <header class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-4xl font-extrabold text-primary mb-2">Member Management</h2>
            <p class="text-on-surface-variant text-lg">Organize and monitor the academic library community.</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.members.create') }}" class="bg-primary text-white font-bold px-8 py-4 rounded-full hover:scale-105 transition-transform flex items-center gap-2 border-2 border-on-surface shadow-[4px_4px_0px_0px_rgba(28,27,27,1)]">
             <span class="material-symbols-outlined">person_add</span> Add New Member
            </a>
        </div>
    </header>

    <div class="grid grid-cols-12 gap-6 mb-10">
        <div class="col-span-12 md:col-span-4 bento-card bg-accent-lime p-8 rounded-lg">
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-4xl text-text-navy">groups</span>
                <span class="bg-text-navy text-accent-lime font-bold px-3 py-1 rounded-full text-sm">Total</span>
            </div>
            <h3 class="text-3xl font-bold text-text-navy">{{ $totalMembers }}</h3>
            <p class="text-text-navy/70 font-bold mt-1">Registered Members</p>
        </div>
        <div class="col-span-12 md:col-span-4 bento-card bg-white p-8 rounded-lg">
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-4xl text-primary">check_circle</span>
                <span class="bg-primary text-white font-bold px-3 py-1 rounded-full text-sm">Active</span>
            </div>
            <h3 class="text-3xl font-bold text-text-navy">{{ $members->where('status', 'active')->count() }}</h3>
            <p class="text-on-surface-variant font-bold mt-1">Currently Active</p>
        </div>
        <div class="col-span-12 md:col-span-4 bento-card bg-error-container p-8 rounded-lg">
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-4xl text-error">block</span>
                <span class="bg-error text-white font-bold px-3 py-1 rounded-full text-sm">Banned</span>
            </div>
            <h3 class="text-3xl font-bold text-error">{{ $members->where('status', 'banned')->count() }}</h3>
            <p class="text-error/70 font-bold mt-1">Restricted Access</p>
        </div>
    </div>

    <section class="col-span-12 bento-card bg-white rounded-lg overflow-hidden">
        <div class="p-6 border-b-2 border-on-surface flex justify-between items-center bg-surface-container-low">
            
            <form method="GET" action="{{ request()->url() }}" class="relative w-96">
                <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors flex items-center justify-center z-10" title="Search">
                    <span class="material-symbols-outlined">search</span>
                </button>
                <input name="search" value="{{ request('search') }}" class="w-full pl-12 pr-4 py-3 rounded-full border-2 border-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all font-body-md" placeholder="Search members by name or email..." type="text"/>
            </form>
            </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-left border-b-2 border-on-surface">
                        <th class="px-8 py-5 font-bold text-on-surface-variant">Member Name</th>
                        <th class="px-8 py-5 font-bold text-on-surface-variant">Email</th>
                        <th class="px-8 py-5 font-bold text-on-surface-variant">Join Date</th>
                        <th class="px-8 py-5 font-bold text-on-surface-variant text-center">Status</th>
                        <th class="px-8 py-5 font-bold text-on-surface-variant text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-on-surface/10">
                    
                    @forelse($members as $member)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=random&color=fff" class="w-12 h-12 rounded-full border-2 border-on-surface object-cover" alt="Profile"/>
                                <span class="font-bold text-text-navy">{{ $member->name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-on-surface-variant">{{ $member->email }}</td>
                        <td class="px-8 py-6 text-on-surface-variant">{{ $member->created_at->format('M d, Y') }}</td>
                        
                        <td class="px-8 py-6 text-center">
                            @if($member->status === 'banned')
                                <span class="bg-error text-white px-4 py-1.5 rounded-full font-bold border-2 border-on-surface inline-flex items-center gap-1 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-white"></span> Banned
                                </span>
                            @else
                                <span class="bg-accent-lime text-text-navy px-4 py-1.5 rounded-full font-bold border-2 border-on-surface inline-flex items-center gap-1 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-secondary"></span> Active
                                </span>
                            @endif
                        </td>

                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.members.edit', $member->id) }}" class="p-2 rounded-full border-2 border-on-surface hover:bg-primary hover:text-white transition-all flex items-center justify-center" title="Edit Profile">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                </a>
                                
                                <form action="{{ route('admin.members.toggleStatus', $member->id) }}" method="POST" class="m-0 p-0 flex">
                                    @csrf
                                    @method('PATCH')
                                    
                                    @if($member->status === 'banned')
                                        <button type="submit" class="p-2 rounded-full border-2 border-on-surface bg-accent-lime text-text-navy hover:bg-secondary hover:text-white transition-all flex items-center justify-center" title="Unban Member">
                                            <span class="material-symbols-outlined text-sm">undo</span>
                                        </button>
                                    @else
                                        <button type="submit" class="p-2 rounded-full border-2 border-on-surface hover:bg-error hover:text-white transition-all flex items-center justify-center" title="Ban Member">
                                            <span class="material-symbols-outlined text-sm">block</span>
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-on-surface-variant font-bold">
                            Belum ada data mahasiswa terdaftar atau data tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
    document.querySelectorAll('.bento-card').forEach(card => {
        card.addEventListener('mouseenter', () => card.style.boxShadow = '8px 8px 0px 0px rgba(28, 27, 27, 1)');
        card.addEventListener('mouseleave', () => card.style.boxShadow = 'none');
    });
</script>
</body>
</html>