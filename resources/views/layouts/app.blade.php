<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SPK Penentuan Prioritas Produksi') - UMKM Camilan Jimerto</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN with Plugins) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/camilan-palette.js') }}"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f8fafc; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #C7653B; }
        body { background-color: #fff; }

        .dark body { background-color: #18120f; color: #f7f2ed; }
        .dark aside { background-color: #211815 !important; }
        .dark main { background-color: #18120f !important; }
        .dark header,
        .dark [class~="bg-white"] { background-color: #2a211c !important; }

        .dark [class~="bg-slate-50"],
        .dark [class~="bg-slate-100"] { background-color: #302721 !important; }
        .dark [class~="bg-slate-200"] { background-color: #42362f !important; }
        .dark [class~="bg-brand-50"],
        .dark [class~="bg-brand-100"],
        .dark [class~="bg-amber-100"],
        .dark [class~="bg-violet-100"] { background-color: #3a2a22 !important; }
        .dark [class~="bg-sky-100"],
        .dark [class~="bg-blue-100"],
        .dark [class~="bg-emerald-50"],
        .dark [class~="bg-emerald-100"] { background-color: #263127 !important; }
        .dark [class~="bg-rose-50"],
        .dark [class~="bg-rose-100"],
        .dark [class~="bg-red-100"] { background-color: #3a2421 !important; }
        .dark [class~="bg-amber-50"] { background-color: #39301f !important; }

        .dark [class*="divide-slate"] > *,
        .dark [class*="divide-amber"] > *,
        .dark [class*="divide-brand"] > * { border-color: #51443b !important; }
        .dark [class*="border-slate"],
        .dark [class*="border-brand"],
        .dark [class*="border-amber"],
        .dark [class*="border-violet"],
        .dark [class*="border-emerald"],
        .dark [class*="border-sky"],
        .dark [class*="border-blue"],
        .dark [class*="border-rose"] { border-color: #66584e !important; }

        .dark [class*="text-slate-900"],
        .dark [class*="text-slate-800"],
        .dark [class*="text-slate-700"] { color: #fffaf5 !important; }
        .dark [class*="text-slate-600"],
        .dark [class*="text-slate-500"] { color: #cfc2b7 !important; }
        .dark [class*="text-slate-400"] { color: #a99a8f !important; }
        .dark [class*="text-brand-"] { color: #f1a786 !important; }
        .dark [class*="text-amber-"],
        .dark [class*="text-yellow-"] { color: #f7d78a !important; }
        .dark [class*="text-emerald-"],
        .dark [class*="text-green-"],
        .dark [class*="text-sky-"],
        .dark [class*="text-blue-"],
        .dark [class*="text-teal-"] { color: #b9d69b !important; }
        .dark [class*="text-rose-"],
        .dark [class*="text-red-"] { color: #f2a39a !important; }
        .dark [class*="text-violet-"],
        .dark [class*="text-purple-"],
        .dark [class*="text-indigo-"] { color: #d0b6a5 !important; }

        .dark input,
        .dark select,
        .dark textarea,
        .dark option { background-color: #302721 !important; color: #fffaf5 !important; border-color: #66584e !important; }
        .dark input::placeholder,
        .dark textarea::placeholder { color: #a99a8f !important; }
        .dark table { color: #f7f2ed; }
        .dark thead { background-color: #302721 !important; }
        .dark tbody tr { background-color: #241c18; }
        .dark tbody tr:nth-child(even) { background-color: #2b231e; }
        .dark tbody tr:hover { background-color: #3a3028 !important; }
        .dark [role="alert"],
        .dark [role="status"] { filter: saturate(0.85); }
        .dark .apexcharts-canvas,
        .dark .apexcharts-svg { background: transparent !important; }
        .dark .apexcharts-text,
        .dark .apexcharts-datalabel,
        .dark .apexcharts-datalabel-label,
        .dark .apexcharts-datalabel-value,
        .dark .apexcharts-xaxis-label,
        .dark .apexcharts-yaxis-label { fill: #f7f2ed !important; color: #f7f2ed !important; }
        .dark .apexcharts-gridline { stroke: #57483f !important; }
        .dark ::-webkit-scrollbar-track { background: #241b16; }
        .dark ::-webkit-scrollbar-thumb { background: #5f5147; }
    </style>
    <script>
        (() => {
            const savedTheme = localStorage.getItem('camilan-theme');
            const theme = savedTheme === 'dark' || savedTheme === 'light'
                ? savedTheme
                : 'light';
            document.documentElement.classList.toggle('dark', theme === 'dark');
        })();
    </script>
    @stack('styles')
</head>
<body class="h-full text-slate-800 antialiased font-sans flex flex-col"
      x-data="{
          sidebarOpen: false,
          darkMode: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              document.documentElement.classList.toggle('dark', this.darkMode);
              localStorage.setItem('camilan-theme', this.darkMode ? 'dark' : 'light');
          }
      }">

    <div class="min-h-full flex flex-col">
        <div class="flex-1 flex overflow-hidden">
            <!-- Sidebar Navigation -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 transform transition-transform duration-200 ease-in-out md:translate-x-0 md:static md:inset-auto shrink-0 flex flex-col justify-between">
                <div class="p-4 space-y-6 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 border-b border-slate-100 pb-4">
                        <img src="{{ asset('images/camilan-jimerto-logo.png') }}" alt="Logo Camilan Jimerto" class="h-12 w-[72px] rounded-lg border border-slate-100 bg-white object-contain p-1">
                        <span class="min-w-0">
                            <span class="block text-xs font-extrabold leading-tight text-slate-900">Camilan Jimerto</span>
                            <span class="mt-1 block text-[9px] font-semibold uppercase leading-tight tracking-wide text-slate-500">SPK AHP + SAW</span>
                        </span>
                    </a>

                    <!-- Navigation Links -->
                    <div class="space-y-1">
                        <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Menu Utama</div>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard SPK
                        </a>
                        <a href="{{ route('sales-recaps.transactions') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('sales-recaps.transactions') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Data Transaksi Nota
                        </a>
                        <a href="{{ route('history.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('history.*') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Riwayat Aktivitas
                        </a>
                        <a href="{{ route('ahp.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('ahp.*') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Kuesioner Bobot AHP
                        </a>
                    </div>

                    <!-- Admin Operational Management -->
                    <div class="space-y-1">
                        <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                            Kelola Produksi (Admin)
                        </div>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('sales-recaps.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('sales-recaps.index') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Rekap Penjualan Bulanan
                                <span class="ml-auto w-2 h-2 rounded-full bg-emerald-500"></span>
                            </a>
                            <a href="{{ route('sales-recaps.index', ['import' => 1]) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('sales-recaps.index') && request()->boolean('import') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Import Data CSV
                            </a>
                            <a href="{{ route('assessments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('assessments.*') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Penilaian Operasional (C2-C5)
                            </a>
                            <a href="{{ route('runs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('runs.*') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Periode Evaluasi
                            </a>
                            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('products.*') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                30 Alternatif Produk
                            </a>
                            <a href="{{ route('criteria.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition {{ request()->routeIs('criteria.*') ? 'bg-brand-50 text-brand-600 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                5 Kriteria Penilaian
                            </a>
                        @else
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-500">
                                Mode Pemilik UMKM aktif. Anda dapat melihat analisis prioritas & mengisi kuesioner perbandingan kriteria AHP.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="border-t border-slate-200 bg-slate-50 p-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="text-[10px] leading-4 text-slate-500">
                            <div class="font-bold text-slate-700">Metode AHP + SAW</div>
                            <div>Prioritas produksi</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" title="Keluar" aria-label="Keluar dari akun" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-[10px] font-bold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Backdrop for Mobile Sidebar -->
            <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs md:hidden"></div>

            <!-- Main Content Area -->
            <main class="relative flex-1 overflow-y-auto bg-white p-4 pt-16 sm:p-6 sm:pt-6 lg:p-8">
                <button @click="sidebarOpen = true" type="button" aria-label="Buka navigasi" class="fixed left-4 top-3 z-30 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-brand-900 shadow-sm md:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <header class="mb-6 flex flex-col gap-3 rounded-xl border-2 border-brand-300 bg-white p-3 shadow-sm sm:p-4 xl:flex-row xl:items-center xl:justify-between">
                    @if(isset($runs, $currentRun))
                        <div class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
                            <form method="GET" action="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2 sm:flex-1 xl:flex-none">
                                <label for="dashboard-run" class="shrink-0 text-xs font-extrabold uppercase text-slate-700">Periode:</label>
                                <select id="dashboard-run" name="run_id" onchange="this.form.submit()" class="min-w-0 flex-1 rounded-xl border-2 border-brand-300 bg-brand-100 px-3 py-2 text-xs font-bold text-slate-900 outline-none focus:ring-2 focus:ring-brand-600 sm:max-w-[520px]">
                                    @foreach($runs as $r)
                                        <option value="{{ $r->id }}" {{ $r->id == $currentRun->id ? 'selected' : '' }}>
                                            {{ $r->title }} ({{ $r->start_period }} s.d. {{ $r->end_period }}) {{ $r->is_active_dashboard ? '★' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                            <div class="text-[11px] font-medium text-slate-600 sm:border-l-2 sm:border-slate-300 sm:pl-3">
                                Sinkronisasi: <span class="font-bold text-slate-800">{{ $currentRun->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <button type="button"
                                @click="toggleTheme()"
                                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-brand-300 bg-white text-brand-700 shadow-sm transition hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500"
                                :title="darkMode ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
                                :aria-label="darkMode ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'">
                            <svg x-show="!darkMode" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 1012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                            <svg x-show="darkMode" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </button>

                        <div class="flex items-center gap-2 rounded-xl border-2 border-brand-300 bg-brand-100 p-2">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-700 text-sm font-extrabold text-white" aria-hidden="true">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="min-w-0">
                                <span class="block max-w-[180px] truncate text-xs font-extrabold text-slate-900">{{ Auth::user()->name }}</span>
                                <span class="mt-0.5 block text-[10px] font-bold text-slate-700">{{ Auth::user()->role === 'admin' ? 'Admin' : 'Pemilik UMKM' }}</span>
                            </span>
                        </div>

                        <div class="space-y-1">
                            <div class="text-[9px] font-extrabold uppercase tracking-wide text-slate-600">Ganti role · perlu login ulang</div>
                            <div class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-300 bg-slate-100 p-1" role="group" aria-label="Pilih role, perpindahan memerlukan login ulang">
                                @if(Auth::user()->role === 'admin')
                                    <button type="button" disabled aria-current="true" class="cursor-not-allowed rounded-lg border-2 border-brand-800 bg-brand-700 px-3 py-1.5 text-[10px] font-extrabold text-white">Admin · Aktif</button>
                                    <form action="{{ route('role.switch', 'pemilik_umkm') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="rounded-lg border-2 border-transparent bg-white px-3 py-1.5 text-[10px] font-bold text-slate-700 transition hover:border-brand-500 hover:bg-brand-200">Pemilik UMKM</button>
                                    </form>
                                @else
                                    <form action="{{ route('role.switch', 'admin') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="rounded-lg border-2 border-transparent bg-white px-3 py-1.5 text-[10px] font-bold text-slate-700 transition hover:border-brand-500 hover:bg-brand-200">Admin</button>
                                    </form>
                                    <button type="button" disabled aria-current="true" class="cursor-not-allowed rounded-lg border-2 border-brand-800 bg-brand-700 px-3 py-1.5 text-[10px] font-extrabold text-white">Pemilik · Aktif</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </header>
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs" x-data="{ show: true }" x-show="show">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="flex-1 text-sm font-medium">{{ session('success') }}</div>
                        <button @click="show = false" class="text-emerald-500 hover:text-emerald-700">&times;</button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 flex items-start gap-3 shadow-xs" x-data="{ show: true }" x-show="show">
                        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <div class="flex-1 text-sm font-medium">{{ session('warning') }}</div>
                        <button @click="show = false" class="text-amber-500 hover:text-amber-700">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-xs" x-data="{ show: true }" x-show="show">
                        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="flex-1 text-sm font-medium">{{ session('error') }}</div>
                        <button @click="show = false" class="text-rose-500 hover:text-rose-700">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-xl border-2 border-rose-400 bg-rose-100 p-4 text-rose-950 shadow-xs" role="alert" aria-live="assertive">
                        <p class="text-sm font-extrabold">Periksa kembali data yang dimasukkan:</p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs font-semibold">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

