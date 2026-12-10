@extends('layouts.app')

@section('title', 'Bobot Kriteria AHP - Camilan Jimerto')

@section('content')
<div class="space-y-5">
    <header class="flex flex-col gap-4 rounded-2xl border-2 border-brand-400 bg-brand-100 p-5 shadow-xs sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-wider text-brand-600">Pemilik · Langkah 1 dari 2</p>
            <h1 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">Bobot Kriteria (AHP)</h1>
            <p class="mt-1 text-xs text-slate-500">Bandingkan kepentingan kriteria. Sistem menghitung bobot dan memeriksa konsistensi penilaian.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('ahp.index', ['run_id' => $run->id]) }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-50">Atur ulang</a>
            <span class="rounded-lg bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-800">{{ $run->title }}</span>
        </div>
    </header>

    <form action="{{ route('ahp.update', $run->id) }}" method="POST" class="space-y-5" x-data='ahpMatrix(@json($pairState))'>
        @csrf
        <section class="rounded-2xl border-2 border-amber-400 bg-amber-100 p-5 shadow-xs">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Matriks Perbandingan Berpasangan</h2>
                    <p class="mt-1 text-xs text-slate-500">Pilih arah yang lebih penting dan skala 1–9. Nilai di bawah diagonal dihitung sebagai nilai kebalikannya.</p>
                </div>
                <button type="submit" class="rounded-xl bg-brand-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
                    Simpan &amp; Terapkan
                </button>
            </div>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full min-w-[880px] border-collapse text-center">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="w-44 border-b border-r border-slate-200 p-3 text-left text-[10px] font-bold uppercase tracking-wide text-slate-500">Kriteria</th>
                            @foreach($criteria as $criterion)
                                <th class="min-w-[132px] border-b border-slate-200 p-3 text-[10px] font-bold text-slate-700">
                                    <span class="block text-brand-700">{{ $criterion->code }}</span>
                                    <span class="mt-1 block leading-tight">{{ $criterion->name }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($criteria as $rowIndex => $rowCriterion)
                            <tr>
                                <th class="border-r border-slate-200 bg-slate-100 p-3 text-left">
                                    <span class="block text-[10px] font-black text-brand-700">{{ $rowCriterion->code }}</span>
                                    <span class="mt-0.5 block text-[11px] font-bold leading-tight text-slate-800">{{ $rowCriterion->name }}</span>
                                </th>
                                @foreach($criteria as $columnIndex => $columnCriterion)
                                    @if($rowIndex === $columnIndex)
                                        <td class="bg-slate-50 p-3">
                                            <span class="inline-flex h-9 w-12 items-center justify-center rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-500">1</span>
                                        </td>
                                    @elseif($rowIndex < $columnIndex)
                                        @php
                                            $pair = $pairMap->get($rowCriterion->id . '_' . $columnCriterion->id);
                                        @endphp
                                        @if($pair)
                                            <td class="p-2">
                                                <input type="hidden" name="pairs[{{ $pair['index'] }}][c1_id]" value="{{ $rowCriterion->id }}">
                                                <input type="hidden" name="pairs[{{ $pair['index'] }}][c2_id]" value="{{ $columnCriterion->id }}">
                                                <input type="hidden" name="pairs[{{ $pair['index'] }}][direction]" :value="pairs[{{ $pair['index'] }}].direction">
                                                <input type="hidden" name="pairs[{{ $pair['index'] }}][scale]" :value="pairs[{{ $pair['index'] }}].scale">
                                                <div class="flex items-center justify-center gap-1">
                                                    <button type="button" @click="setDirection({{ $pair['index'] }}, 'left')" :aria-pressed="pairs[{{ $pair['index'] }}].direction === 'left'" aria-label="Utamakan {{ $rowCriterion->name }}" class="h-8 w-7 rounded-md border text-xs font-bold transition focus:outline-none focus:ring-2 focus:ring-brand-400" :class="pairs[{{ $pair['index'] }}].direction === 'left' ? 'border-brand-500 bg-brand-100 text-brand-800' : 'border-slate-200 bg-white text-slate-400 hover:bg-slate-50'">&larr;</button>
                                                    <select :value="pairs[{{ $pair['index'] }}].scale" @change="setScale({{ $pair['index'] }}, $event.target.value)" aria-label="Skala kepentingan {{ $rowCriterion->name }} dan {{ $columnCriterion->name }}" class="w-[66px] rounded-md border border-slate-200 bg-white px-1 py-2 text-center text-xs font-bold text-slate-700 outline-none focus:ring-2 focus:ring-brand-400">
                                                        @for($scale = 1; $scale <= 9; $scale++)
                                                            <option value="{{ $scale }}">{{ $scale }}</option>
                                                        @endfor
                                                    </select>
                                                    <button type="button" @click="setDirection({{ $pair['index'] }}, 'right')" :aria-pressed="pairs[{{ $pair['index'] }}].direction === 'right'" aria-label="Utamakan {{ $columnCriterion->name }}" class="h-8 w-7 rounded-md border text-xs font-bold transition focus:outline-none focus:ring-2 focus:ring-amber-400" :class="pairs[{{ $pair['index'] }}].direction === 'right' ? 'border-amber-500 bg-amber-100 text-amber-800' : 'border-slate-200 bg-white text-slate-400 hover:bg-slate-50'">&rarr;</button>
                                                </div>
                                                <div class="mt-1 text-[9px] font-medium text-slate-500" x-text="pairs[{{ $pair['index'] }}].direction === 'equal' ? 'Sama penting' : (pairs[{{ $pair['index'] }}].direction === 'left' ? 'Baris lebih penting' : 'Kolom lebih penting')"></div>
                                            </td>
                                        @else
                                            <td class="p-3 text-slate-300">&mdash;</td>
                                        @endif
                                    @else
                                        @php
                                            $pair = $pairMap->get($columnCriterion->id . '_' . $rowCriterion->id);
                                        @endphp
                                        @if($pair)
                                            <td class="bg-slate-100 p-3 text-xs font-semibold text-slate-700" x-text="reciprocal({{ $pair['index'] }})"></td>
                                        @else
                                            <td class="p-3 text-slate-300">&mdash;</td>
                                        @endif
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-[11px] text-slate-500">Panah menunjukkan kriteria yang lebih diutamakan; nilai 1 berarti keduanya sama penting.</p>
                <button type="submit" class="rounded-xl bg-brand-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:bg-brand-700">Simpan &amp; Hitung Bobot</button>
            </div>
        </section>
    </form>

    <section class="rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 p-4 text-xs text-amber-950">
        <h2 class="font-extrabold">Panduan Skala Saaty (1–9)</h2>
        <div class="mt-3 grid grid-cols-2 gap-2 text-[10px] sm:grid-cols-5">
            <div class="rounded-lg border-2 border-amber-300 bg-amber-100 p-2"><strong>1</strong> · Sama penting</div>
            <div class="rounded-lg border-2 border-amber-300 bg-amber-100 p-2"><strong>3</strong> · Sedikit lebih penting</div>
            <div class="rounded-lg border-2 border-amber-300 bg-amber-100 p-2"><strong>5</strong> · Lebih penting</div>
            <div class="rounded-lg border-2 border-amber-300 bg-amber-100 p-2"><strong>7</strong> · Sangat penting</div>
            <div class="rounded-lg border-2 border-amber-300 bg-amber-100 p-2"><strong>9</strong> · Mutlak lebih penting</div>
        </div>
        <p class="mt-2 text-[10px] text-amber-900">Nilai 2, 4, 6, dan 8 adalah nilai antara.</p>
    </section>

    @php
        $consistencyRatio = (float) ($run->consistency_ratio ?? 0);
        $consistencyProgress = min(max(($consistencyRatio / 0.1) * 100, 0), 100);
    @endphp
    <section class="rounded-2xl border-2 border-emerald-400 bg-emerald-100 p-5 shadow-xs">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Konsistensi Penilaian</h2>
                <p class="mt-1 text-xs text-slate-500">Consistency Ratio (CR) sebaiknya ≤ 0,10.</p>
            </div>
            @if($run->is_consistent)
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-bold text-emerald-800">Konsisten</span>
            @else
                <span class="rounded-full bg-rose-100 px-3 py-1 text-[10px] font-bold text-rose-800">Perlu ditinjau</span>
            @endif
        </div>
        <div class="mt-4 flex items-baseline gap-2">
            <span class="text-3xl font-black {{ $run->is_consistent ? 'text-slate-900' : 'text-rose-700' }}">{{ number_format($consistencyRatio, 3, ',', '.') }}</span>
            <span class="text-xs text-slate-500">CR</span>
        </div>
        <div class="mt-2">
            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $run->is_consistent ? 'bg-emerald-500' : 'bg-rose-500' }}" style="width: {{ $consistencyProgress }}%"></div>
            </div>
            <div class="mt-1 flex justify-between text-[10px] text-slate-400"><span>0</span><span>Batas 0,10</span></div>
        </div>
        <div class="mt-3 grid grid-cols-2 gap-3">
            <div class="rounded-xl bg-slate-50 p-3">
                <span class="block text-[10px] text-slate-500">Lambda Maks</span>
                <strong class="mt-1 block text-sm text-slate-800">{{ number_format((float) $run->lambda_max, 3, ',', '.') }}</strong>
            </div>
            <div class="rounded-xl bg-slate-50 p-3">
                <span class="block text-[10px] text-slate-500">Consistency Index (CI)</span>
                <strong class="mt-1 block text-sm text-slate-800">{{ number_format((float) $run->consistency_index, 3, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border-2 border-sky-400 bg-sky-100 p-5 shadow-xs">
        <div class="mb-4">
            <h2 class="text-sm font-extrabold text-slate-900">Bobot Hasil</h2>
            <p class="mt-1 text-xs text-slate-500">Bobot ini digunakan untuk menghitung peringkat SAW.</p>
        </div>
        <div class="space-y-4">
            @foreach($weights as $weight)
                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-3 text-xs">
                        <span class="font-semibold text-slate-700"><strong class="mr-1 text-brand-700">{{ $weight->criterion->code }}</strong>{{ $weight->criterion->name }}</span>
                        <strong class="shrink-0 text-slate-900">{{ number_format($weight->weight * 100, 1, ',', '.') }}%</strong>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-brand-500" style="width: {{ min($weight->weight * 100, 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4 flex justify-between border-t border-slate-100 pt-3 text-xs">
            <span class="font-semibold text-slate-500">Total bobot</span>
            <strong class="text-emerald-700">{{ number_format($weights->sum('weight') * 100, 1, ',', '.') }}%</strong>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
function ahpMatrix(initialPairs) {
    return {
        pairs: initialPairs,

        setDirection(index, direction) {
            this.pairs[index].direction = direction;
            if (this.pairs[index].scale < 2) this.pairs[index].scale = 2;
        },

        setScale(index, value) {
            const scale = Number(value);
            this.pairs[index].scale = scale;
            if (scale === 1) {
                this.pairs[index].direction = 'equal';
            } else if (this.pairs[index].direction === 'equal') {
                this.pairs[index].direction = 'left';
            }
        },

        reciprocal(index) {
            const pair = this.pairs[index];
            if (pair.direction === 'equal' || Number(pair.scale) === 1) return '1';
            return pair.direction === 'left' ? `1/${pair.scale}` : String(pair.scale);
        },
    };
}
</script>
@endpush
