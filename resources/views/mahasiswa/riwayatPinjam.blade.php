<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>E-Lib FT Uhamka | Riwayat Pinjaman</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "accent-lime": "#CCFF33",
                        "accent-pink": "#FF33CC",
                        "primary": "#4414e5",
                        "primary-container": "#5d3ffc",
                        "primary-fixed": "#e4dfff",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#e4dfff",
                        "secondary-container": "#c2f425",
                        "on-secondary-container": "#546d00",
                        "surface": "#fcf9f8",
                        "surface-container-low": "#f6f3f2",
                        "surface-container": "#f0eded",
                        "on-surface": "#1c1b1b",
                        "on-surface-variant": "#474556",
                        "outline-variant": "#c8c4d9",
                        "on-background": "#1c1b1b",
                        "background-cream": "#FDFBF5",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "tertiary": "#920073",
                        "tertiary-fixed": "#ffd8ec",
                        "on-tertiary-fixed-variant": "#87006b",
                        "inverse-surface": "#313030",
                        "text-navy": "#1A1A1A",
                    },
                    "fontFamily": {
                        "body-md": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                    },
                    "fontSize": {
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "headline-md": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "label-bold": ["14px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "headline-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.01em", "fontWeight": "800"}],
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bento-border { border: 2px solid #1c1b1b; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c8c4d9; border-radius: 10px; }
    </style>
</head>
<body class="bg-background-cream font-body-md text-on-background antialiased custom-scrollbar">

{{-- ===================== HEADER ===================== --}}
<header class="w-full bg-background-cream bento-border border-t-0 border-x-0 py-4 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-8 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full flex items-center justify-center bento-border" style="background-color: #4414e5;">
                <span class="material-symbols-outlined text-white text-xl">local_library</span>
            </div>
            <h1 class="font-headline-md text-headline-md font-extrabold text-on-background" style="font-size: 20px;">E-Lib FT Uhamka</h1>
        </div>
        <a href="/dashboardMhs"
           class="flex items-center gap-2 bg-accent-lime text-text-navy px-6 py-3 rounded-full font-bold bento-border shadow-[4px_4px_0px_0px_#1c1b1b] hover:shadow-[2px_2px_0px_0px_#1c1b1b] hover:translate-x-[2px] hover:translate-y-[2px] transition-all">
            <span class="material-symbols-outlined text-xl">arrow_back</span>
            Kembali ke Home
        </a>
    </div>
</header>

{{-- ===================== MAIN ===================== --}}
<main class="max-w-7xl mx-auto px-8 py-12">

    {{-- Page Title --}}
    <div class="mb-10 flex items-end justify-between">
        <div>
            <p class="text-on-surface-variant font-label-bold text-label-bold uppercase tracking-widest mb-2">Akun Saya</p>
            <h2 class="font-headline-lg text-primary" style="font-size: 40px; font-weight: 800; line-height: 1.1;">Riwayat Peminjaman</h2>
        </div>
        {{-- Summary Badge --}}
        <div class="flex gap-3">
            <div class="bento-border rounded-2xl px-6 py-4 bg-white flex items-center gap-3 shadow-[4px_4px_0px_0px_#1c1b1b]">
                <span class="material-symbols-outlined text-primary">library_books</span>
                <div>
                    <p class="text-xs text-on-surface-variant font-bold uppercase tracking-wide">Total Pinjaman</p>
                    <p class="text-2xl font-extrabold text-on-background">{{ $loans->count() }}</p>
                </div>
            </div>
            <div class="bento-border rounded-2xl px-6 py-4 bg-accent-lime flex items-center gap-3 shadow-[4px_4px_0px_0px_#1c1b1b]">
                <span class="material-symbols-outlined text-primary">check_circle</span>
                <div>
                    <p class="text-xs text-text-navy font-bold uppercase tracking-wide">Selesai</p>
                    <p class="text-2xl font-extrabold text-text-navy">{{ $loans->where('status', 'Returned')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== TABLE ===================== --}}
    @if($loans->count() > 0)
    <div class="bento-border rounded-2xl overflow-hidden bg-white shadow-[8px_8px_0px_0px_#1c1b1b]">
        <table class="w-full text-left">
            <thead>
                <tr style="background-color: #4414e5;">
                    <th class="px-8 py-5 text-white font-label-bold text-label-bold uppercase tracking-wide">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">menu_book</span> Judul Buku
                        </div>
                    </th>
                    <th class="px-8 py-5 text-white font-label-bold text-label-bold uppercase tracking-wide">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">calendar_today</span> Tgl Pinjam
                        </div>
                    </th>
                    <th class="px-8 py-5 text-white font-label-bold text-label-bold uppercase tracking-wide">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">event</span> Jatuh Tempo
                        </div>
                    </th>
                    <th class="px-8 py-5 text-white font-label-bold text-label-bold uppercase tracking-wide">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">info</span> Status
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $i => $loan)
                <tr class="border-t-2 border-on-background/10 hover:bg-surface-container-low transition-colors group">
                    {{-- Judul Buku --}}
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bento-border flex items-center justify-center bg-primary-fixed shrink-0 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-primary text-base">auto_stories</span>
                            </div>
                            <span class="font-bold text-on-background">{{ $loan->book->judul ?? 'Buku Tidak Ditemukan' }}</span>
                        </div>
                    </td>

                    {{-- Tanggal Pinjam --}}
                    <td class="px-8 py-6 text-on-surface-variant">
                        {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}
                    </td>

                    {{-- Jatuh Tempo --}}
                    <td class="px-8 py-6">
                        @if($loan->tanggal_kembali)
                            @php
                                $due = \Carbon\Carbon::parse($loan->tanggal_kembali);
                                $isOverdue = $due->isPast() && $loan->status !== 'Returned';
                            @endphp
                            <span class="font-bold {{ $isOverdue ? 'text-error' : 'text-primary' }} flex items-center gap-1">
                                @if($isOverdue)
                                    <span class="material-symbols-outlined text-base">warning</span>
                                @endif
                                {{ $due->format('d M Y') }}
                            </span>
                        @else
                            <span class="text-on-surface-variant">—</span>
                        @endif
                    </td>

                    {{-- Status Badge --}}
                    <td class="px-8 py-6">
                        @if($loan->status == 'Pending')
                            <span class="inline-flex items-center gap-1 px-4 py-2 bento-border bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold uppercase tracking-wide">
                                <span class="material-symbols-outlined text-sm">hourglass_empty</span> Menunggu
                            </span>
                        @elseif($loan->status == 'Approved')
                            <span class="inline-flex items-center gap-1 px-4 py-2 bento-border bg-accent-lime text-text-navy rounded-full text-xs font-bold uppercase tracking-wide">
                                <span class="material-symbols-outlined text-sm">check_circle</span> Disetujui
                            </span>
                        @elseif($loan->status == 'Returned')
                            <span class="inline-flex items-center gap-1 px-4 py-2 bento-border bg-blue-100 text-blue-800 rounded-full text-xs font-bold uppercase tracking-wide">
                                <span class="material-symbols-outlined text-sm">task_alt</span> Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-4 py-2 bento-border bg-error-container text-error rounded-full text-xs font-bold uppercase tracking-wide">
                                <span class="material-symbols-outlined text-sm">cancel</span> Ditolak
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination (if using paginate()) --}}
    @if(method_exists($loans, 'links'))
    <div class="mt-6">
        {{ $loans->links() }}
    </div>
    @endif

    @else
    {{-- Empty State --}}
    <div class="bento-border rounded-2xl bg-white shadow-[8px_8px_0px_0px_#1c1b1b] p-16 flex flex-col items-center justify-center text-center gap-6">
        <div class="w-24 h-24 rounded-full bento-border bg-primary-fixed flex items-center justify-center">
            <span class="material-symbols-outlined text-primary" style="font-size: 48px;">library_books</span>
        </div>
        <div>
            <h3 class="font-headline-md text-headline-md text-on-background mb-2">Belum Ada Pinjaman</h3>
            <p class="text-on-surface-variant font-body-md">Anda belum pernah melakukan peminjaman buku.</p>
        </div>
        <a href="/dashboardMhs"
           class="flex items-center gap-2 bg-accent-lime text-text-navy px-8 py-4 rounded-full font-bold bento-border shadow-[4px_4px_0px_0px_#1c1b1b] hover:shadow-[2px_2px_0px_0px_#1c1b1b] hover:translate-x-[2px] hover:translate-y-[2px] transition-all">
            <span class="material-symbols-outlined">explore</span>
            Cari Buku Sekarang
        </a>
    </div>
    @endif

</main>

</body>
</html>