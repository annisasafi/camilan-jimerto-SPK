@extends('layouts.app')

@section('title', 'Dashboard SPK Prioritas Produksi')

@section('content')
<div class="dashboard-page space-y-5" x-data="dashboardHandler()">
    <!-- Dashboard Greeting -->
    <div class="flex flex-col gap-4 rounded-xl border-2 border-amber-300 bg-amber-100 p-5 shadow-sm md:flex-row md:items-center md:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Selamat datang, {{ Auth::user()->name }}</h1>
                @if($currentRun->is_active_dashboard)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                        Dashboard Utama
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-600 mt-1">
                {{ Auth::user()->role === 'admin' ? 'Admin · Kelola data dan pantau rekomendasi produksi.' : 'Pemilik UMKM · Tinjau rekomendasi dan bobot kriteria.' }}
                Periode {{ $currentRun->start_period }} s.d. {{ $currentRun->end_period }}.
            </p>
        </div>

        @if(Auth::user()->isAdmin())
            <a href="{{ route('sales-recaps.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border-2 border-brand-300 bg-brand-100 px-3 py-2 text-xs font-bold text-brand-800 transition hover:bg-brand-200">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Update Rekap Penjualan
            </a>
        @endif
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Evaluated Products -->
        <a href="{{ Auth::user()->isAdmin() ? route('products.index') : '#rankingChart' }}" aria-label="Lihat produk yang dinilai" class="relative block overflow-hidden rounded-xl border-2 border-emerald-400 bg-gradient-to-br from-emerald-500 to-teal-700 p-5 text-white shadow-md transition duration-200 hover:-translate-y-1 hover:brightness-105 hover:shadow-xl focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-300">
            <div class="relative z-10">
                <div class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Produk Dinilai</div>
                <div class="mt-1 text-3xl font-extrabold">{{ $evaluatedProductsCount }}</div>
                <div class="mt-1 text-xs text-emerald-100">dari 30 alternatif produk</div>
            </div>
            <div class="absolute -right-3 -bottom-3 text-emerald-300 font-black text-7xl select-none">30</div>
        </a>

        <!-- Top Priority Count -->
        <a href="#rankingChart" aria-label="Lihat peringkat prioritas utama" class="flex flex-col justify-between rounded-xl border-2 border-emerald-300 bg-emerald-50 p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-300">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Prioritas Utama</div>
                <div class="mt-1 text-3xl font-black text-emerald-700">{{ $tierCounts['utama'] }}</div>
            </div>
            <div class="mt-2 text-xs text-slate-600">
                Produk untuk dijadwalkan produksi rutin
            </div>
        </a>

        <!-- AHP Consistency -->
        <a href="{{ route('ahp.index', ['run_id' => $currentRun->id]) }}" aria-label="Lihat detail konsistensi AHP" class="flex flex-col justify-between rounded-xl border-2 border-sky-300 bg-sky-50 p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-sky-500 hover:shadow-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-sky-300">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-600">Status Konsistensi AHP</div>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-2xl font-black {{ $currentRun->is_consistent ? 'text-emerald-600' : 'text-rose-600' }}">
                        CR = {{ number_format((float) $currentRun->consistency_ratio, 4) }}
                    </span>
                    @if($currentRun->is_consistent)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                            Konsisten (≤0.10)
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                            Perlu Revisi (>0.10)
                        </span>
                    @endif
                </div>
            </div>
            <div class="mt-2 text-xs text-slate-600">
                λ maks: <strong class="text-slate-700">{{ number_format((float) $currentRun->lambda_max, 4) }}</strong> • CI: <strong class="text-slate-700">{{ number_format((float) $currentRun->consistency_index, 4) }}</strong>
            </div>
        </a>

        <!-- Sales Transactions -->
        <a href="{{ route('sales-recaps.transactions') }}" aria-label="Lihat data transaksi penjualan" class="flex flex-col justify-between rounded-xl border-2 border-brand-300 bg-brand-50 p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-brand-500 hover:shadow-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-300">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-brand-700">Transaksi Penjualan</div>
                <div class="mt-1 text-2xl font-black text-brand-700">
                    {{ number_format($totalTransactions, 0, ',', '.') }}
                </div>
            </div>
            <div class="mt-2 flex items-center justify-between text-xs text-slate-600">
                <span>Volume: <strong class="text-slate-700">{{ number_format($totalDemandUnits, 0, ',', '.') }} unit</strong></span>
                <span class="text-[10px] font-medium text-slate-600">Periode aktif</span>
            </div>
        </a>
    </div>

    @if($adminOverview)
        @include('dashboard.admin-summary')
    @endif

    <!-- Tier Cluster Badges Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="flex items-center justify-between rounded-xl border-2 border-emerald-300 bg-emerald-100 p-3.5">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white font-black flex items-center justify-center text-xs">
                    {{ $tierCounts['utama'] }}
                </div>
                <div>
                    <div class="text-xs font-bold text-emerald-950">Prioritas Utama (Rank 1 - 10)</div>
                    <div class="text-[11px] text-emerald-700">Produksi rutin harian/mingguan (Anti-Stockout)</div>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-between rounded-xl border-2 border-amber-300 bg-amber-100 p-3.5">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-amber-500 text-white font-black flex items-center justify-center text-xs">
                    {{ $tierCounts['menengah'] }}
                </div>
                <div>
                    <div class="text-xs font-bold text-amber-950">Prioritas Menengah (Rank 11 - 20)</div>
                    <div class="text-[11px] text-amber-700">Diproduksi dengan kapasitas mesin & pekerja sisa</div>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-between rounded-xl border-2 border-rose-300 bg-rose-100 p-3.5">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-rose-500 text-white font-black flex items-center justify-center text-xs">
                    {{ $tierCounts['rendah'] }}
                </div>
                <div>
                    <div class="text-xs font-bold text-rose-950">Prioritas Rendah (Rank 21 - 30)</div>
                    <div class="text-[11px] text-rose-700">Make-to-Order / diproduksi saat ada pesanan nota khusus</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-width product ranking chart -->
    <div class="grid grid-cols-1 gap-5">
        <!-- Horizontal Bar Chart: 30 Products -->
        <div class="flex flex-col rounded-xl border-2 border-brand-400 bg-brand-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Grafik Peringkat Skor SAW (30 Produk)</h2>
                    <p class="text-xs text-slate-600">Klik batang produk untuk membuka analisis mendalam (Drill-Down Level 2)</p>
                </div>
                <span class="text-xs bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg font-medium">Interaktif ApexCharts</span>
            </div>
            <div id="rankingChart" class="flex-1 w-full min-h-[550px]"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-2">
        <div>
            <section class="rounded-xl border-2 border-amber-400 bg-amber-100 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Highlights</h2>
                        <p class="text-[11px] text-slate-600 mt-0.5">Produk dengan skor tertinggi pada periode ini</p>
                    </div>
                    <span class="rounded-lg bg-brand-50 px-2 py-1 text-[10px] font-bold text-brand-700">Top 8</span>
                </div>
                <div class="divide-y divide-slate-100">
                @foreach($rankingHighlights as $item)
                    <button type="button" @click="openProductDrilldown({{ $item['product_id'] }})" class="flex w-full items-center gap-2.5 py-2.5 text-left transition hover:bg-brand-100">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $item['rank'] === 1 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }} text-[11px] font-extrabold">
                            {{ $item['rank'] }}
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-xs font-bold text-slate-800">{{ $item['product_name'] }}</span>
                            <span class="block truncate text-[10px] font-medium text-slate-600">Faktor dominan: {{ $item['dominant_criterion'] }}</span>
                        </span>
                        <span class="shrink-0 text-right">
                            <span class="block text-xs font-extrabold text-brand-700">{{ number_format((float) $item['final_score'], 4) }}</span>
                            <span class="text-[9px] font-bold uppercase {{ $item['priority_tier'] === 'utama' ? 'text-emerald-700' : ($item['priority_tier'] === 'menengah' ? 'text-amber-700' : 'text-rose-700') }}">{{ $item['priority_tier'] }}</span>
                        </span>
                    </button>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- AHP Criteria Weights & Interactive Drill-Down -->
        <div class="flex flex-col justify-between rounded-xl border-2 border-emerald-400 bg-emerald-100 p-5 shadow-sm">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Bobot Kriteria AHP</h2>
                    <a href="{{ route('ahp.index', ['run_id' => $currentRun->id]) }}" class="text-xs text-brand-600 hover:text-brand-700 font-bold">
                        Ubah Bobot &rarr;
                    </a>
                </div>
                <p class="text-xs text-slate-600 mb-3">Klik kriteria pada chart untuk melihat distribusi 30 produk pada kriteria tersebut</p>
                <div id="ahpChart" class="min-h-[260px]"></div>

                <!-- Criteria Table List -->
                <div class="space-y-2 mt-4">
                    @foreach($criteria as $c)
                        <button type="button" @click="openCriterionDrilldown({{ $c->id }})" class="w-full text-left p-2.5 rounded-xl border-2 border-emerald-300 bg-white hover:border-brand-500 hover:bg-brand-100 transition flex items-center justify-between group">
                            <div>
                                <span class="text-xs font-bold text-slate-800 group-hover:text-brand-700">{{ $c->code }} - {{ $c->name }}</span>
                                <div class="text-[10px] font-medium text-slate-600">{{ $c->attribute_type === 'benefit' ? 'Benefit (Makin tinggi makin baik)' : 'Cost (Makin rendah makin baik)' }}</div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-black text-slate-900">{{ number_format(($weights[$c->id] ?? 0) * 100, 1) }}%</span>
                                <span class="text-[10px] text-brand-600 font-semibold block group-hover:underline">Detail &rarr;</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- What-if quick trigger -->
            <div class="mt-5 pt-4 border-t border-slate-200">
                <button type="button" @click="simulatorOpen = !simulatorOpen" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-sm transition">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Buka Simulator Sensitivitas (What-If)
                </button>
            </div>
        </div>
    </div>

    <!-- What-If Sensitivity Simulator Drawer / Panel -->
    <div x-show="simulatorOpen" x-cloak class="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-6 rounded-2xl shadow-xl border border-slate-700 transition space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-4 border-b border-slate-700">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-ping"></span>
                    <h3 class="text-base font-extrabold tracking-tight text-white">Simulator Sensitivitas Real-Time (What-If Analysis)</h3>
                </div>
                <p class="text-xs text-slate-300 mt-1">
                    Geser slider bobot di bawah ini untuk melihat simulasi perubahan peringkat produk secara langsung tanpa mengubah data database.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-300">Total Bobot:</span>
                <span class="text-sm font-black px-3 py-1 rounded-lg border-2" :class="simTotalWeight === 100 ? 'bg-emerald-600 text-white border-emerald-400' : 'bg-rose-700 text-white border-rose-400'" x-text="simTotalWeight + '%'"></span>
                <button @click="resetSimulatorWeights()" class="text-xs px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-200 font-semibold transition">
                    Reset Bobot
                </button>
                <button @click="simulatorOpen = false" class="text-slate-400 hover:text-white p-1.5">&times;</button>
            </div>
        </div>

        <!-- Sliders Grid for C1 - C5 -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($criteria as $c)
                <div class="bg-slate-800 p-3.5 rounded-xl border-2 border-slate-600">
                    <div class="flex justify-between items-center text-xs mb-1.5">
                        <span class="font-bold text-amber-300">{{ $c->code }}</span>
                        <span class="font-black text-white text-sm" x-text="simWeights[{{ $c->id }}] + '%'"></span>
                    </div>
                    <div class="text-[11px] text-slate-300 font-medium truncate mb-2">{{ $c->name }}</div>
                    <input type="range" min="0" max="100" step="1"
                        x-model.number="simWeights[{{ $c->id }}]"
                        @input="handleWeightInput({{ $c->id }})"
                        class="w-full accent-amber-500 cursor-pointer">
                </div>
            @endforeach
        </div>

        <!-- Simulation Results Preview Table -->
        <div x-show="simulatedRankings.length > 0" class="pt-2">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-300 mb-2 flex items-center justify-between">
                <span>Hasil Simulasi Pemeringkatan Baru (Top 10)</span>
                <span class="text-[11px] font-medium text-slate-200">Perubahan posisi dibanding ranking dasar</span>
            </div>
            <div class="overflow-x-auto rounded-xl border border-slate-700">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-800 text-slate-300 uppercase font-semibold">
                        <tr>
                            <th class="p-2.5">Simulasi</th>
                            <th class="p-2.5">Dasar</th>
                            <th class="p-2.5">Pergeseran</th>
                            <th class="p-2.5">Produk</th>
                            <th class="p-2.5">Skor Baru</th>
                            <th class="p-2.5">Klaster Baru</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700 bg-slate-800">
                        <template x-for="item in simulatedRankings.slice(0, 10)" :key="item.product_id">
                            <tr>
                                <td class="p-2.5 font-black text-amber-400" x-text="'#' + item.rank"></td>
                                <td class="p-2.5 text-slate-400" x-text="'#' + item.old_rank"></td>
                                <td class="p-2.5 font-bold">
                                    <span x-show="item.rank_diff > 0" class="text-emerald-400 flex items-center gap-0.5">
                                        &uarr; <span x-text="'+' + item.rank_diff"></span>
                                    </span>
                                    <span x-show="item.rank_diff < 0" class="text-rose-400 flex items-center gap-0.5">
                                        &darr; <span x-text="item.rank_diff"></span>
                                    </span>
                                    <span x-show="item.rank_diff === 0" class="text-slate-400">=</span>
                                </td>
                                <td class="p-2.5 font-bold text-white" x-text="item.product_name + ' (' + item.product_code + ')'"></td>
                                <td class="p-2.5 font-mono text-slate-200" x-text="item.final_score"></td>
                                <td class="p-2.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase"
                                        :class="item.priority_tier === 'utama' ? 'bg-emerald-700 text-white' : (item.priority_tier === 'menengah' ? 'bg-amber-600 text-white' : 'bg-rose-700 text-white')"
                                        x-text="item.priority_tier"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <form action="{{ route('simulations.scenarios.store') }}" method="POST" class="flex flex-col gap-3 rounded-xl border-2 border-amber-400 bg-amber-300 p-4 sm:flex-row sm:items-end sm:justify-between">
            @csrf
            <input type="hidden" name="run_id" value="{{ $currentRun->id }}">
            @foreach($criteria as $criterion)
                <input type="hidden" name="weights[{{ $criterion->id }}]" :value="simWeights[{{ $criterion->id }}]">
            @endforeach
            <label class="min-w-0 flex-1 text-xs font-extrabold text-amber-950">
                Nama skenario
                <input type="text" name="title" required maxlength="120" placeholder="Contoh: Prioritas penjualan"
                       class="mt-1 w-full rounded-lg border-2 border-amber-500 bg-white px-3 py-2 text-xs font-semibold text-slate-900 outline-none focus:ring-2 focus:ring-amber-700">
            </label>
            <button type="submit" class="rounded-lg border-2 border-amber-900 bg-amber-800 px-4 py-2 text-xs font-extrabold text-white transition hover:bg-amber-900">
                Simpan sebagai skenario
            </button>
        </form>
    </div>

    @include('dashboard.simulation-scenarios')

    <!-- Peringkat SAW 30 Produk Table Section -->
    <div class="space-y-4 rounded-xl border-2 border-sky-400 bg-sky-100 p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Tabel Lengkap Peringkat & Rekomendasi Produksi</h2>
                <p class="text-xs text-slate-600">Pilih baris produk untuk membuka drill-down, atau centang 2-3 produk untuk komparasi head-to-head</p>
            </div>

            <!-- Filters & Comparison Button -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Cluster Filter -->
                <div class="flex items-center bg-slate-100 p-1 rounded-xl text-xs font-semibold">
                    <button type="button" @click="clusterFilter = 'all'" :class="clusterFilter === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600'" class="px-3 py-1.5 rounded-lg transition">
                        Semua ({{ $evaluatedProductsCount }})
                    </button>
                    <button type="button" @click="clusterFilter = 'utama'" :class="clusterFilter === 'utama' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600'" class="px-3 py-1.5 rounded-lg transition">
                        Utama ({{ $tierCounts['utama'] }})
                    </button>
                    <button type="button" @click="clusterFilter = 'menengah'" :class="clusterFilter === 'menengah' ? 'bg-amber-500 text-white shadow-xs' : 'text-slate-600'" class="px-3 py-1.5 rounded-lg transition">
                        Menengah ({{ $tierCounts['menengah'] }})
                    </button>
                    <button type="button" @click="clusterFilter = 'rendah'" :class="clusterFilter === 'rendah' ? 'bg-rose-500 text-white shadow-xs' : 'text-slate-600'" class="px-3 py-1.5 rounded-lg transition">
                        Rendah ({{ $tierCounts['rendah'] }})
                    </button>
                </div>

                <!-- Compare Button -->
                <button type="button" @click="openHeadToHead()" :disabled="selectedProducts.length < 2"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-xs"
                    :class="selectedProducts.length >= 2 ? 'bg-brand-600 text-white hover:bg-brand-700 cursor-pointer' : 'bg-slate-100 text-slate-400 cursor-not-allowed'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Bandingkan (<span x-text="selectedProducts.length"></span>)
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-700 uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="p-3 w-10 text-center">Pilih</th>
                        <th class="p-3 w-16">Peringkat</th>
                        <th class="p-3 w-20">Kode</th>
                        <th class="p-3">Nama Alternatif Produk</th>
                        <th class="p-3 text-right">C1 (Permintaan)</th>
                        <th class="p-3 text-right">C2 (Bahan)</th>
                        <th class="p-3 text-right">C3 (Mudah)</th>
                        <th class="p-3 text-right">C4 (Waktu)</th>
                        <th class="p-3 text-right">C5 (Margin)</th>
                        <th class="p-3 text-right">Skor SAW (Vi)</th>
                        <th class="p-3 text-center">Klaster Produksi</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($sawResults as $res)
                        @php
                            $pId = $res->product_id;
                            $pAssess = $assessments->get($pId);
                            $rawC1 = $pAssess?->firstWhere('criterion_id', $criteria[0]->id)?->raw_value ?? 0;
                            $rawC2 = $pAssess?->firstWhere('criterion_id', $criteria[1]->id)?->raw_value ?? 0;
                            $rawC3 = $pAssess?->firstWhere('criterion_id', $criteria[2]->id)?->raw_value ?? 0;
                            $rawC4 = $pAssess?->firstWhere('criterion_id', $criteria[3]->id)?->raw_value ?? 0;
                            $rawC5 = $pAssess?->firstWhere('criterion_id', $criteria[4]->id)?->raw_value ?? 0;
                        @endphp
                        <tr class="hover:bg-brand-100 transition cursor-pointer"
                            x-show="clusterFilter === 'all' || clusterFilter === '{{ $res->priority_tier }}'">
                            <td class="p-3 text-center" @click.stop>
                                <input type="checkbox" :value="{{ $res->product_id }}" x-model="selectedProducts"
                                    :disabled="selectedProducts.length >= 3 && !selectedProducts.includes({{ $res->product_id }})"
                                    class="rounded text-brand-600 focus:ring-brand-500">
                            </td>
                            <td class="p-3">
                                <span class="w-6 h-6 rounded-full inline-flex items-center justify-center font-bold text-xs {{ $res->rank <= 3 ? 'bg-amber-100 text-amber-800 font-black' : 'text-slate-600' }}">
                                    #{{ $res->rank }}
                                </span>
                            </td>
                            <td class="p-3 font-bold text-slate-600">{{ $res->product->code }}</td>
                            <td class="p-3 font-bold text-slate-900" @click="openProductDrilldown({{ $res->product_id }})">
                                <span class="hover:underline text-brand-700">{{ $res->product->name }}</span>
                            </td>
                            <td class="p-3 text-right font-mono">{{ number_format($rawC1, 0, ',', '.') }} unit</td>
                            <td class="p-3 text-right font-mono">{{ $rawC2 }}/5</td>
                            <td class="p-3 text-right font-mono">{{ $rawC3 }}/5</td>
                            <td class="p-3 text-right font-mono">{{ $rawC4 }} mnt</td>
                            <td class="p-3 text-right font-mono">Rp{{ number_format($rawC5, 0, ',', '.') }}</td>
                            <td class="p-3 text-right font-mono font-black text-slate-900 text-sm">
                                {{ $res->final_score }}
                            </td>
                            <td class="p-3 text-center">
                                @if($res->priority_tier === 'utama')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        Prioritas Utama
                                    </span>
                                @elseif($res->priority_tier === 'menengah')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-amber-100 text-amber-800 border border-amber-300">
                                        Prioritas Menengah
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-rose-100 text-rose-800 border border-rose-300">
                                        Prioritas Rendah
                                    </span>
                                @endif
                            </td>
                            <td class="p-3 text-center" @click.stop>
                                <button type="button" @click="openProductDrilldown({{ $res->product_id }})" class="p-1.5 rounded-lg text-brand-600 hover:bg-brand-100 font-bold text-xs transition inline-flex items-center gap-1">
                                    <span>Drill-down</span>
                                    &rarr;
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Centered Modal: Product Drilldown (Level 2) -->
    <div x-show="productModalOpen" x-cloak
         @keydown.escape.window="productModalOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="productModalOpen = false"></div>
        <section role="dialog" aria-modal="true" aria-labelledby="productDrilldownTitle"
                 class="relative z-10 flex max-h-[90vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
                <!-- Modal Header -->
                <div class="shrink-0 border-b border-slate-200 bg-slate-50 p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-lg text-xs font-black bg-brand-100 text-brand-800" x-text="drillProduct.code"></span>
                                <h3 id="productDrilldownTitle" class="text-xl font-extrabold text-slate-900" x-text="drillProduct.name"></h3>
                            </div>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold" :class="drillRanking.tier_badge" x-text="drillRanking.tier_label"></span>
                                <span class="text-xs font-bold text-slate-600">Peringkat #<span x-text="drillRanking.rank"></span></span>
                                <span class="text-xs font-medium text-slate-600">• Skor Vi: <strong class="text-slate-800 font-black" x-text="drillRanking.final_score"></strong></span>
                            </div>
                        </div>
                        <button type="button" aria-label="Tutup detail produk" @click="productModalOpen = false" class="p-2 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-200 text-lg leading-none">&times;</button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="min-h-0 flex-1 space-y-6 overflow-y-auto p-6">
                    <!-- Narrative Explanation Box -->
                    <div class="p-4 rounded-xl bg-gradient-to-r from-brand-50 to-amber-50 border border-brand-200 text-xs text-slate-800 leading-relaxed space-y-1">
                        <div class="font-extrabold text-brand-900 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Analisis Rekomendasi Keputusan Produksi
                        </div>
                        <p x-text="drillRanking.narrative" class="font-medium text-slate-700"></p>
                    </div>

                    <!-- Mini Sales Trend Chart for C1 Formation -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Rincian Penjualan Bulanan (Pembentuk C1)</h4>
                                <p class="text-[11px] font-medium text-slate-600">Berdasarkan data tabel rekap penjualan bulanan</p>
                            </div>
                            <span class="text-xs font-black text-brand-600" x-text="'Total: ' + drillMonthlySales.reduce((acc, i) => acc + i.units, 0) + ' unit'"></span>
                        </div>
                        <div id="drillSalesChart" class="h-44 w-full"></div>
                    </div>

                    <!-- Radar & Stacked Contribution Charts -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-2">Radar Kinerja Normalisasi</h4>
                            <div id="drillRadarChart" class="h-52 w-full"></div>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-2">Kontribusi Terbobot (wj × rij)</h4>
                            <div id="drillBarChart" class="h-52 w-full"></div>
                        </div>
                    </div>

                    <!-- Calculation Table Breakdown -->
                    <div>
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-2">Tabel Dekomposisi Perhitungan SAW</h4>
                        <div class="overflow-x-auto rounded-xl border border-slate-200">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-100 text-slate-700 font-bold uppercase text-[10px]">
                                    <tr>
                                        <th class="p-2">Kriteria</th>
                                        <th class="p-2 text-right">Nilai Mentah (xij)</th>
                                        <th class="p-2 text-right">Normalisasi (rij)</th>
                                        <th class="p-2 text-right">Bobot (wj)</th>
                                        <th class="p-2 text-right">Kontribusi</th>
                                        <th class="p-2 text-right">Porsi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="row in drillBreakdown" :key="row.criterion_id">
                                        <tr class="hover:bg-slate-50">
                                            <td class="p-2">
                                                <strong x-text="row.criterion_code" class="text-brand-600"></strong> - <span x-text="row.criterion_name"></span>
                                                <span class="block text-[10px] font-medium text-slate-600" x-text="row.attribute_type + ' • ' + row.unit_or_scale"></span>
                                            </td>
                                            <td class="p-2 text-right font-mono" x-text="row.raw_value"></td>
                                            <td class="p-2 text-right font-mono font-semibold" x-text="row.normalized_value"></td>
                                            <td class="p-2 text-right font-mono text-slate-500" x-text="row.weight"></td>
                                            <td class="p-2 text-right font-mono font-bold text-slate-900" x-text="row.weighted_contribution"></td>
                                            <td class="p-2 text-right font-mono text-brand-700 font-black" x-text="row.percentage_contribution + '%'"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex shrink-0 items-center justify-between border-t border-slate-200 bg-slate-50 p-4">
                    <span class="text-xs font-medium text-slate-600">Evaluasi Periode: <strong x-text="drillEvaluationPeriod"></strong></span>
                    <button type="button" @click="productModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs transition">
                        Tutup
                    </button>
                </div>
        </section>
    </div>

    <!-- Modal Criterion Drilldown -->
    <div x-show="criterionModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="criterionModalOpen = false"></div>
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-6 relative z-10 max-h-[85vh] flex flex-col space-y-4">
            <div class="flex items-start justify-between border-b border-slate-200 pb-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-md bg-brand-100 text-brand-800 text-xs font-black" x-text="selectedCriterion.code"></span>
                        <h3 class="text-base font-extrabold text-slate-900" x-text="selectedCriterion.name"></h3>
                    </div>
                    <p class="text-xs font-medium text-slate-600 mt-1">
                        Distribusi & peringkat 30 produk khusus pada kriteria ini (Bobot AHP: <strong x-text="(selectedCriterionWeight * 100).toFixed(1) + '%'"></strong>)
                    </p>
                </div>
                <button @click="criterionModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <div class="overflow-y-auto flex-1 border border-slate-200 rounded-xl">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-700 uppercase font-bold sticky top-0">
                        <tr>
                            <th class="p-2.5 w-12 text-center">Urutan</th>
                            <th class="p-2.5">Produk</th>
                            <th class="p-2.5 text-right">Nilai Mentah</th>
                            <th class="p-2.5 text-right">Nilai Normalisasi (rij)</th>
                            <th class="p-2.5 text-right">Skor Terbobot</th>
                            <th class="p-2.5 text-center">Peringkat Global</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        <template x-for="(item, idx) in criterionProducts" :key="item.product_id">
                            <tr class="hover:bg-slate-50">
                                <td class="p-2.5 text-center font-bold text-slate-600" x-text="'#' + (idx + 1)"></td>
                                <td class="p-2.5 font-bold text-slate-900" x-text="item.product_name + ' (' + item.product_code + ')'"></td>
                                <td class="p-2.5 text-right font-mono font-bold" x-text="item.raw_value"></td>
                                <td class="p-2.5 text-right font-mono" x-text="item.normalized_value"></td>
                                <td class="p-2.5 text-right font-mono font-black text-brand-600" x-text="item.weighted_value"></td>
                                <td class="p-2.5 text-center text-slate-600" x-text="'Rank #' + item.overall_rank"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div class="text-right">
                <button @click="criterionModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Head-to-Head Comparison -->
    <div x-show="comparisonModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="comparisonModalOpen = false"></div>
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 relative z-10 max-h-[90vh] flex flex-col space-y-4">
            <div class="flex items-start justify-between border-b border-slate-200 pb-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Perbandingan Produk Berdampingan (Head-to-Head)</h3>
                    <p class="text-xs font-medium text-slate-600 mt-0.5">Membandingkan <span x-text="selectedProducts.length"></span> produk terpilih untuk pertimbangan alokasi kapasitas produksi</p>
                </div>
                <button @click="comparisonModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <div class="overflow-y-auto flex-1 space-y-4">
                <div id="compareRadarChart" class="h-64 w-full"></div>

                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 uppercase font-bold">
                            <tr>
                                <th class="p-3">Metrik / Kriteria</th>
                                <template x-for="p in comparedProductsData" :key="p.product.id">
                                    <th class="p-3 text-center" :class="'bg-slate-100 font-extrabold'">
                                        <span x-text="p.product.name"></span>
                                        <span class="block text-[10px] text-slate-500" x-text="'(Rank #' + p.ranking.rank + ')'"></span>
                                    </th>
                                </template>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr>
                                <td class="p-3 font-bold text-slate-800">Skor Preferensi Vi</td>
                                <template x-for="p in comparedProductsData" :key="'vi_' + p.product.id">
                                    <td class="p-3 text-center font-mono font-black text-sm text-brand-600" x-text="p.ranking.final_score"></td>
                                </template>
                            </tr>
                            <tr>
                                <td class="p-3 font-bold text-slate-800">Klaster Prioritas</td>
                                <template x-for="p in comparedProductsData" :key="'tier_' + p.product.id">
                                    <td class="p-3 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase" :class="p.ranking.tier_badge" x-text="p.ranking.priority_tier"></span>
                                    </td>
                                </template>
                            </tr>
                            @foreach($criteria as $crit)
                                <tr>
                                    <td class="p-3">
                                        <strong class="text-brand-700">{{ $crit->code }}</strong> - {{ $crit->name }}
                                        <span class="block text-[10px] font-medium text-slate-600">{{ $crit->unit_or_scale }}</span>
                                    </td>
                                    <template x-for="p in comparedProductsData" :key="'crit_{{ $crit->id }}_' + p.product.id">
                                        <td class="p-3 text-center font-mono">
                                            <span class="font-bold text-slate-900" x-text="p.breakdown.find(b => b.criterion_id === {{ $crit->id }})?.raw_value"></span>
                                            <span class="text-[10px] text-slate-500 block" x-text="'rij: ' + p.breakdown.find(b => b.criterion_id === {{ $crit->id }})?.normalized_value"></span>
                                        </td>
                                    </template>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="text-right border-t border-slate-200 pt-3">
                <button @click="comparisonModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .dashboard-page [class*="border-2"] {
        border-width: 1.5px;
    }

    .dashboard-page [class*="border-2"][class*="border-brand-"] {
        border-color: #E4BDAA;
    }

    .dashboard-page [class*="border-2"][class*="border-amber-"] {
        border-color: #EAD9A7;
    }

    .dashboard-page [class*="border-2"][class*="border-emerald-"],
    .dashboard-page [class*="border-2"][class*="border-sky-"],
    .dashboard-page [class*="border-2"][class*="border-teal-"] {
        border-color: #C8D2BB;
    }

    .dashboard-page [class*="border-2"][class*="border-rose-"] {
        border-color: #E5B9AA;
    }

    .dashboard-page [class*="border-2"][class*="border-violet-"] {
        border-color: #D0C2B5;
    }

    .dashboard-page [class*="border-2"][class*="border-slate-"] {
        border-color: #D8CBBE;
    }

    .dashboard-page a[aria-label="Lihat produk yang dinilai"] {
        border-color: #82916F;
    }

    .dashboard-page .divide-y-2 > :not(:first-child) {
        border-top-width: 1px;
        border-color: #EAD9A7;
    }
