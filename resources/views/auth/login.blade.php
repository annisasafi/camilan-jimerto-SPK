<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK Prioritas Produksi Camilan Jimerto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#fff8e8', 100: '#F7DD7D', 200: '#f3cf69',
                            300: '#ffc16d', 400: '#FF9D50', 500: '#FF9A00',
                            600: '#c96b00', 700: '#8a4a00', 800: '#663900', 900: '#4D2A00'
                        },
                        amber: {
                            50: '#fff8e8', 100: '#F7DD7D', 200: '#f3cf69',
                            300: '#ffc16d', 400: '#FF9D50', 500: '#FF9A00',
                            600: '#c96b00', 700: '#8a4a00', 800: '#663900', 900: '#4D2A00'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --palette-cream: #fff7e8;
            --palette-yellow: #F7DD7D;
            --palette-orange: #FF9A00;
            --palette-brown: #4D2A00;
            --palette-coral: #FF9D50;
        }

        body {
            background:
                radial-gradient(ellipse 66% 82% at -8% 0%, var(--palette-orange) 0 42%, var(--palette-coral) 42% 55%, #f8c58c 55% 67%, transparent 67%),
                radial-gradient(ellipse 66% 82% at 108% 100%, var(--palette-orange) 0 42%, var(--palette-coral) 42% 55%, #f8c58c 55% 67%, transparent 67%),
                var(--palette-cream);
            color: var(--palette-brown);
        }

        .login-card {
            box-shadow: 0 24px 70px rgba(77, 42, 0, 0.16), 0 3px 8px rgba(77, 42, 0, 0.08);
        }

        .login-story {
            isolation: isolate;
            background: linear-gradient(145deg, var(--palette-yellow), #ffe8ad 56%, var(--palette-coral));
        }

        .login-story::before,
        .login-story::after {
            content: "";
            position: absolute;
            z-index: -1;
            border: 1px solid rgba(77, 42, 0, 0.12);
            border-radius: 50%;
        }

        .login-story::before {
            width: 440px;
            height: 440px;
            right: -240px;
            top: -190px;
        }

        .login-story::after {
            width: 330px;
            height: 330px;
            left: -220px;
            bottom: -180px;
        }

        .field-input:focus {
            border-color: var(--palette-orange);
            box-shadow: 0 0 0 3px rgba(255, 154, 0, 0.18);
        }

        @media (max-width: 680px) {
            .login-story { display: none; }
        }
    </style>
</head>
<body class="min-h-full font-sans antialiased">
    <header class="relative z-10 flex h-16 items-center justify-between border-b border-[#4D2A00]/10 bg-white/70 px-5 backdrop-blur-md sm:px-8">
        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#4D2A00] text-sm font-extrabold text-[#F7DD7D]">CJ</div>
            <div>
                <div class="text-sm font-extrabold tracking-tight text-[#4D2A00]">Camilan Jimerto</div>
                <div class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#8a4a00]">Sistem Pendukung Keputusan</div>
            </div>
        </div>
        <span class="hidden text-xs font-semibold text-[#704000] sm:block">AHP + SAW · Prioritas Produksi</span>
    </header>

    <main class="relative flex min-h-[calc(100vh-4rem)] items-center justify-center px-4 py-8 sm:px-8">
        <section class="login-card grid w-full max-w-5xl overflow-hidden rounded-[26px] bg-white sm:grid-cols-2" aria-label="Masuk ke sistem">
            <div class="login-story relative hidden min-h-[570px] flex-col justify-between overflow-hidden p-8 sm:flex lg:p-10">
                <div class="flex items-center gap-3">
                    <!-- <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#4D2A00] text-sm font-extrabold text-[#F7DD7D] shadow-lg">CJ</div> -->
                    <!-- <div>
                        <div class="text-sm font-extrabold text-[#4D2A00]">Camilan Jimerto</div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#704000]">Pamekasan, Madura</div>
                    </div> -->
                </div>

                <div class="relative z-10 py-8">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-[#4D2A00]/10 bg-white/55 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#704000]">
                        <span class="h-2 w-2 rounded-full bg-[#FF9A00]"></span>
                        Produksi lebih terarah
                    </div>
                    <h1 class="max-w-sm text-3xl font-extrabold leading-tight tracking-tight text-[#4D2A00] lg:text-4xl">
                        Keputusan tepat, camilan makin unggul.
                    </h1>
                    <p class="mt-4 max-w-sm text-sm leading-6 text-[#704000]">
                        Kelola data dan tentukan prioritas produksi dengan analisis AHP dan SAW.
                    </p>

                    <div class="mt-8 rounded-2xl border border-white/60 bg-white/75 p-4 shadow-xl shadow-[#4D2A00]/10 backdrop-blur-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-[#8a4a00]">Ringkasan sistem</div>
                                <div class="mt-1 text-sm font-extrabold text-[#4D2A00]">Prioritas produksi</div>
                            </div>
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F7DD7D] text-lg text-[#4D2A00]">✦</div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <span class="w-16 text-[10px] font-bold text-[#704000]">Utama</span>
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-[#F7DD7D]/70"><div class="h-full w-[82%] rounded-full bg-[#4D2A00]"></div></div>
                                <span class="text-[10px] font-extrabold text-[#4D2A00]">82%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-16 text-[10px] font-bold text-[#704000]">Menengah</span>
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-[#F7DD7D]/70"><div class="h-full w-[58%] rounded-full bg-[#FF9A00]"></div></div>
                                <span class="text-[10px] font-extrabold text-[#4D2A00]">58%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-16 text-[10px] font-bold text-[#704000]">Evaluasi</span>
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-[#F7DD7D]/70"><div class="h-full w-[36%] rounded-full bg-[#FF9D50]"></div></div>
                                <span class="text-[10px] font-extrabold text-[#4D2A00]">36%</span>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 border-t border-[#4D2A00]/10 pt-3 text-[10px] font-semibold text-[#704000]">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#4D2A00] text-white">✓</span>
                            Analisis berbasis data penjualan
                        </div>
                    </div>
                </div>
                <div class="text-[10px] font-semibold text-[#704000]/80">UMKM Camilan Jimerto · Sistem SPK AHP + SAW</div>
            </div>

            <div class="flex flex-col justify-center p-6 sm:p-8 lg:p-12">
                <div class="mb-7">
                    <div class="mb-2 text-xs font-extrabold uppercase tracking-[0.18em] text-[#c96b00]">Selamat datang</div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-[#4D2A00] sm:text-3xl">Halaman Login</h2>
                    <p class="mt-2 text-sm text-slate-500">Masuk untuk mengelola prioritas produksi Camilan Jimerto.</p>
                </div>

                @if(session('info'))
                    <div class="mb-4 rounded-xl border border-[#F7DD7D] bg-[#fff8e8] p-3 text-xs text-[#663900]">
                        {{ session('info') }}
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-4 rounded-xl border border-[#FF9D50]/50 bg-[#fff2e9] p-3 text-xs text-[#8a4a00]">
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

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Email Pengguna</label>
                        <input id="email" type="email" name="email" value="{{ old('email', 'admin@jimerto.test') }}" required autofocus
                            class="field-input w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" value="password" required
                                class="field-input w-full rounded-xl border border-slate-300 px-4 py-3 pr-12 text-sm text-slate-800 outline-none transition">
                            <button id="toggle-password" type="button" class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-500 transition hover:text-[#4D2A00] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF9A00]" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password">
                                <svg id="password-eye-open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="password-eye-closed" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.585 10.587a2 2 0 002.828 2.828"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.88 5.09A10.7 10.7 0 0112 4.88c4.478 0 8.268 2.943 9.542 7a10.7 10.7 0 01-3.08 4.55M6.61 6.61A10.7 10.7 0 002.458 12c1.274 4.057 5.065 7 9.542 7 1.21 0 2.37-.21 3.45-.59"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-center text-xs text-slate-600">
                        <input type="checkbox" name="remember" class="mr-2 rounded text-[#c96b00] focus:ring-[#FF9A00]">
                        Ingat sesi saya
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-[#FF9A00] to-[#FF9D50] px-4 py-3 text-sm font-extrabold text-white shadow-lg shadow-[#FF9A00]/20 transition hover:brightness-95 active:scale-[0.99]">
                        Masuk ke Sistem
                    </button>
                </form>

                <div class="mt-6 border-t border-slate-200 pt-5">
                    <div class="mb-3 text-center text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                        Akses cepat pengujian
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('quick-login', 'admin') }}" class="group rounded-xl border border-slate-200 p-3 text-center transition hover:border-[#FF9A00] hover:bg-[#fff8e8]">
                            <div class="mx-auto mb-1.5 flex h-8 w-8 items-center justify-center rounded-lg bg-[#4D2A00] text-[10px] font-extrabold text-white transition group-hover:scale-105">ADM</div>
                            <span class="block text-xs font-bold text-slate-800">Admin Produksi</span>
                            <span class="mt-0.5 block text-[10px] text-slate-500">Kelola Data &amp; Rekap</span>
                        </a>
                        <a href="{{ route('quick-login', 'pemilik_umkm') }}" class="group rounded-xl border border-slate-200 p-3 text-center transition hover:border-[#FF9D50] hover:bg-[#fff2e9]">
                            <div class="mx-auto mb-1.5 flex h-8 w-8 items-center justify-center rounded-lg bg-[#FF9D50] text-[10px] font-extrabold text-[#4D2A00] transition group-hover:scale-105">OWN</div>
                            <span class="block text-xs font-bold text-slate-800">Pemilik UMKM</span>
                            <span class="mt-0.5 block text-[10px] text-slate-500">Kuesioner AHP &amp; SPK</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <script>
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
