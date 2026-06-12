<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <title>Login Perpustakaan</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 600,
                'GRAD' 0,
                'opsz' 40;
        }

        .view-transition {
            transition: 0.4s;
        }

        .view-hidden {
            opacity: 0;
            transform: translateY(20px);
            pointer-events: none;
            position: absolute;
        }
    </style>
</head>

<body class="bg-[#FDFBF5] overflow-x-hidden">

    <main class="min-h-screen flex flex-col items-center justify-center px-8 py-12 relative">

        <!-- ROLE SELECTION -->

        <div class="view-transition flex flex-col items-center w-full max-w-5xl" id="selection-view">

            <header class="text-center mb-16 max-w-3xl">

                <h1 class="text-5xl font-extrabold mb-4 text-[#1A1A1A]">
                    Selamat Datang di LibraPlay FT Uhamka
                </h1>

                <p class="text-lg text-gray-600">
                    Silakan pilih akses masuk Anda
                </p>

            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 w-full">

                <!-- MAHASISWA -->

                <button
                    class="group relative flex flex-col items-center justify-center p-12 bg-lime-300 border-[4px] border-black rounded-2xl transition-all duration-300 hover:scale-105 shadow-[8px_8px_0px_0px_#1A1A1A]"
                    onclick="toggleView('mahasiswa')">

                    <div class="w-24 h-24 mb-6 rounded-full bg-black flex items-center justify-center text-lime-300">
                        <span class="material-symbols-outlined !text-[48px]">
                            school
                        </span>
                    </div>

                    <h2 class="text-3xl font-bold text-black text-center">
                        Masuk sebagai Mahasiswa
                    </h2>

                </button>

                <!-- ADMIN -->

                <button
                    class="group relative flex flex-col items-center justify-center p-12 bg-indigo-600 border-[4px] border-black rounded-2xl transition-all duration-300 hover:scale-105 shadow-[8px_8px_0px_0px_#1A1A1A]"
                    onclick="toggleView('admin')">

                    <div class="w-24 h-24 mb-6 rounded-full bg-lime-300 flex items-center justify-center text-indigo-600">
                        <span class="material-symbols-outlined !text-[48px]">
                            shield
                        </span>
                    </div>

                    <h2 class="text-3xl font-bold text-white text-center">
                        Masuk sebagai Admin
                    </h2>

                </button>

            </div>

        </div>

        <!-- LOGIN FORM -->

        <div
            class="view-transition view-hidden w-full max-w-md bg-white border-[2px] border-black rounded-2xl p-8 shadow-[12px_12px_0px_0px_rgba(26,26,26,0.1)]"
            id="login-view">

            <div class="flex items-center gap-4 mb-8">

                <div class="w-12 h-12 rounded-full flex items-center justify-center"
                    id="role-indicator-icon">

                    <span class="material-symbols-outlined"
                        id="role-icon-span"></span>

                </div>

                <div>

                    <h3 class="text-3xl font-bold leading-none"
                        id="role-title">
                        Login
                    </h3>

                    <p class="text-gray-500 font-bold">
                        Silakan isi detail akun Anda
                    </p>

                </div>

            </div>

            @if(session('error'))

            <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>

            @endif

            <form action="/login-proses" method="POST" class="space-y-6">

                @csrf

                <input type="hidden" name="role" id="role-input">

                <div class="space-y-2">

                    <label class="font-bold text-black ml-1">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="nama@uhamka.ac.id"
                        required
                        class="w-full px-6 py-4 bg-gray-100 border-[2px] border-black rounded-xl outline-none">

                </div>

                <div class="space-y-2">

                    <label class="font-bold text-black ml-1">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="w-full px-6 py-4 bg-gray-100 border-[2px] border-black rounded-xl outline-none">

                </div>

                <button
                    type="submit"
                    class="w-full py-4 rounded-full text-xl font-bold transition-all hover:scale-[1.02] border-[2px] border-black shadow-[4px_4px_0px_0px_#1A1A1A]"
                    id="submit-btn">

                    Masuk Sekarang

                </button>

            </form>

            <button
                class="mt-8 w-full flex items-center justify-center gap-2 font-bold text-gray-500 hover:text-black transition-colors"
                onclick="toggleView('selection')">

                <span class="material-symbols-outlined !text-[20px]">
                    arrow_back
                </span>

                Kembali ke Pilihan Role

            </button>

        </div>

    </main>

    <script>

        function toggleView(role) {

            const selectionView = document.getElementById('selection-view');
            const loginView = document.getElementById('login-view');

            const roleTitle = document.getElementById('role-title');
            const roleIconSpan = document.getElementById('role-icon-span');

            const roleIndicatorIcon = document.getElementById('role-indicator-icon');

            const submitBtn = document.getElementById('submit-btn');

            document.getElementById('role-input').value = role;

            if (role === 'selection') {

                loginView.classList.add('view-hidden');

                setTimeout(() => {

                    loginView.classList.add('absolute');

                    selectionView.classList.remove('absolute');
                    selectionView.classList.remove('view-hidden');

                }, 300);

            } else {

                selectionView.classList.add('view-hidden');

                if (role === 'mahasiswa') {

                    roleTitle.innerText = 'Login Mahasiswa';

                    roleIconSpan.innerText = 'school';

                    roleIndicatorIcon.className =
                        'w-12 h-12 rounded-full flex items-center justify-center bg-lime-300 text-black border-2 border-black';

                    submitBtn.className =
                        'w-full py-4 rounded-full text-xl font-bold transition-all hover:scale-[1.02] border-[2px] border-black shadow-[4px_4px_0px_0px_#1A1A1A] bg-lime-300 text-black';

                } else {

                    roleTitle.innerText = 'Login Admin';

                    roleIconSpan.innerText = 'shield';

                    roleIndicatorIcon.className =
                        'w-12 h-12 rounded-full flex items-center justify-center bg-indigo-600 text-white border-2 border-black';

                    submitBtn.className =
                        'w-full py-4 rounded-full text-xl font-bold transition-all hover:scale-[1.02] border-[2px] border-black shadow-[4px_4px_0px_0px_#1A1A1A] bg-indigo-600 text-white';
                }

                setTimeout(() => {

                    selectionView.classList.add('absolute');

                    loginView.classList.remove('absolute');
                    loginView.classList.remove('view-hidden');

                }, 300);
            }
        }

    </script>

</body>

</html>