</style>
@endpush

@push('scripts')
<script>
function dashboardHandler() {
    return {
        clusterFilter: 'all',
        selectedProducts: [],
        productModalOpen: false,
        criterionModalOpen: false,
        comparisonModalOpen: false,
        simulatorOpen: false,

        // Drill-down data holders
        drillProduct: {},
        drillRanking: {},
        drillBreakdown: [],
        drillMonthlySales: [],
        drillEvaluationPeriod: '',

        // Criterion Drilldown
        selectedCriterion: {},
        selectedCriterionWeight: 0,
        criterionProducts: [],

        // Comparison Data
        comparedProductsData: [],

        // Simulator Weights: initialize with current database weights in %
        simWeights: {
            @foreach($criteria as $c)
                {{ $c->id }}: {{ round(($weights[$c->id] ?? 0.2) * 100) }},
            @endforeach
        },
        simulatedRankings: [],

        get simTotalWeight() {
            let sum = 0;
            for (let k in this.simWeights) {
                sum += Number(this.simWeights[k] || 0);
            }
            return sum;
        },

        init() {
            this.initRankingChart();
            this.initAhpChart();
            this.initAdminSalesTrendChart();
            this.runSimulation();
        },

        initAdminSalesTrendChart() {
            const el = document.querySelector('#adminSalesTrendChart');
            const trend = @json($monthlyTrendChartData);
            if (!el || trend.length === 0) return;

            new ApexCharts(el, {
                series: [{ name: 'Unit terjual', data: trend.map(item => item.units) }],
                chart: { type: 'bar', height: 190, toolbar: { show: false }, fontFamily: 'Poppins' },
                colors: ['#C7653B'],
                plotOptions: { bar: { borderRadius: 4, columnWidth: '48%' } },
                dataLabels: { enabled: true, style: { fontSize: '10px' } },
                xaxis: { categories: trend.map(item => item.label), labels: { style: { fontSize: '10px' } } },
                yaxis: { labels: { style: { fontSize: '10px' } } },
                tooltip: { y: { formatter: value => `${value} unit` } }
            }).render();
        },

        // 1. Horizontal Bar Chart for 30 Products
        initRankingChart() {
            const categories = @json($chartCategories);
            const scores = @json($chartScores);
            const productIds = @json($chartProductIds);
            const tiers = @json($chartTiers);

            const colors = tiers.map(t => {
                if (t === 'utama') return '#687A52';
                if (t === 'menengah') return '#E5B45B';
                return '#C7653B';
            });

            const options = {
                series: [{
                    name: 'Skor Preferensi (Vi)',
                    data: scores
                }],
                chart: {
                    type: 'bar',
                    height: 650,
                    toolbar: { show: true },
                    fontFamily: 'Poppins',
                    events: {
                        dataPointSelection: (event, chartContext, config) => {
                            const pId = productIds[config.dataPointIndex];
                            if (pId) {
                                this.openProductDrilldown(pId);
                            }
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: true,
                        distributed: true,
                        barHeight: '75%',
                        dataLabels: { position: 'bottom' }
                    }
                },
                colors: colors,
                dataLabels: {
                    enabled: true,
                    textAnchor: 'start',
                    style: { colors: ['#3B2A22'], fontSize: '11px', fontFamily: 'Poppins' },
                    formatter: function (val, opt) {
                        return '#' + (opt.dataPointIndex + 1) + '  ' + opt.w.globals.labels[opt.dataPointIndex] + ': ' + val.toFixed(4);
                    },
                    offsetX: 5,
                },
                xaxis: {
                    categories: categories,
                    min: 0,
                    max: 1.0,
                    labels: {
                        style: { fontSize: '11px', fontFamily: 'Poppins' }
                    }
                },
                yaxis: {
                    labels: { show: false } // Hide left labels as they are embedded in bars
                },
                legend: { show: false },
                tooltip: {
                    theme: 'dark',
                    y: {
                        formatter: function (val, opt) {
                            const tier = tiers[opt.dataPointIndex];
                            return val.toFixed(6) + ' [' + tier.toUpperCase() + '] - Klik untuk Drill-Down';
                        }
                    }
                }
            };

            const chart = new ApexCharts(document.querySelector("#rankingChart"), options);
            chart.render();
        },

        // 2. AHP Weights Donut / Pie Chart
        initAhpChart() {
            const labels = @json($ahpChartLabels);
            const values = @json($ahpChartValues);
            const critIds = @json($ahpChartIds);

            const options = {
                series: values,
                labels: labels,
                chart: {
                    type: 'donut',
                    height: 250,
                    fontFamily: 'Poppins',
                    events: {
                        dataPointSelection: (event, chartContext, config) => {
                            const cId = critIds[config.dataPointIndex];
                            if (cId) {
                                this.openCriterionDrilldown(cId);
                            }
                        }
                    }
                },
                colors: ['#687A52', '#C7653B', '#FF9850', '#E5B45B', '#3B2A22'],
                legend: { position: 'bottom', fontSize: '11px', fontFamily: 'Poppins' },
                dataLabels: {
                    enabled: true,
                    formatter: function (val) {
                        return val.toFixed(1) + "%";
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val.toFixed(1) + "% (Klik untuk lihat 30 produk)";
                        }
                    }
                }
            };

            const chart = new ApexCharts(document.querySelector("#ahpChart"), options);
            chart.render();
        },

        // Open centered product drill-down modal
        async openProductDrilldown(productId) {
            try {
                const res = await fetch(`/api/drilldown/${productId}?run_id={{ $currentRun->id }}`);
                const data = await res.json();

                this.drillProduct = data.product;
                this.drillRanking = data.ranking;
                this.drillBreakdown = data.breakdown;
                this.drillMonthlySales = data.monthly_sales;
                this.drillEvaluationPeriod = data.evaluation_period;
                this.productModalOpen = true;

                this.$nextTick(() => {
                    this.renderDrillSalesChart(data.monthly_sales);
                    this.renderDrillRadarChart(data.radar_labels, data.radar_values);
                    this.renderDrillBarChart(data.breakdown);
                });
            } catch (err) {
                alert('Gagal memuat detail drill-down produk.');
            }
        },

        // Mini Monthly Sales Trend Chart
        renderDrillSalesChart(sales) {
            const el = document.querySelector("#drillSalesChart");
            el.innerHTML = '';
            const options = {
                series: [{
                    name: 'Unit Terjual',
                    data: sales.map(s => s.units)
                }],
                chart: { type: 'bar', height: 160, toolbar: { show: false }, fontFamily: 'Poppins' },
                colors: ['#E5B45B'],
                plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } },
                dataLabels: { enabled: true, style: { fontSize: '10px' } },
                xaxis: {
                    categories: sales.map(s => s.period),
                    labels: { style: { fontSize: '10px' } }
                },
                yaxis: { labels: { style: { fontSize: '10px' } } }
            };
            new ApexCharts(el, options).render();
        },

        // Radar Chart for Product Normalization
        renderDrillRadarChart(labels, values) {
            const el = document.querySelector("#drillRadarChart");
            el.innerHTML = '';
            const options = {
                series: [{ name: 'Skor Normalisasi (%)', data: values }],
                chart: { height: 190, type: 'radar', toolbar: { show: false }, fontFamily: 'Poppins' },
                colors: ['#FF9850'],
                xaxis: { categories: labels, labels: { style: { fontSize: '10px' } } },
                yaxis: { max: 100, min: 0, labels: { show: false } }
            };
            new ApexCharts(el, options).render();
        },

        // Stacked Contribution Chart for Product
        renderDrillBarChart(breakdown) {
            const el = document.querySelector("#drillBarChart");
            el.innerHTML = '';
            const options = {
                series: [{
                    name: 'Kontribusi Skor',
                    data: breakdown.map(b => b.weighted_contribution)
                }],
                chart: { height: 190, type: 'bar', toolbar: { show: false }, fontFamily: 'Poppins' },
                plotOptions: { bar: { borderRadius: 4, horizontal: true } },
                colors: ['#687A52'],
                xaxis: {
                    categories: breakdown.map(b => b.criterion_code),
                    labels: { style: { fontSize: '10px' } }
                },
                dataLabels: {
                    enabled: true,
                    formatter: val => val.toFixed(3),
                    style: { fontSize: '10px' }
                }
            };
            new ApexCharts(el, options).render();
        },

        // Criterion Drilldown Modal
        async openCriterionDrilldown(criterionId) {
            try {
                const res = await fetch(`/api/criterion-drilldown/${criterionId}?run_id={{ $currentRun->id }}`);
                const data = await res.json();
                this.selectedCriterion = data.criterion;
                this.selectedCriterionWeight = data.weight;
                this.criterionProducts = data.products;
                this.criterionModalOpen = true;
            } catch (err) {
                alert('Gagal memuat data kriteria.');
            }
        },

        // Head-to-Head Comparison
        async openHeadToHead() {
            if (this.selectedProducts.length < 2) return;
            try {
                const list = [];
                for (let pId of this.selectedProducts) {
                    const res = await fetch(`/api/drilldown/${pId}?run_id={{ $currentRun->id }}`);
                    list.push(await res.json());
                }
                this.comparedProductsData = list;
                this.comparisonModalOpen = true;

                this.$nextTick(() => {
                    const el = document.querySelector("#compareRadarChart");
                    el.innerHTML = '';
                    const series = list.map(item => ({
                        name: item.product.name,
                        data: item.radar_values
                    }));
                    const options = {
                        series: series,
                        chart: { height: 250, type: 'radar', toolbar: { show: false }, fontFamily: 'Poppins' },
                        xaxis: { categories: list[0].radar_labels },
                        yaxis: { max: 100, min: 0 }
                    };
                    new ApexCharts(el, options).render();
                });
            } catch (err) {
                alert('Gagal memuat data perbandingan.');
            }
        },

        // What-If Simulator logic
        handleWeightInput(activeCritId) {
            // Auto balance: when one slider moves, adjust other sliders proportionally
            this.runSimulation();
        },

        resetSimulatorWeights() {
            this.simWeights = {
                @foreach($criteria as $c)
                    {{ $c->id }}: {{ round(($weights[$c->id] ?? 0.2) * 100) }},
                @endforeach
            };
            this.runSimulation();
        },

        async runSimulation() {
            try {
                const res = await fetch('{{ route("api.simulate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        run_id: {{ $currentRun->id }},
                        weights: this.simWeights
                    })
                });
                const data = await res.json();
                if (data.status === 'success') {
                    this.simulatedRankings = data.rankings;
                }
            } catch (e) {
                console.error(e);
            }
        }
    };
}
</script>
@endpush

