<section class="space-y-3 rounded-2xl border-2 border-violet-400 bg-violet-100 p-5 shadow-sm">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-sm font-extrabold text-slate-900">Skenario Simulasi Tersimpan</h2>
            <p class="mt-1 text-[11px] font-medium text-slate-700">Skenario dapat diterapkan ke matriks AHP dengan skala Saaty terdekat; bobot dan CR akan dihitung ulang.</p>
        </div>
        <a href="{{ route('history.index', ['type' => 'calculations']) }}" class="rounded-lg border-2 border-violet-700 bg-violet-700 px-3 py-2 text-[10px] font-extrabold text-white hover:bg-violet-800">Riwayat perhitungan</a>
    </div>

    @if($scenarios->isEmpty())
        <div class="rounded-xl border-2 border-violet-300 bg-white p-4 text-xs font-semibold text-slate-700">
            Belum ada skenario tersimpan untuk periode ini. Buka simulator untuk menyimpan bobot dan hasil peringkat.
        </div>
    @else
        <div class="grid grid-cols-1 gap-3 xl:grid-cols-2">
            @foreach($scenarios as $scenario)
                @php
                    $canApplyScenario = collect($scenario->weights)->every(fn($weight) => (float) $weight > 0);
                @endphp
                <article class="space-y-3 rounded-xl border-2 border-violet-400 bg-white p-4">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-xs font-extrabold text-slate-900">{{ $scenario->title }}</h3>
                            <p class="mt-1 text-[10px] font-semibold text-slate-600">
                                {{ $scenario->user?->name ?? 'Sistem' }} · {{ $scenario->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        <form action="{{ route('simulations.scenarios.apply', $scenario->id) }}" method="POST" onsubmit="return confirm('Terapkan skenario ke matriks perbandingan AHP periode ini? Bobot utama dan hasil SAW akan dihitung ulang.')">
                            @csrf
                            <button type="submit" @disabled(!$canApplyScenario)
                                    class="rounded-lg border-2 border-emerald-800 bg-emerald-700 px-3 py-2 text-[10px] font-extrabold text-white transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:border-slate-400 disabled:bg-slate-300 disabled:text-slate-700">
                                Terapkan ke bobot utama
                            </button>
                        </form>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($criteria as $criterion)
                            <span class="rounded-lg border-2 border-violet-300 bg-violet-100 px-2 py-1 text-[10px] font-bold text-violet-950">
                                {{ $criterion->code }}: {{ number_format(($scenario->weights[$criterion->id] ?? 0) * 100, 1) }}%
                            </span>
                        @endforeach
                    </div>
                    @unless($canApplyScenario)
                        <p class="text-[10px] font-semibold text-rose-800">Skenario dengan bobot nol tidak bisa diterapkan ke perbandingan AHP.</p>
                    @endunless
                    @if($scenario->top_rankings)
                        <p class="text-[10px] font-semibold text-slate-700">
                            Peringkat teratas: {{ collect($scenario->top_rankings)->take(3)->map(fn($item) => "#{$item['rank']} {$item['product_name']}")->implode(' · ') }}
                        </p>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
