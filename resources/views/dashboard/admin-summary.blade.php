<section class="space-y-4">
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
        <article class="rounded-xl border-2 border-emerald-300 bg-emerald-100 p-4 xl:col-span-1">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-extrabold text-emerald-950">Kelengkapan Data</h2>
                <span class="rounded-lg border-2 border-emerald-600 bg-emerald-200 px-2 py-1 text-xs font-black text-emerald-950">{{ $adminOverview['checklist_percent'] }}%</span>
            </div>
            <div class="mt-3 space-y-3">
                @foreach($adminOverview['checklist'] as $item)
                    <div class="flex items-start gap-2">
                        <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full {{ $item['complete'] ? 'bg-emerald-800 text-white' : 'bg-rose-700 text-white' }}">
                            {{ $item['complete'] ? '✓' : '!' }}
                        </span>
                        <span>
                            <span class="block text-[11px] font-bold text-emerald-950">{{ $item['label'] }}</span>
                            <span class="block text-[10px] font-medium text-emerald-900">{{ $item['detail'] }}</span>
                        </span>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="rounded-xl border-2 border-brand-400 bg-brand-100 p-4 xl:col-span-2">
            <div class="mb-2 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Tren Penjualan Bulanan</h2>
                    <p class="text-[10px] text-slate-700">Total unit berdasarkan rekap bulanan terbaru</p>
                </div>
                <a href="{{ route('sales-recaps.index') }}" class="rounded-lg border-2 border-brand-700 bg-brand-700 px-3 py-1.5 text-[10px] font-extrabold text-white hover:bg-brand-800">Kelola rekap</a>
            </div>
            @if($adminOverview['monthly_trend']->isNotEmpty())
                <div id="adminSalesTrendChart" class="min-h-[180px]"></div>
            @else
                <div class="flex min-h-[180px] items-center justify-center rounded-xl border-2 border-brand-300 bg-white text-xs font-semibold text-slate-700">
                    Belum ada rekap penjualan bulanan.
                </div>
            @endif
        </article>
    </div>

    <article class="rounded-xl border-2 border-amber-400 bg-amber-100 p-4">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-amber-950">Aktivitas Terbaru</h2>
                <p class="mt-0.5 text-[10px] text-amber-900">Perubahan penting pada sistem</p>
            </div>
            <div class="flex flex-wrap items-center justify-end gap-2">
                <span class="text-[10px] font-semibold text-amber-950">Impor terakhir: {{ $adminOverview['latest_import_label'] }}</span>
                <a href="{{ route('history.index', ['type' => 'imports']) }}" class="rounded-lg border-2 border-violet-700 bg-violet-700 px-3 py-1.5 text-[10px] font-extrabold text-white hover:bg-violet-800">Riwayat impor</a>
                <a href="{{ route('history.index') }}" class="rounded-lg border-2 border-amber-700 bg-amber-700 px-3 py-1.5 text-[10px] font-extrabold text-white hover:bg-amber-800">Semua riwayat</a>
            </div>
        </div>
        <div class="divide-y-2 divide-amber-300">
            @forelse($adminOverview['recent_activities'] as $activity)
                <div class="flex flex-col gap-1 py-2 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-[11px] font-bold text-amber-950">{{ $activity->description }}</span>
                    <span class="whitespace-nowrap text-[10px] font-semibold text-amber-900">{{ $activity->user?->name ?? 'Sistem' }} · {{ $activity->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="py-3 text-xs font-medium text-amber-900">Belum ada aktivitas. Aktivitas baru akan tercatat setelah perubahan berhasil disimpan.</p>
            @endforelse
        </div>
    </article>

    <nav aria-label="Jalan pintas admin" class="flex flex-wrap gap-2">
        <a href="{{ route('sales-recaps.index', ['import' => 1]) }}" class="rounded-lg border-2 border-brand-700 bg-brand-700 px-3 py-2 text-[10px] font-extrabold text-white hover:bg-brand-800">Import CSV</a>
        <a href="{{ route('sales-recaps.index') }}" class="rounded-lg border-2 border-emerald-700 bg-emerald-700 px-3 py-2 text-[10px] font-extrabold text-white hover:bg-emerald-800">Rekap Penjualan</a>
        <a href="{{ route('assessments.index') }}" class="rounded-lg border-2 border-sky-700 bg-sky-700 px-3 py-2 text-[10px] font-extrabold text-white hover:bg-sky-800">Penilaian Operasional</a>
        <a href="{{ route('runs.index') }}" class="rounded-lg border-2 border-violet-700 bg-violet-700 px-3 py-2 text-[10px] font-extrabold text-white hover:bg-violet-800">Periode Evaluasi</a>
        <a href="{{ route('products.index') }}" class="rounded-lg border-2 border-amber-700 bg-amber-700 px-3 py-2 text-[10px] font-extrabold text-white hover:bg-amber-800">Data Produk</a>
    </nav>
</section>
