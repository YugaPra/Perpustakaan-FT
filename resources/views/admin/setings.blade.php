<!DOCTYPE html>
<html class="light" lang="id" style="">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>LibraPlay Admin - Pengaturan Sistem</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-tint": "#5636f6",
                        "secondary-fixed-dim": "#a8d700",
                        "on-background": "#1c1b1b",
                        "error": "#ba1a1a",
                        "outline-variant": "#c8c4d9",
                        "accent-lime": "#CCFF33",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#787588",
                        "inverse-on-surface": "#f3f0ef",
                        "on-error": "#ffffff",
                        "on-primary-container": "#e4dfff",
                        "primary": "#4414e5",
                        "on-surface": "#1c1b1b",
                        "secondary-container": "#c2f425",
                        "background": "#fcf9f8",
                        "tertiary": "#920073",
                        "surface-container-highest": "#e5e2e1",
                        "on-tertiary-fixed": "#3b002d",
                        "text-navy": "#1A1A1A",
                        "surface-container-high": "#eae7e7",
                        "surface": "#fcf9f8",
                        "on-secondary": "#ffffff",
                        "primary-container": "#5d3ffc",
                        "tertiary-fixed": "#ffd8ec",
                        "secondary-fixed": "#c2f425",
                        "primary-fixed": "#e4dfff",
                        "on-surface-variant": "#474556",
                        "on-secondary-fixed": "#161f00",
                        "tertiary-fixed-dim": "#ffaede",
                        "on-error-container": "#93000a",
                        "surface-container-low": "#f6f3f2",
                        "accent-pink": "#FF33CC",
                        "on-tertiary-container": "#ffd8ec",
                        "on-primary": "#ffffff",
                        "surface-variant": "#e5e2e1",
                        "background-cream": "#FDFBF5",
                        "primary-fixed-dim": "#c7bfff",
                        "on-secondary-container": "#546d00",
                        "tertiary-container": "#bc0095",
                        "surface-container": "#f0eded",
                        "on-secondary-fixed-variant": "#3b4d00",
                        "on-primary-fixed-variant": "#3d00dd",
                        "inverse-primary": "#c7bfff",
                        "on-primary-fixed": "#170065",
                        "secondary": "#4f6600",
                        "on-tertiary": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-dim": "#dcd9d9",
                        "surface-bright": "#fcf9f8",
                        "on-tertiary-fixed-variant": "#87006b",
                        "inverse-surface": "#313030"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gap-default": "24px",
                        "gap-large": "40px",
                        "section-margin": "80px",
                        "container-padding": "32px"
                    },
                    "fontFamily": {
                        "body-md": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "label-bold": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"]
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
        }
        .bento-border {
            border: 2px solid #1c1b1b;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c8c4d9; border-radius: 10px; }
    </style>
</head>
<body class="bg-background-cream font-body-md text-on-background antialiased custom-scrollbar">

{{-- ===================== SIDEBAR ===================== --}}
<aside class="h-screen w-64 fixed left-0 top-0 text-on-primary-container border-r-2 border-on-background flex flex-col py-8 gap-gap-default z-50" style="background-color: #4414e5;">
    <div class="px-6 mb-8">
        <h1 class="font-headline-md text-headline-md font-bold text-on-primary">Admin Panel</h1>
        <p class="text-on-primary-container opacity-80 font-label-bold text-label-bold">FT Uhamka Library</p>
    </div>
    <nav class="flex flex-col h-full gap-2">
        <a href="/dashboardAdmin" class="flex items-center gap-3 px-4 py-3 text-on-primary hover:bg-primary/10 rounded-full mx-2 hover:scale-105 transition-transform duration-200">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-body-md text-body-md">Dashboard</span>
        </a>
        <a href="/daftarBuku" class="flex items-center gap-3 px-4 py-3 text-on-primary hover:bg-primary/10 rounded-full mx-2 hover:scale-105 transition-transform duration-200">
            <span class="material-symbols-outlined">menu_book</span>
            <span class="font-body-md text-body-md">Books</span>
        </a>
        <a href="/daftarPeminjaman" class="flex items-center gap-3 px-4 py-3 text-on-primary hover:bg-primary/10 rounded-full mx-2 hover:scale-105 transition-transform duration-200">
            <span class="material-symbols-outlined">currency_exchange</span>
            <span class="font-body-md text-body-md">Loans</span>
        </a>
        <a href="/members" class="flex items-center gap-3 px-4 py-3 text-on-primary hover:bg-primary/10 rounded-full mx-2 hover:scale-105 transition-transform duration-200">
            <span class="material-symbols-outlined">group</span>
            <span class="font-body-md text-body-md">Members</span>
        </a>
        {{-- Active: Settings --}}
        <a href="#" class="flex items-center gap-3 px-4 py-3 bg-secondary-container text-on-secondary-container rounded-full mx-2 hover:scale-105 transition-transform duration-200">
            <span class="material-symbols-outlined">settings</span>
            <span class="font-body-md text-body-md">Settings</span>
        </a>
    </nav>
    <div class="mt-auto px-6 pt-4 border-t border-on-primary/20">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-accent-lime flex items-center justify-center text-on-secondary-container font-bold">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <p class="font-label-bold text-label-bold text-on-primary">{{ $user->name }}</p>
                <p class="text-[10px] uppercase tracking-wider text-on-primary-container">System Controller</p>
            </div>
        </div>
    </div>
</aside>

{{-- ===================== TOP NAV ===================== --}}
<header class="flex justify-between items-center px-container-padding h-20 ml-64 fixed top-0 right-0 left-0 bg-background border-b-2 border-on-background z-40">
    </div>
   
</header>

{{-- ===================== MAIN CONTENT ===================== --}}
<main class="ml-64 pt-28 px-container-padding pb-container-padding">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 bg-secondary-container text-on-secondary-container px-6 py-4 rounded-lg bento-border">
            <span class="material-symbols-outlined">check_circle</span>
            <span class="font-label-bold text-label-bold">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="mb-6 flex items-center gap-3 bg-error-container text-on-error-container px-6 py-4 rounded-lg bento-border">
            <span class="material-symbols-outlined">error</span>
            <ul class="font-label-bold text-label-bold list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PATCH')

        <header class="mb-gap-large">
            <h2 class="font-headline-lg text-headline-lg text-primary">Pengaturan Sistem</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Konfigurasi operasional dan kebijakan LibraPlay.</p>
        </header>

        {{-- ===================== BENTO GRID ===================== --}}
        <div class="grid grid-cols-12 gap-gap-default">

            {{-- SECTION A: Profil Admin (8 cols) --}}
            <section class="col-span-8 bg-white rounded-lg bento-border p-8 hover:scale-[1.02] transition-transform duration-300">
                <div class="flex justify-between items-start mb-6">
                    <h3 class="font-headline-md text-headline-md flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary text-4xl">admin_panel_settings</span>
                        Profil Admin
                    </h3>
                    <div class="bg-primary-container text-on-primary-container px-4 py-1 rounded-full font-label-bold text-label-bold">
                        Security Level: High
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-bold text-label-bold ml-2" for="name">Nama Lengkap</label>
                        <input
                            id="name"
                            name="name"
                            class="bento-border rounded-full px-6 py-4 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none bg-surface @error('name') border-error @enderror"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                        >
                        @error('name')
                            <span class="text-error text-sm ml-2">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="font-label-bold text-label-bold ml-2" for="email">Alamat Email</label>
                        <input
                            id="email"
                            name="email"
                            class="bento-border rounded-full px-6 py-4 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none bg-surface @error('email') border-error @enderror"
                            type="email"
                            value="{{ old('email', $user->email) }}"
                        >
                        @error('email')
                            <span class="text-error text-sm ml-2">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-span-2 flex flex-col gap-2">
                        <label class="font-label-bold text-label-bold ml-2" for="password">Ubah Password</label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                class="w-full bento-border rounded-full px-6 py-4 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none bg-surface @error('password') border-error @enderror"
                                placeholder="Kosongkan jika tidak ingin mengubah"
                                type="password"
                                autocomplete="new-password"
                            >
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 p-2 hover:bg-surface-container rounded-full">
                                <span class="material-symbols-outlined" id="toggle-icon">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <span class="text-error text-sm ml-2">{{ $message }}</span>
                        @enderror
                        <p class="text-sm text-on-surface-variant ml-2">Kosongkan jika tidak ingin mengubah password.</p>
                    </div>
                    <div class="col-span-2 flex flex-col gap-2">
                        <label class="font-label-bold text-label-bold ml-2" for="password_confirmation">Konfirmasi Password</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            class="w-full bento-border rounded-full px-6 py-4 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none bg-surface"
                            placeholder="Ulangi password baru"
                            type="password"
                            autocomplete="new-password"
                        >
                    </div>
                </div>
            </section>

            {{-- Decorative Bento (4 cols) --}}
            <div class="col-span-4 rounded-lg bento-border bg-primary-container overflow-hidden relative group">
                <img
                    class="w-full h-full object-cover opacity-60 group-hover:scale-110 transition-transform duration-700"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIae4enTpS_SK65maWM7DdLJ9VcCjLuVe-DbjzLUjxwGhuAoaYMbcjaT-NsI68GE37g9VdQDeSdu0Ld16q9zZZ0QGI-MtEPnu9jxrNNUfqJ__rwtqIldf8hsZu__p6auPCWtPpiowJVANFW7yTHrNWRqekBAsxwI8ak3DpciNaxapzQRSJUa3tzUc7GW3b67vqqXzsALbwRpQpC82Bf7CLBQZdsxlV5prqDd1rT7aZFRMW9XJojMByaMOALLdb2-B8tXR4-iGikLVh"
                    alt="Library interior"
                >
                <div class="absolute inset-0 p-8 flex flex-col justify-end bg-gradient-to-t from-primary-container to-transparent">
                    <p class="font-headline-md text-white">Kelola Data Perpustakaan</p>
                    <p class="text-on-primary-container font-body-md">Semua data terenkripsi dan aman dalam sistem LibraPlay.</p>
                </div>
            </div>

            {{-- SECTION B: Kebijakan Perpustakaan (6 cols) --}}
            <section class="col-span-6 bg-accent-lime rounded-lg bento-border p-8 hover:scale-[1.02] transition-transform duration-300">
                <h3 class="font-headline-md text-headline-md text-navy flex items-center gap-3 mb-6">
                    <span class="material-symbols-outlined text-primary text-4xl">policy</span>
                    Kebijakan Perpustakaan
                </h3>
                <div class="flex flex-col gap-6">
                    <div class="bg-white/50 p-6 rounded-lg bento-border">
                        <div class="flex justify-between items-center mb-4">
                            <label class="font-label-bold text-label-bold" for="denda">Denda per Hari</label>
                            <span class="material-symbols-outlined text-primary">payments</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-headline-md font-bold">Rp</span>
                            <input
                                id="denda"
                                name="denda"
                                class="w-full bg-transparent border-none text-headline-md font-extrabold focus:ring-0 p-0 @error('denda') text-error @enderror"
                                type="number"
                                min="0"
                                value="{{ old('denda', $settings['denda'] ?? 5000) }}"
                            >
                        </div>
                        @error('denda')
                            <span class="text-error text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="bg-white/50 p-6 rounded-lg bento-border">
                        <div class="flex justify-between items-center mb-4">
                            <label class="font-label-bold text-label-bold" for="durasi_pinjam">Durasi Pinjam Maksimal</label>
                            <span class="material-symbols-outlined text-primary">schedule</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <input
                                id="durasi_pinjam"
                                name="durasi_pinjam"
                                class="w-20 bg-transparent border-none text-headline-md font-extrabold focus:ring-0 p-0 @error('durasi_pinjam') text-error @enderror"
                                type="number"
                                min="1"
                                value="{{ old('durasi_pinjam', $settings['durasi_pinjam'] ?? 14) }}"
                            >
                            <span class="text-headline-md font-bold">Hari</span>
                        </div>
                        @error('durasi_pinjam')
                            <span class="text-error text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- SECTION C: Kontrol Sistem (6 cols) --}}
            <section class="col-span-6 bg-white rounded-lg bento-border p-8 hover:scale-[1.02] transition-transform duration-300">
                <h3 class="font-headline-md text-headline-md flex items-center gap-3 mb-6">
                    <span class="material-symbols-outlined text-primary text-4xl">toggle_on</span>
                    Kontrol Sistem
                </h3>
                <div class="flex flex-col gap-4">
                    {{-- Toggle: Notifikasi Email --}}
                    <div class="flex items-center justify-between p-6 rounded-lg bg-surface-container-low border-2 border-transparent hover:border-on-background transition-all">
                        <div class="flex gap-4 items-center">
                            <div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary">mail</span>
                            </div>
                            <div>
                                <p class="font-label-bold text-label-bold">Notifikasi Email</p>
                                <p class="text-sm text-on-surface-variant">Kirim peringatan jatuh tempo otomatis</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input
                                name="notifikasi_email"
                                type="checkbox"
                                value="1"
                                class="sr-only peer"
                                {{ old('notifikasi_email', $settings['notifikasi_email'] ?? true) ? 'checked' : '' }}
                            >
                            <div class="w-14 h-8 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>

                    {{-- Toggle: Mode Pemeliharaan --}}
                    <div class="flex items-center justify-between p-6 rounded-lg bg-surface-container-low border-2 border-transparent hover:border-on-background transition-all">
                        <div class="flex gap-4 items-center">
                            <div class="w-12 h-12 rounded-full bg-error-container flex items-center justify-center">
                                <span class="material-symbols-outlined text-error">engineering</span>
                            </div>
                            <div>
                                <p class="font-label-bold text-label-bold">Mode Pemeliharaan</p>
                                <p class="text-sm text-on-surface-variant">Nonaktifkan akses publik sementara</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input
                                name="mode_pemeliharaan"
                                type="checkbox"
                                value="1"
                                class="sr-only peer"
                                {{ old('mode_pemeliharaan', $settings['mode_pemeliharaan'] ?? false) ? 'checked' : '' }}
                            >
                            <div class="w-14 h-8 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-error"></div>
                        </label>
                    </div>

                    {{-- Info Card --}}
                    <div class="mt-4 p-4 bg-tertiary-fixed rounded-lg border-2 border-dashed border-tertiary flex items-center gap-3">
                        <span class="material-symbols-outlined text-tertiary">info</span>
                        <p class="text-sm text-on-tertiary-fixed-variant">
                            Pembaruan sistem terakhir:
                            <strong>{{ $settings['last_updated'] ?? '—' }}</strong>
                            oleh System
                        </p>
                    </div>
                </div>
            </section>

        </div>{{-- end grid --}}

        {{-- Sticky Save Button --}}
        <div class="fixed bottom-8 right-8 z-50">
            <button
                type="submit"
                class="flex items-center gap-4 bg-accent-lime text-navy px-12 py-6 rounded-full font-headline-md bento-border shadow-[8px_8px_0px_0px_#1c1b1b] hover:shadow-[4px_4px_0px_0px_#1c1b1b] hover:translate-x-[4px] hover:translate-y-[4px] transition-all group"
            >
                <span>Simpan Perubahan</span>
                <span class="material-symbols-outlined font-bold group-hover:rotate-12 transition-transform">save</span>
            </button>
        </div>

    </form>
</main>

<script>
    // Toggle password visibility
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggle-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
        }
    }

    // Highlight section on input focus
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.parentElement.closest('section')?.classList.add('border-primary');
        });
        input.addEventListener('blur', () => {
            input.parentElement.closest('section')?.classList.remove('border-primary');
        });
    });

    // Toggle log (optional)
    const toggles = document.querySelectorAll('input[type="checkbox"]');
    toggles.forEach(toggle => {
        toggle.addEventListener('change', (e) => {
            const label = e.target.closest('div').querySelector('p');
            console.log(`${label?.innerText} ${e.target.checked ? 'activated' : 'deactivated'}`);
        });
    });
</script>

</body>
</html>