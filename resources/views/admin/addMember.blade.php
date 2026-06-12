<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Add New Member - E-Lib FT Uhamka</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        body { background-color: #FDFBF5; color: #1c1b1b; }
        .bento-card { border: 2px solid #1c1b1b; }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#4414e5", "accent-lime": "#CCFF33", "text-navy": "#1A1A1A", "on-surface": "#1c1b1b"
                    },
                    fontFamily: { "body-md": ["Plus Jakarta Sans"] }
                }
            }
        }
    </script>
</head>
<body class="font-body-md overflow-x-hidden">

<aside class="fixed left-0 top-0 h-full w-64 border-r-2 border-on-surface bg-primary flex flex-col p-6 gap-6 z-50">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-white">Admin Panel</h1>
        <p class="font-bold text-white/70">FT Uhamka Library</p>
    </div>
    <nav class="flex flex-col gap-2">
        <a href="/members" class="bg-accent-lime text-text-navy rounded-lg font-bold flex items-center gap-3 p-3">
            <span class="material-symbols-outlined">group</span> <span>Members</span>
        </a>
    </nav>
</aside>

<main class="ml-64 p-8 min-h-screen">
    <header class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-4xl font-extrabold text-primary mb-2">Add New Member</h2>
            <p class="text-gray-600 text-lg">Daftarkan akun mahasiswa baru ke dalam sistem perpustakaan.</p>
        </div>
        <a href="/members" class="bg-gray-200 text-text-navy px-6 py-3 rounded-full font-bold hover:bg-gray-300 transition-all flex items-center gap-2 border-2 border-on-surface">
            <span class="material-symbols-outlined">arrow_back</span> Kembali
        </a>
    </header>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 border-2 border-red-800 text-red-800 rounded-lg max-w-2xl font-bold">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="bento-card bg-white rounded-lg p-8 max-w-2xl shadow-[8px_8px_0px_0px_rgba(28,27,27,1)]">
        <form action="{{ route('admin.members.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-3 rounded-lg border-2 border-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Masukkan nama mahasiswa" required>
            </div>

            <div class="mb-6">
                <label class="block font-bold mb-2">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 rounded-lg border-2 border-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="contoh: mhs@uhamka.ac.id" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block font-bold mb-2">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-lg border-2 border-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Minimal 6 karakter" required>
                </div>
                <div>
                    <label class="block font-bold mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-lg border-2 border-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Ulangi password" required>
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <button type="submit" class="bg-accent-lime text-text-navy px-8 py-3 rounded-full font-bold border-2 border-on-surface hover:scale-105 transition-transform flex items-center gap-2 shadow-[4px_4px_0px_0px_rgba(28,27,27,1)]">
                    <span class="material-symbols-outlined">person_add</span> Daftarkan Anggota
                </button>
            </div>
        </form>
    </section>
</main>
</body>
</html>