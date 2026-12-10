@extends('layouts.app')

@section('title', 'Riwayat Sistem - Camilan Jimerto')

@section('content')
<div class="space-y-5">
    <header class="rounded-2xl border-2 border-brand-300 bg-brand-100 p-5 shadow-sm">
        <p class="text-xs font-extrabold uppercase tracking-wider text-brand-800">Pusat Riwayat</p>
        <h1 class="mt-1 text-xl font-extrabold text-slate-900">Riwayat Aktivitas &amp; Perhitungan</h1>
        <p class="mt-1 text-xs text-slate-700">Catatan impor, perubahan data, penilaian, bobot AHP, dan periode evaluasi.</p>
    </header>

    <section class="space-y-4 rounded-2xl border-2 border-sky-300 bg-sky-50 p-5 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Aktivitas Terekam</h2>
                <p class="mt-1 text-xs text-slate-600">Riwayat baru dicatat otomatis saat perubahan berhasil disimpan.</p>
            </div>
            <nav aria-label="Filter riwayat" class="flex flex-wrap gap-2 text-xs font-bold">
                @foreach(['all' => 'Semua', 'imports' => 'Impor CSV', 'calculations' => 'Perhitungan', 'changes' => 'Perubahan Data'] as $filter => $label)
                    <a href="{{ route('history.index', ['type' => $filter]) }}"
                       @class([
                           'rounded-lg border-2 px-3 py-2 transition',
                           'border-brand-700 bg-brand-700 text-white' => $type === $filter,
                           'border-slate-300 bg-white text-slate-700 hover:border-brand-500 hover:bg-brand-100' => $type !== $filter,
                       ])>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="overflow-x-auto rounded-xl border-2 border-sky-300 bg-white">
            <table class="w-full text-left text-xs">
                <thead class="border-b-2 border-sky-300 bg-sky-100 text-slate-800">
                    <tr>
                        <th class="p-3">Waktu</th>
                        <th class="p-3">Aktivitas</th>
                        <th class="p-3">Detail</th>
                        <th class="p-3">Pengguna</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($activities as $activity)
                        <tr class="hover:bg-sky-50">
                            <td class="whitespace-nowrap p-3 text-slate-600">{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-3">
                                <span class="inline-flex rounded-lg border-2 border-brand-300 bg-brand-100 px-2 py-1 font-bold text-brand-800">
                                    {{ str($activity->event_type)->replace('_', ' ')->title() }}
                                </span>
                            </td>
                            <td class="min-w-[220px] p-3 font-semibold text-slate-800">
                                {{ $activity->description }}
                                @if($activity->metadata)
                                    <div class="mt-1 text-[10px] font-medium text-slate-500">
                                        @foreach($activity->metadata as $key => $value)
                                            <span class="mr-2">{{ str($key)->replace('_', ' ')->title() }}: {{ is_bool($value) ? ($value ? 'Ya' : 'Tidak') : (is_array($value) ? implode(', ', $value) : $value) }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap p-3 text-slate-600">{{ $activity->user?->name ?? 'Sistem' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-slate-600">
                                Belum ada riwayat untuk kategori ini. Aktivitas baru akan tercatat setelah perubahan berhasil disimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $activities->links() }}</div>
    </section>

    <section class="space-y-3 rounded-2xl border-2 border-amber-300 bg-amber-50 p-5 shadow-sm">
        <div>
            <h2 class="text-sm font-extrabold text-slate-900">Log Periode Perhitungan</h2>
            <p class="mt-1 text-xs text-slate-600">Daftar periode evaluasi yang dibuat dan status aktifnya.</p>
        </div>
        <div class="overflow-x-auto rounded-xl border-2 border-amber-300 bg-white">
            <table class="w-full text-left text-xs">
                <thead class="border-b-2 border-amber-300 bg-amber-100 text-slate-800">
                    <tr>
                        <th class="p-3">Periode</th>
                        <th class="p-3">Rentang</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Dibuat oleh</th>
                        <th class="p-3">Waktu dibuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($runs as $run)
                        <tr class="hover:bg-amber-50">
                            <td class="p-3 font-bold text-slate-900">{{ $run->title }}</td>
                            <td class="whitespace-nowrap p-3 font-mono text-slate-700">{{ $run->start_period }} s.d. {{ $run->end_period }}</td>
                            <td class="p-3">
                                <span class="rounded-lg border-2 {{ $run->is_active_dashboard ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-slate-300 bg-slate-200 text-slate-800' }} px-2 py-1 font-bold">
                                    {{ $run->is_active_dashboard ? 'Aktif' : 'Riwayat' }}
                                </span>
                            </td>
                            <td class="p-3 text-slate-700">{{ $run->user?->name ?? 'Sistem' }}</td>
                            <td class="whitespace-nowrap p-3 text-slate-600">{{ $run->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-slate-600">Belum ada periode perhitungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
