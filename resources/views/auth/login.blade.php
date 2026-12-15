<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SPK Prioritas Produksi Camilan Jimerto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/camilan-palette.js') }}"></script>
    <script>
        (() => {
            const savedTheme = localStorage.getItem('camilan-theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        :root {
            --palette-cream: #FAF6EF;
            --palette-brown: #3B2A22;
            --palette-terracotta: #C7653B;
            --palette-gold: #E5B45B;
            --palette-olive: #687A52;
            --palette-white: #FFFFFF;
            --palette-orange: #FF9800;
            --palette-pale-yellow: #FFE39B;
            --palette-peach: #F7C28B;
            --palette-ivory: #FFF7E9;
            --palette-coral: #FF9850;
            --palette-muted: #776D64;
            --palette-subtle: #A39990;
            --palette-border: #E9DED2;
        }

        body {
            background: var(--palette-cream);
            color: var(--palette-brown);
            font-family: "Poppins", sans-serif;
        }

        .story-panel {
            isolation: isolate;
            background: linear-gradient(145deg, var(--palette-terracotta), var(--palette-coral));
        }

        .story-panel::before,
        .story-panel::after {
            content: "";
            position: absolute;
            z-index: -1;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.08);
        }

        .story-panel::before {
            width: 300px;
            height: 300px;
            top: -155px;
            right: -120px;
        }

        .story-panel::after {
            width: 250px;
            height: 250px;
            bottom: -155px;
            left: -100px;
        }

        .field-input:focus {
            border-color: var(--palette-terracotta);
            box-shadow: 0 0 0 3px rgba(199, 101, 59, 0.14);
        }

        .dark body { background: #18120f; color: #fffaf5; }
        .dark main > section:last-child { background: #18120f; }
        .dark main > section:last-child h2,
        .dark main > section:last-child [class*="text-[#3B2A22]"] { color: #fffaf5 !important; }
        .dark main > section:last-child [class*="text-[#776D64]"],
        .dark main > section:last-child [class*="text-[#A39990]"] { color: #cfc2b7 !important; }
        .dark main > section:last-child [class*="bg-white"] { background: #302721 !important; }
        .dark main > section:last-child [class*="border-[#E9DED2]"] { border-color: #66584e !important; }
        .dark .field-input { background: #302721 !important; color: #fffaf5 !important; border-color: #66584e !important; }
        .dark .field-input::placeholder { color: #a99a8f !important; }
        .dark #theme-toggle { background: #302721; color: #f7d78a; border-color: #66584e; }

        @media (max-width: 767px) {
            .story-panel::before { width: 180px; height: 180px; top: -100px; right: -85px; }
            .story-panel::after { display: none; }
        }
    </style>
</head>
<body class="min-h-full antialiased">
    <button id="theme-toggle" type="button"
            class="fixed right-4 top-4 z-50 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E9DED2] bg-white text-[#3B2A22] shadow-lg transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7653B]"
            aria-label="Ganti mode tampilan">
        <svg id="theme-moon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 1012 21a9.003 9.003 0 008.354-5.646z"/>
        </svg>
        <svg id="theme-sun" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
    </button>
    <main class="grid min-h-screen md:grid-cols-2" aria-label="Masuk ke SPK Camilan Jimerto">
        <section class="story-panel relative flex min-h-[360px] flex-col justify-between overflow-hidden px-7 py-8 text-white sm:px-12 sm:py-10 md:min-h-screen md:px-12 lg:px-16 lg:py-12">
            <a href="{{ route('login') }}" class="relative z-10 inline-flex w-fit items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#C7653B]">
                <img src="{{ asset('images/camilan-jimerto-logo.png') }}" alt="Logo Camilan Jimerto" class="h-14 w-[84px] rounded-lg bg-white object-contain p-1">
                <span>
                    <span class="block text-sm font-extrabold tracking-tight">Sistem Prioritas Produksi</span>
                    <span class="block text-[10px] font-medium text-white">Pamekasan, Madura</span>
                </span>
            </a>

            <div class="relative z-10 max-w-lg py-9 md:py-12">
                <p class="mb-4 text-xs font-bold uppercase tracking-[0.16em] text-white">Sistem Pendukung Keputusan</p>
                <h1 class="max-w-md text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-[42px]">
                    Produksi apa yang harus didahulukan hari ini?
                </h1>
                <p class="mt-4 max-w-md text-sm leading-6 text-white">
                    Bandingkan 30 produk camilan dengan lima kriteria menggunakan metode AHP dan SAW, lalu tentukan prioritas produksi dengan lebih yakin.
                </p>

                <ul class="mt-7 space-y-3 text-xs font-semibold text-white">
                    <li class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#E5B45B] text-[#3B2A22]" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        Bobot kriteria dengan pemeriksaan konsistensi
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#687A52] text-white" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V5m0 14h16M8 15v-4m4 4V8m4 7v-6"/></svg>
                        </span>
                        Peringkat produk berdasarkan data penjualan dan operasional
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#FFE39B] text-[#3B2A22]" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        Simulasi perubahan bobot tanpa mengubah data utama
                    </li>
                </ul>
            </div>

            <p class="relative z-10 text-[10px] font-medium leading-5 text-white">
                Rekomendasi sistem menjadi bahan pertimbangan, bukan pengganti keputusan pemilik.
            </p>
        </section>

        <section class="flex min-h-[600px] items-center justify-center px-6 py-10 sm:px-10 md:min-h-screen md:px-12 lg:px-16" aria-labelledby="login-heading">
            <div class="w-full max-w-[420px]">
                <header class="mb-7">
                    <h2 id="login-heading" class="text-2xl font-extrabold tracking-tight text-[#3B2A22] sm:text-[28px]">Selamat datang kembali</h2>
                    <p class="mt-2 text-sm text-[#776D64]">Masuk untuk melihat rekomendasi produksi.</p>
                </header>

                @if(session('info'))
                    <div class="mb-4 rounded-xl border-2 border-[#B47C26] bg-[#E5B45B] p-3 text-xs font-semibold text-[#3B2A22]" role="status">
                        {{ session('info') }}
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-4 rounded-xl border-2 border-[#9D4529] bg-[#C7653B] p-3 text-xs font-semibold text-white" role="status">
                        {{ session('warning') }}
                    </div>
                @endif

                @if($errors->any() || session('error'))
                    <div class="mb-4 flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-800" role="alert" aria-live="assertive">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <strong class="font-extrabold">Login gagal.</strong>
                            <span>{{ session('error') ?? $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <div class="mb-5">
                    <p class="mb-2 text-[11px] font-bold text-[#3B2A22]">Pilih peran untuk masuk</p>
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('login', ['role' => 'pemilik_umkm']) }}" aria-current="{{ $selectedRole === 'pemilik_umkm' ? 'page' : 'false' }}" class="group flex min-h-[58px] items-center gap-2.5 rounded-xl border px-3 py-2.5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7653B] {{ $selectedRole === 'pemilik_umkm' ? 'border-[#C7653B] bg-[#C7653B]/5 ring-1 ring-[#C7653B]' : 'border-[#E9DED2] bg-white hover:border-[#C7653B] hover:bg-[#C7653B]/5' }}">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#687A52]/10 text-[#687A52]" aria-hidden="true">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <span>
                                <span class="block text-xs font-bold text-[#3B2A22]">Pemilik</span>
                                <span class="block text-[10px] text-[#776D64]">Bobot &amp; rekomendasi</span>
                            </span>
                        </a>
                        <a href="{{ route('login', ['role' => 'admin']) }}" aria-current="{{ $selectedRole === 'admin' ? 'page' : 'false' }}" class="group flex min-h-[58px] items-center gap-2.5 rounded-xl border px-3 py-2.5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7653B] {{ $selectedRole === 'admin' ? 'border-[#C7653B] bg-[#C7653B]/5 ring-1 ring-[#C7653B]' : 'border-[#E9DED2] bg-white hover:border-[#C7653B] hover:bg-[#C7653B]/5' }}">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#E5B45B]/20 text-[#8A6220]" aria-hidden="true">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M10 11a4 4 0 100-8 4 4 0 000 8zm10-4a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </span>
                            <span>
                                <span class="block text-xs font-bold text-[#3B2A22]">Admin</span>
                                <span class="block text-[10px] text-[#776D64]">Kelola data</span>
                            </span>
                        </a>
                    </div>
                </div>

                <p class="mb-4 text-[11px] text-[#776D64]">
                    {{ $selectedRole === 'admin' ? 'Masuk sebagai Admin untuk mengelola data.' : ($selectedRole === 'pemilik_umkm' ? 'Masuk sebagai Pemilik UMKM untuk melihat rekomendasi.' : 'Pilih peran, lalu masukkan email dan kata sandi akun.') }}
                </p>

                <div class="mb-5 flex items-center gap-3 text-[10px] font-semibold text-[#A39990]">
                    <span class="h-px flex-1 bg-[#E9DED2]"></span>
                    EMAIL DAN KATA SANDI
                    <span class="h-px flex-1 bg-[#E9DED2]"></span>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    @if($selectedRole)
                        <input type="hidden" name="role" value="{{ $selectedRole }}">
                    @endif
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold text-[#3B2A22]">Email</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A39990]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                            </svg>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required autofocus
                                class="field-input w-full rounded-xl border border-[#E9DED2] bg-white py-3 pl-10 pr-4 text-sm text-[#3B2A22] outline-none transition placeholder:text-[#A39990]">
                        </div>
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label for="password" class="block text-xs font-semibold text-[#3B2A22]">Kata sandi</label>
                        </div>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A39990]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 10V7a5 5 0 0110 0v3m-11 0h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7a2 2 0 012-2zm5 4v3"/>
                            </svg>
                            <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required
                                class="field-input w-full rounded-xl border border-[#E9DED2] bg-white py-3 pl-10 pr-12 text-sm text-[#3B2A22] outline-none transition placeholder:text-[#A39990]">
                            <button id="toggle-password" type="button" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#A39990] transition hover:text-[#3B2A22] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7653B]" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password">
                                <svg id="password-eye-open" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="password-eye-closed" class="hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.585 10.587a2 2 0 002.828 2.828"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.88 5.09A10.7 10.7 0 0112 4.88c4.478 0 8.268 2.943 9.542 7a10.7 10.7 0 01-3.08 4.55M6.61 6.61A10.7 10.7 0 002.458 12c1.274 4.057 5.065 7 9.542 7 1.21 0 2.37-.21 3.45-.59"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-center gap-2 text-xs text-[#776D64]">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[#D8CBBE] text-[#C7653B] focus:ring-[#C7653B]">
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#C7653B] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#AD5431] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7653B] focus-visible:ring-offset-2 active:scale-[0.99]">
                        Masuk
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                    </button>
                </form>

                <p class="mt-6 text-center text-[11px] leading-5 text-[#A39990]">
                    Masuk pada sistem Camilan Jimerto.
                </p>
            </div>
        </section>
    </main>

    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const themeMoon = document.getElementById('theme-moon');
        const themeSun = document.getElementById('theme-sun');

        const syncThemeButton = () => {
            const isDark = document.documentElement.classList.contains('dark');
            themeMoon.classList.toggle('hidden', isDark);
            themeSun.classList.toggle('hidden', !isDark);
            themeToggle.setAttribute('aria-label', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
            themeToggle.setAttribute('title', isDark ? 'Mode terang' : 'Mode gelap');
        };

        syncThemeButton();
        themeToggle.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('camilan-theme', isDark ? 'dark' : 'light');
            syncThemeButton();
        });

        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('toggle-password');
        const passwordEyeOpen = document.getElementById('password-eye-open');
        const passwordEyeClosed = document.getElementById('password-eye-closed');

        passwordToggle.addEventListener('click', () => {
            const isVisible = passwordInput.type === 'text';
            passwordInput.type = isVisible ? 'password' : 'text';
            passwordToggle.setAttribute('aria-pressed', String(!isVisible));
            passwordToggle.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
            passwordEyeOpen.classList.toggle('hidden', !isVisible);
            passwordEyeClosed.classList.toggle('hidden', isVisible);
        });
    </script>
</body>
</html>
