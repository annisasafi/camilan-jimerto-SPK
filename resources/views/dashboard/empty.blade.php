@extends('layouts.app')

@section('title', 'Dashboard SPK - Belum Ada Data')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-600">Dashboard</div>
            <h1 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">Prioritas Produksi Camilan Jimerto</h1>
            <p class="mt-1 text-xs text-slate-500">Ringkasan analisis produksi menggunakan metode AHP dan SAW.</p>
        </div>
        <a href="{{ route('runs.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-brand-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Periode Evaluasi
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Status Dashboard</div>
            <div class="mt-2 flex items-center gap-2">
                <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                <span class="text-sm font-extrabold text-slate-900">Menunggu evaluasi</span>
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Metode Analisis</div>
            <div class="mt-2 text-sm font-extrabold text-slate-900">AHP <span class="font-medium text-slate-400">+</span> SAW</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Alternatif Produk</div>
            <div class="mt-2 text-sm font-extrabold text-slate-900">30 produk</div>
        </div>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mx-auto max-w-xl py-6 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-amber-100 text-2xl font-extrabold text-amber-700">!</div>
            <h2 class="mt-4 text-lg font-extrabold text-slate-900">Belum Ada Periode Evaluasi</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                Buat periode evaluasi untuk mulai menghitung bobot AHP, peringkat produk, dan rekomendasi prioritas produksi.
            </p>
            <a href="{{ route('runs.index') }}" class="mt-5 inline-flex items-center rounded-lg border border-brand-200 bg-brand-50 px-4 py-2 text-xs font-bold text-brand-700 transition hover:bg-brand-100">
                Kelola Periode Evaluasi <span class="ml-2" aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>
</div>
@endsection
