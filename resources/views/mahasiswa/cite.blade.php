<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Research Detail | Faculty Repo</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bento-card {
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .bento-card:hover {
            transform: translateY(-4px);
        }
        body {
            background-color: #FDFBF5;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface": "#1c1b1b",
                        "surface-dim": "#dcd9d9",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed-variant": "#3d00dd",
                        "accent-pink": "#FF33CC",
                        "tertiary-fixed": "#ffd8ec",
                        "surface-container-high": "#eae7e7",
                        "outline-variant": "#c8c4d9",
                        "surface-container-highest": "#e5e2e1",
                        "tertiary-fixed-dim": "#ffaede",
                        "secondary-fixed-dim": "#a8d700",
                        "on-error": "#ffffff",
                        "accent-lime": "#CCFF33",
                        "error-container": "#ffdad6",
                        "surface-variant": "#e5e2e1",
                        "primary-fixed": "#e4dfff",
                        "on-tertiary-fixed": "#3b002d",
                        "secondary-container": "#c2f425",
                        "outline": "#787588",
                        "on-tertiary-container": "#ffd8ec",
                        "tertiary-container": "#bc0095",
                        "surface": "#fcf9f8",
                        "surface-bright": "#fcf9f8",
                        "surface-tint": "#5636f6",
                        "on-tertiary": "#ffffff",
                        "error": "#ba1a1a",
                        "on-secondary-container": "#546d00",
                        "on-error-container": "#93000a",
                        "inverse-on-surface": "#f3f0ef",
                        "primary-fixed-dim": "#c7bfff",
                        "tertiary": "#920073",
                        "surface-container": "#f0eded",
                        "on-primary": "#ffffff",
                        "on-background": "#1c1b1b",
                        "on-surface-variant": "#474556",
                        "background-cream": "#FDFBF5",
                        "on-secondary-fixed": "#161f00",
                        "on-secondary": "#ffffff",
                        "inverse-surface": "#313030",
                        "on-secondary-fixed-variant": "#3b4d00",
                        "on-tertiary-fixed-variant": "#87006b",
                        "on-primary-fixed": "#170065",
                        "surface-container-low": "#f6f3f2",
                        "background": "#fcf9f8",
                        "text-navy": "#1A1A1A",
                        "primary": "#4414e5",
                        "secondary-fixed": "#c2f425",
                        "on-primary-container": "#e4dfff",
                        "inverse-primary": "#c7bfff",
                        "secondary": "#4f6600",
                        "primary-container": "#5d3ffc"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gap-default": "24px",
                        "container-padding": "32px",
                        "gap-large": "40px",
                        "section-margin": "80px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "label-bold": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "headline-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.01em", "fontWeight": "800"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "label-bold": ["14px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "headline-md": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "headline-xl": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background-cream text-on-surface font-body-md">
<!-- TopNavBar -->
<nav class="flex justify-between items-center px-container-padding py-6 w-full max-w-full bg-surface dark:bg-inverse-surface sticky top-0 z-50">
<div class="flex items-center gap-6">
<span class="font-headline-md text-headline-md font-extrabold text-on-surface dark:text-inverse-on-surface">Faculty Repo</span>
<div class="hidden md:flex items-center gap-4 text-surface-dim">
<span class="material-symbols-outlined text-sm">home</span>
<span class="font-label-bold text-label-bold">Browse</span>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="font-label-bold text-label-bold">Engineering</span>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="font-label-bold text-label-bold text-primary">Detail</span>
</div>
</div>
<div class="flex items-center gap-6">
<div class="hidden md:flex gap-6">
<a class="text-on-surface-variant dark:text-surface-variant font-medium hover:scale-105 hover:text-primary transition-transform" href="#">Browse</a>
<a class="text-on-surface-variant dark:text-surface-variant font-medium hover:scale-105 hover:text-primary transition-transform" href="#">Journals</a>
<a class="text-on-surface-variant dark:text-surface-variant font-medium hover:scale-105 hover:text-primary transition-transform" href="#">Authors</a>
</div>
<a href = "research" class="bg-primary text-white px-6 py-2 rounded-full font-label-bold hover:scale-105 transition-all active:scale-95">
                Back to Research
</a>
</div>
</nav>
<main class="max-w-[1440px] mx-auto px-container-padding py-gap-large">
<div class="grid grid-cols-1 md:grid-cols-12 gap-gap-large">
<!-- Left Column (70% ~ 8 cols) -->
<div class="md:col-span-8 flex flex-col gap-gap-default">
<!-- Title & Metadata -->
<section class="bg-white rounded-lg border-2 border-on-surface p-container-padding bento-card" style="transform: translateY(0px) scale(1);">
<h1 class="font-headline-lg text-headline-lg text-primary mb-8">
                        Implementasi IoT untuk Monitoring Kualitas Udara di Lingkungan Kampus
                    </h1>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-6 bg-surface-container-low rounded-lg border-2 border-on-surface">
<div class="flex flex-col">
<span class="font-label-bold text-label-bold text-surface-dim uppercase tracking-wider">Author</span>
<span class="font-body-lg text-body-lg font-bold">Siti Aminah</span>
</div>
<div class="flex flex-col">
<span class="font-label-bold text-label-bold text-surface-dim uppercase tracking-wider">Department</span>
<span class="font-body-lg text-body-lg font-bold">Elektro</span>
</div>
<div class="flex flex-col">
<span class="font-label-bold text-label-bold text-surface-dim uppercase tracking-wider">Published</span>
<span class="font-body-lg text-body-lg font-bold">28 Feb 2024</span>
</div>
<div class="flex flex-col">
<span class="font-label-bold text-label-bold text-surface-dim uppercase tracking-wider">DOI</span>
<span class="font-body-lg text-body-lg font-bold text-primary underline">10.1234/uhamka</span>
</div>
</div>
</section>
<!-- Abstract -->
<section class="bg-white rounded-lg border-2 border-on-surface p-container-padding bento-card">
<h2 class="font-headline-md text-headline-md mb-4 flex items-center gap-3">
<span class="material-symbols-outlined text-primary">subject</span> Abstract
                    </h2>
<p class="font-body-lg text-body-lg leading-relaxed text-on-surface-variant">
                        Penelitian ini membahas tentang pengembangan sistem monitoring kualitas udara berbasis Internet of Things (IoT) yang dirancang khusus untuk lingkungan kampus. Menggunakan mikrokontroler ESP32 sebagai unit pemrosesan pusat, sistem ini mengintegrasikan berbagai sensor seperti MQ-135 untuk mendeteksi gas berbahaya dan sensor debu PM2.5. Data yang dikumpulkan dikirimkan secara nirkabel melalui protokol MQTT ke dashboard real-time yang dapat diakses oleh civitas akademika. Hasil pengujian menunjukkan akurasi data yang tinggi dengan latensi pengiriman kurang dari 2 detik, memungkinkan intervensi cepat jika kualitas udara menurun di area laboratorium atau ruang kelas.
                    </p>
</section>
<!-- Keywords -->
<section class="flex flex-wrap gap-3">
<span class="bg-secondary-container text-on-secondary-container px-6 py-2 rounded-full font-label-bold border-2 border-on-surface">IoT</span>
<span class="bg-secondary-container text-on-secondary-container px-6 py-2 rounded-full font-label-bold border-2 border-on-surface">Air Quality</span>
<span class="bg-secondary-container text-on-secondary-container px-6 py-2 rounded-full font-label-bold border-2 border-on-surface">ESP32</span>
<span class="bg-secondary-container text-on-secondary-container px-6 py-2 rounded-full font-label-bold border-2 border-on-surface">Smart Campus</span>
<span class="bg-secondary-container text-on-secondary-container px-6 py-2 rounded-full font-label-bold border-2 border-on-surface">Wireless Sensors</span>
</section>
</div>
<!-- Right Column (30% ~ 4 cols) -->
<div class="md:col-span-4 flex flex-col gap-gap-default">
<!-- Action Card -->
<section class="bg-accent-lime rounded-lg border-2 border-on-surface p-container-padding bento-card group cursor-pointer active:scale-95 transition-all" style="transform: translateY(0px) scale(1);">
<div class="flex flex-col items-center text-center gap-4">
<span class="material-symbols-outlined text-6xl text-on-secondary-fixed">picture_as_pdf</span>
<h3 class="font-headline-md text-headline-md text-on-secondary-fixed">Download PDF</h3>
<p class="font-body-md text-on-secondary-fixed-variant">PDF (2.4 MB) • Full Manuscript</p>
<button class="w-full bg-on-surface text-accent-lime py-4 rounded-full font-headline-md hover:scale-105 transition-transform">Get Access</button>
</div>
</section>
<!-- Stats Box -->
<section class="bg-primary text-white rounded-lg border-2 border-on-surface p-container-padding bento-card" style="transform: translateY(0px) scale(1);">
<div class="grid grid-cols-2 gap-4">
<div class="flex flex-col items-center border-r-2 border-white/20">
<span class="font-headline-md text-headline-md text-accent-lime">4,500+</span>
<span class="font-label-bold text-label-bold uppercase">Views</span>
</div>
<div class="flex flex-col items-center">
<span class="font-headline-md text-headline-md text-accent-lime">1,200+</span>
<span class="font-label-bold text-label-bold uppercase">Downloads</span>
</div>
</div>
</section>
<!-- Citation Card -->
<section class="bg-white rounded-lg border-2 border-on-surface p-container-padding bento-card">
<h4 class="font-headline-md text-headline-md mb-4">Cite This Work</h4>
<div class="flex flex-col gap-4">
<select class="w-full p-4 rounded-lg border-2 border-on-surface bg-surface-container-low font-label-bold outline-none focus:border-primary transition-colors">
<option>APA 7th Edition</option>
<option>MLA 9th Edition</option>
<option>IEEE Standard</option>
</select>
<div class="p-4 bg-surface-container rounded-lg italic text-body-md border border-outline-variant">
                            Aminah, S. (2024). Implementasi IoT untuk Monitoring Kualitas Udara di Lingkungan Kampus. E-Lib FT Uhamka.
                        </div>
<button class="flex items-center justify-center gap-2 w-full border-2 border-on-surface py-3 rounded-full font-label-bold hover:bg-on-surface hover:text-white transition-all group">
<span class="material-symbols-outlined group-hover:rotate-12 transition-transform">content_copy</span>
                            Copy Citation
                        </button>
</div>
</section>
<!-- Visual Accent -->
<div class="rounded-lg border-2 border-on-surface overflow-hidden h-48 relative">
<img class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700" data-alt="A professional close-up photograph of an ESP32 microcontroller board with neatly organized wires connecting to high-tech atmospheric sensors. The lighting is crisp and modern with blue and purple neon highlights that reflect the primary brand color. The background is a clean, minimalist laboratory setting, maintaining a bright and optimistic light-mode aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBytpCRDwKZMIhV4vNItCus29G6ajb0tvnOhpeBW0uch3zDRcJNCgwAcMb7MeHwKJ7vE8TNfNY-_-rTeTfUETDhibfeUtbTeNEM4AtVDhsshXaCigQRyWv4e1v96DF_z2nOhdARXnfZHEBGKbytfL4d41UOzMrSaXCXYXIzJ7u45__L7IJJbU543odb0iXeENUWiiNod7ro0l6hdV9zMgHBEGAtleQ3It1zjd0nFB6UvuB7q5THVs_A7xtY8n-q8eLhiRH8nH_CGcYy">
<div class="absolute inset-0 bg-primary/20 pointer-events-none"></div>
</div>
</div>
</div>
<!-- Bottom Section: Related Research -->
<section class="mt-section-margin">
<div class="flex justify-between items-end mb-8">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Related Research</h2>
<p class="font-body-lg text-surface-dim">More works from the Engineering Department</p>
</div>
<button class="hidden md:flex items-center gap-2 font-label-bold text-primary hover:gap-4 transition-all">
                    View All <span class="material-symbols-outlined">arrow_forward</span>
</button>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gap-default">
<!-- Card 1 -->
<div class="bg-white border-2 border-on-surface rounded-lg p-6 bento-card flex flex-col gap-4">
<div class="h-40 rounded-lg bg-surface-container overflow-hidden mb-2">
<img class="w-full h-full object-cover" data-alt="An artistic high-angle view of a renewable energy wind farm with sleek white turbines standing tall against a bright blue sky. The image has a vibrant and high-energy feel, aligning with a creative and optimistic tech aesthetic. The colors are crisp and saturated, emphasizing a sustainable and modern engineering future." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBfZf5QIVbNHuojUvlInnBtoRKBupLbkbCP2QaQqNyeEmu9lZeCvCPvQrHMc2_mlp1LJ8lNz-jorC_-o4wuOC0lWIWtcEorObxOu8D8sZlrH3o6xbSEPzJnLF9DOsPZQlQYlHO5y67ePGW-a2c-OWOwnYsVaElyg6ODgzliPWbWgmbderKgRX1g8m1hQkXepS6Y-TDG9ojrHiConfrGCe4FUUVci8nYjZV3t7OZZy6IS-vcfA_JekbMOMqF8f8FazK-NC6cj3J3KW7j">
</div>
<span class="bg-accent-pink/10 text-accent-pink px-3 py-1 rounded-full text-xs font-label-bold self-start border border-accent-pink/30">Renewable Energy</span>
<h3 class="font-headline-md text-[24px] leading-tight">Optimasi Panel Surya Statis Berbasis AI</h3>
<p class="font-body-md text-on-surface-variant line-clamp-2">Analisis efisiensi penangkapan energi matahari menggunakan algoritma machine learning...</p>
<div class="flex items-center justify-between mt-auto pt-4 border-t border-surface-container">
<span class="text-xs font-label-bold text-surface-dim">BY: BUDI SANTOSO</span>
<span class="material-symbols-outlined text-primary">arrow_outward</span>
</div>
</div>
<!-- Card 2 -->
<div class="bg-white border-2 border-on-surface rounded-lg p-6 bento-card flex flex-col gap-4">
<div class="h-40 rounded-lg bg-surface-container overflow-hidden mb-2">
<img class="w-full h-full object-cover" data-alt="A futuristic digital illustration of a robotic arm performing precision assembly in a modern smart factory. The scene is illuminated by glowing cyan and lime green lights, reflecting the brand's acidic accent tones. The aesthetic is clean and digitally native, using high contrast between dark machinery and bright, glowing energy lines." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD5wsA8GSUwRmTz0lVEMmSl8BqaHEhpbXQoVO9qPPu1LnXJpv-3h5OVj3eHSdWP92SQLYKuzPDWCekXTDxyzuREMDPbtG-mCWFXI0nFV4_W1cL5WeNeSs0qqMb6yZh21hNwHf_Op3XpJwCgEaytl7LOuZrQgVvDerd-DMyoQKdBLBreo2brnV1gy4xX_hckh59UCimhOoy4hL-8IY68nLvkVB-9SjG0_frcxrZu6Nu8CvvZwjH0IIGo0Eu659xbNhARp7n0cnlNewQD">
</div>
<span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-xs font-label-bold self-start border border-on-secondary-container/30">Robotics</span>
<h3 class="font-headline-md text-[24px] leading-tight">Desain Lengan Robot 5-DOF untuk Industri</h3>
<p class="font-body-md text-on-surface-variant line-clamp-2">Prototipe lengan robotik dengan akurasi mikrometer untuk lini perakitan komponen mikro...</p>
<div class="flex items-center justify-between mt-auto pt-4 border-t border-surface-container">
<span class="text-xs font-label-bold text-surface-dim">BY: AHMAD FAUZI</span>
<span class="material-symbols-outlined text-primary">arrow_outward</span>
</div>
</div>
<!-- Card 3 -->
<div class="bg-white border-2 border-on-surface rounded-lg p-6 bento-card flex flex-col gap-4" style="transform: translateY(0px) scale(1);">
<div class="h-40 rounded-lg bg-surface-container overflow-hidden mb-2">
<img class="w-full h-full object-cover" data-alt="A detailed macro photograph of complex circuitry on a high-end computer motherboard with glowing traces of light mimicking data flow. The visual style is bold and tech-focused, using the primary purple color as a subtle ambient glow. The lighting is sharp, creating deep shadows and bright highlights that emphasize a sense of sophisticated engineering." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-nsxylX_bjUmoKcjhTTKuAdcKX7dZNuOetZx_Gz1op7LHeIDy4L3c0wlsWXXOGmXMbje70owjkt9Z-U4BLZCXfs_Npg90OY_1Iu6PjM1GePHfQLwnxGp_bya0Qk6UHxa_2ZETVUOvDZ3cb2EQwWomabwzAM2LNsKmVY-H9cTc_q3iIofJaR1Rt6Y94yUe-lcmyQe3flHkJ3Tpt38C7s3kMtY9cvWnpDf3RrqaM23hYpIt57Qhx5ZLNT1VE2AtcIuGmAEm6wIW1JIh">
</div>
<span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-label-bold self-start border border-primary/30">Power Systems</span>
<h3 class="font-headline-md text-[24px] leading-tight">Analisis Kestabilan Grid Listrik Mikro</h3>
<p class="font-body-md text-on-surface-variant line-clamp-2">Studi tentang fluktuasi tegangan pada sistem distribusi listrik skala kecil kampus...</p>
<div class="flex items-center justify-between mt-auto pt-4 border-t border-surface-container">
<span class="text-xs font-label-bold text-surface-dim">BY: LINDA WATY</span>
<span class="material-symbols-outlined text-primary">arrow_outward</span>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="flex flex-col md:flex-row justify-between items-center px-container-padding py-section-margin w-full bg-on-surface dark:bg-surface-container-lowest text-surface-dim">
<div class="flex flex-col gap-2 mb-8 md:mb-0">
<span class="font-headline-sm text-headline-sm text-background-cream dark:text-on-surface">Faculty Repo</span>
<p class="font-body-md text-surface-dim">© 2024 University Engineering Library Repository</p>
</div>
<div class="flex flex-wrap gap-8">
<a class="text-surface-dim dark:text-on-surface-variant font-label-bold hover:text-accent-lime transition-colors" href="#">Open Access</a>
<a class="text-surface-dim dark:text-on-surface-variant font-label-bold hover:text-accent-lime transition-colors" href="#">Copyright Policy</a>
<a class="text-surface-dim dark:text-on-surface-variant font-label-bold hover:text-accent-lime transition-colors" href="#">Faculty Help</a>
</div>
</footer>
<script>
        // Micro-interactions
        document.querySelectorAll('.bento-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-8px) scale(1.02)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Simple Copy Citation feedback
        const copyBtn = document.querySelector('button:contains("Copy Citation")') || document.querySelector('button span:contains("content_copy")')?.parentElement;
        if (copyBtn) {
            copyBtn.addEventListener('click', () => {
                const originalText = copyBtn.innerHTML;
                copyBtn.innerHTML = '<span class="material-symbols-outlined">check_circle</span> Copied!';
                copyBtn.classList.add('bg-accent-lime', 'text-on-surface');
                setTimeout(() => {
                    copyBtn.innerHTML = originalText;
                    copyBtn.classList.remove('bg-accent-lime', 'text-on-surface');
                }, 2000);
            });
        }
    </script>


</body></html>