@extends('layouts.app')

@section('title', 'Rekap Penjualan Bulanan - Camilan Jimerto')

@section('content')
<div class="space-y-6" x-data="salesRecapImportWizard({{ request()->boolean('import') ? 'true' : 'false' }})">

    <!-- Header & Period Filter -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-brand-100 p-5 rounded-2xl border-2 border-brand-400 shadow-xs">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Kelola Rekap Penjualan Bulanan</h1>
            <p class="text-xs text-slate-500 mt-1">
                Input dan perbarui data volume pesanan / unit terjual untuk seluruh 30 produk dalam satu tampilan matriks cepat.
            </p>
        </div>

        <!-- Period Selector -->
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('sales-recaps.index') }}" class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-500 uppercase">Tahun:</label>
                <select name="year" onchange="this.form.submit()" class="text-xs font-semibold bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-slate-800 focus:ring-2 focus:ring-brand-500 outline-none">
                    <option value="2026" {{ $year == 2026 ? 'selected' : '' }}>2026</option>
                    <option value="2025" {{ $year == 2025 ? 'selected' : '' }}>2025</option>
                </select>

                <label class="text-xs font-bold text-slate-500 uppercase ml-2">Bulan:</label>
                <select name="month" onchange="this.form.submit()" class="text-xs font-semibold bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-slate-800 focus:ring-2 focus:ring-brand-500 outline-none">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ sprintf('%02d - %s', $m, date('F', mktime(0, 0, 0, $m, 10))) }}
                        </option>
                    @endfor
                </select>
            </form>

            <a href="{{ route('sales-recaps.template', ['year' => $year, 'month' => $month]) }}" title="Unduh Template CSV Siap Isi" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 shadow-2xs transition">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Template CSV
            </a>

            <button type="button" @click="openImportModal()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-brand-50 border border-brand-200 hover:bg-brand-100 text-brand-800 transition">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Import CSV
            </button>
        </div>
    </div>

    <!-- Monthly Summary Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-sky-100 p-4 rounded-xl border-2 border-sky-400 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Periode Aktif Input</div>
            <div class="text-lg font-black text-slate-900 mt-1">
                {{ sprintf('%04d-%02d (%s)', $year, $month, date('F Y', mktime(0, 0, 0, $month, 10, $year))) }}
            </div>
        </div>
        <div class="bg-emerald-100 p-4 rounded-xl border-2 border-emerald-400 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Unit Terjual Bulan Ini</div>
            <div class="text-lg font-black text-brand-600 mt-1">
                {{ number_format($totalUnitsMonth, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">unit</span>
            </div>
        </div>
        <div class="bg-amber-100 p-4 rounded-xl border-2 border-amber-400 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Estimasi Total Omzet</div>
            <div class="text-lg font-black text-emerald-600 mt-1">
                Rp {{ number_format($totalRevenueMonth, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <section class="space-y-3 rounded-xl border-2 border-violet-400 bg-violet-100 p-4 shadow-xs">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Riwayat Import CSV</h2>
                <p class="mt-1 text-[11px] font-medium text-slate-700">Lima impor terakhir yang berhasil diproses.</p>
            </div>
            <a href="{{ route('history.index', ['type' => 'imports']) }}" class="rounded-lg border-2 border-violet-700 bg-violet-700 px-3 py-2 text-[10px] font-extrabold text-white hover:bg-violet-800">Semua riwayat</a>
        </div>
        <div class="overflow-x-auto rounded-xl border-2 border-violet-300 bg-white">
            <table class="w-full text-left text-xs">
                <thead class="border-b-2 border-violet-300 bg-violet-200 text-slate-800">
                    <tr>
                        <th class="p-3">Waktu</th>
                        <th class="p-3">Hasil</th>
                        <th class="p-3">Periode data</th>
                        <th class="p-3">Diimpor oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($importHistory as $import)
                        <tr class="hover:bg-violet-50">
                            <td class="whitespace-nowrap p-3 text-slate-700">{{ $import->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-3 font-bold text-slate-900">{{ $import->metadata['imported_rows'] ?? '—' }} baris berhasil</td>
                            <td class="p-3 font-mono text-slate-700">{{ implode(', ', $import->metadata['periods'] ?? []) ?: '—' }}</td>
                            <td class="p-3 text-slate-700">{{ $import->user?->name ?? 'Sistem' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-5 text-center font-medium text-slate-600">Belum ada impor CSV yang berhasil.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Sales Matrix Form -->
    <form action="{{ route('sales-recaps.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="year" value="{{ $year }}">
        <input type="hidden" name="month" value="{{ $month }}">

        <div class="bg-brand-100 p-5 rounded-2xl border-2 border-brand-400 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Matriks Input Penjualan 30 Produk</h2>
                    <p class="text-xs text-slate-500">Edit unit terjual dan catatan langsung pada tabel di bawah ini.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" name="action" value="save_only" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                        Simpan Saja
                    </button>
                    <button type="submit" name="action" value="save_and_sync" class="px-4 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-brand-600 to-amber-600 hover:from-brand-700 hover:to-amber-700 text-white shadow-md transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Simpan & Perbarui Dashboard
                    </button>
                </div>
            </div>

            <!-- Table Matrix -->
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-700 uppercase font-bold border-b border-slate-200">
                        <tr>
                            <th class="p-3 w-16">Kode</th>
                            <th class="p-3 w-64">Nama Produk Alternatif</th>
                            <th class="p-3 w-48 text-right">Jumlah Unit Terjual (C1)</th>
                            <th class="p-3 w-48 text-right">Total Pendapatan / Omzet (Rp)</th>
                            <th class="p-3">Catatan / Status Rekap</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($products as $idx => $prod)
                            @php
                                $recap = $recaps->get($prod->id);
                                $units = old("items.{$idx}.total_units_sold", $recap?->total_units_sold ?? 0);
                                $rev = old("items.{$idx}.total_revenue", $recap?->total_revenue ?? 0);
                                $notes = old("items.{$idx}.notes", $recap?->notes ?? '');
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-3 font-bold text-slate-500">
                                    <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $prod->id }}">
                                    {{ $prod->code }}
                                </td>
                                <td class="p-3 font-bold text-slate-900">
                                    {{ $prod->name }}
                                </td>
                                <td class="p-3 text-right">
                                    <input type="number" min="0" step="1" name="items[{{ $idx }}][total_units_sold]" value="{{ $units }}" required
                                        class="w-36 text-right px-3 py-1.5 rounded-lg border border-slate-300 font-mono font-bold text-slate-900 focus:ring-2 focus:ring-brand-500 outline-none">
                                </td>
                                <td class="p-3 text-right">
                                    <input type="number" min="0" step="1000" name="items[{{ $idx }}][total_revenue]" value="{{ $rev }}"
                                        class="w-40 text-right px-3 py-1.5 rounded-lg border border-slate-300 font-mono text-slate-700 focus:ring-2 focus:ring-brand-500 outline-none">
                                </td>
                                <td class="p-3">
                                    <input type="text" name="items[{{ $idx }}][notes]" value="{{ $notes }}" placeholder="Misal: lonjakan pesanan grosir Waru"
                                        class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs text-slate-600 focus:ring-2 focus:ring-brand-500 outline-none">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Bottom Action Bar -->
            <div class="flex items-center justify-between pt-3">
                <span class="text-xs text-slate-500">Menampilkan seluruh 30 produk aktif UMKM Camilan Jimerto.</span>
                <button type="submit" name="action" value="save_and_sync" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-gradient-to-r from-brand-600 to-amber-600 hover:from-brand-700 hover:to-amber-700 text-white shadow-md transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Simpan & Perbarui Dashboard
                </button>
            </div>
        </div>
    </form>

    <!-- Modal Import CSV -->
    <div x-show="importModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeImportModal()"></div>
        <div class="relative z-10 max-h-[92vh] w-full max-w-3xl space-y-5 overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Import Rekap Penjualan (CSV)</h3>
                        <p class="text-xs text-slate-500">Unggah berkas CSV untuk memperbarui data volume & omzet 30 produk.</p>
                    </div>
                </div>
                <button type="button" @click="closeImportModal()" aria-label="Tutup impor CSV" class="text-xl font-bold text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <!-- Download Template Box -->
            <div class="bg-gradient-to-r from-emerald-100 to-teal-100 border-2 border-emerald-400 rounded-xl p-4 flex items-center justify-between gap-3">
                <div>
                    <div class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Belum punya template CSV?
                    </div>
                    <div class="text-[11px] text-emerald-700 mt-0.5">Template sudah terisi 30 produk (A1 - A30) dengan format standar siap input.</div>
                </div>
                <div class="flex flex-col gap-1 shrink-0">
                    <a href="{{ route('sales-recaps.template', ['year' => $year, 'month' => $month]) }}"
                       class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-extrabold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh Template (.csv)
                    </a>
                </div>
            </div>

            <form action="{{ route('sales-recaps.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="target_year" value="{{ $year }}">
                <input type="hidden" name="target_month" value="{{ $month }}">
                <template x-for="field in mappingFields" :key="field.key">
                    <input type="hidden" :name="`column_map[${field.key}]`" :value="mapping[field.key]">
                </template>

                <div class="rounded-xl border-2 border-brand-600 bg-brand-200 px-3 py-2 text-[10px] font-extrabold text-slate-900">Langkah 1 dari 3 · Pilih berkas CSV</div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Pilih Berkas CSV:</label>
                    <input x-ref="csvFile" type="file" name="csv_file" accept=".csv,.txt" required @change="readCsvFile($event)" class="w-full rounded-xl border border-slate-200 text-xs text-slate-700 file:mr-3 file:rounded-xl file:border-0 file:bg-brand-700 file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-brand-800">
                    <p x-show="fileName" x-text="`${fileName} · ${rowCount} baris data terdeteksi · pemisah ${delimiter === ';' ? 'titik koma' : 'koma'}`" class="text-[11px] font-semibold text-slate-600"></p>
                    <p x-show="errorMessage" x-text="errorMessage" role="alert" class="rounded-lg border-2 border-rose-400 bg-rose-100 p-3 text-xs font-bold text-rose-900"></p>
                </div>

                <div x-show="fileReady" class="space-y-4 rounded-xl border-2 border-brand-300 bg-brand-100 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h4 class="text-xs font-extrabold text-slate-900">Pemetaan kolom</h4>
                            <p class="mt-1 text-[10px] font-semibold text-slate-700">Periksa kecocokan otomatis atau pilih kolom secara manual.</p>
                        </div>
                        <span class="rounded-lg border border-brand-600 bg-brand-200 px-2 py-1 text-[10px] font-extrabold text-slate-900">Langkah 2 dari 3</span>
                    </div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <template x-for="field in mappingFields" :key="field.key">
                            <label class="space-y-1">
                                <span class="block text-[11px] font-extrabold text-slate-700" x-text="field.label"></span>
                                <select x-model="mapping[field.key]" class="w-full rounded-lg border-2 border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-800 focus:border-brand-600 focus:outline-none">
                                    <option value="">Tidak dipetakan</option>
                                    <template x-for="(header, index) in headers" :key="index">
                                        <option :value="String(index)" x-text="`${index + 1}. ${header || '(tanpa nama)'}`"></option>
                                    </template>
                                </select>
                            </label>
                        </template>
                    </div>
                    <div class="overflow-hidden rounded-xl border-2 border-sky-400 bg-white">
                        <div class="border-b-2 border-sky-400 bg-sky-100 p-3 text-[11px] font-extrabold text-slate-900">Pratinjau · 5 baris pertama</div>
                        <div class="max-h-56 overflow-auto">
                            <table class="min-w-full text-left text-[10px]">
                                <thead class="sticky top-0 bg-slate-200 text-slate-800">
                                    <tr>
                                        <template x-for="(header, index) in headers" :key="index">
                                            <th class="whitespace-nowrap border-b border-slate-300 px-3 py-2 font-extrabold" x-text="header || `Kolom ${index + 1}`"></th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <template x-for="(row, rowIndex) in previewRows" :key="rowIndex">
                                        <tr>
                                            <template x-for="(header, colIndex) in headers" :key="colIndex">
                                                <td class="whitespace-nowrap px-3 py-2 text-slate-700" x-text="row[colIndex] || '—'"></td>
                                            </template>
                                        </tr>
                                    </template>
                                    <tr x-show="previewRows.length === 0"><td :colspan="headers.length || 1" class="p-4 text-center font-semibold text-slate-600">Tidak ada baris data.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <p x-show="!mapping.code && !mapping.name" class="rounded-lg border-2 border-amber-400 bg-amber-100 p-3 text-[11px] font-bold text-amber-950" role="alert">Petakan minimal Kode Produk atau Nama Produk.</p>
                </div>

                <!-- Column mapping info -->
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs text-slate-600 space-y-1.5">
                    <div class="font-bold text-slate-800 text-[11px] uppercase tracking-wider">Format Kolom yang Didukung:</div>
                    <div class="font-mono text-[11px] text-brand-700 bg-white px-2 py-1.5 rounded border border-slate-200 overflow-x-auto">
                        kode_produk, nama_produk, tahun, bulan, total_unit_terjual, total_omzet_rupiah, catatan
                    </div>
                    <ul class="text-[11px] text-slate-500 list-disc list-inside space-y-0.5">
                        <li>Mendukung pemisah koma (<code>,</code>) maupun titik koma (<code>;</code>) khas Excel Indonesia.</li>
                        <li>Pencocokan produk otomatis mendeteksi Kode (A1–A30) atau Nama Produk.</li>
                    </ul>
                </div>

                <div x-show="confirmImport" class="rounded-xl border-2 border-emerald-500 bg-emerald-100 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h4 class="text-xs font-extrabold text-emerald-950">Langkah 3 dari 3 · Konfirmasi impor</h4>
                            <p class="mt-1 text-[11px] font-semibold text-emerald-900"><span x-text="rowCount"></span> baris data dari <span x-text="fileName"></span></p>
                        </div>
                        <span class="rounded-lg border border-emerald-700 bg-emerald-700 px-2 py-1 text-[10px] font-extrabold text-white">Periode default {{ sprintf('%04d-%02d', $year, $month) }}</span>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <template x-for="field in mappingFields" :key="field.key">
                            <span class="rounded-lg border border-emerald-400 bg-white px-2 py-1 text-[10px] font-bold text-slate-800">
                                <span x-text="field.label + ': ' + (mapping[field.key] === '' ? '—' : (headers[Number(mapping[field.key])] || ('Kolom ' + (Number(mapping[field.key]) + 1))))"></span>
                            </span>
                        </template>
                    </div>
                </div>

                <!-- Auto sync checkbox -->
                <div x-show="confirmImport" class="rounded-xl border-2 border-amber-400 bg-amber-100 p-3">
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="sync_dashboard" value="1" checked class="mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Otomatis Perbarui Dashboard SPK Aktif</span>
                            <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">
                                Kriteria C1 (Volume Penjualan) & hasil perankingan SAW pada periode aktif akan otomatis dihitung ulang secara instan.
                            </span>
                        </div>
                    </label>
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-slate-200 pt-3">
                    <button type="button" @click="closeImportModal()" class="rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200">
                        Batal
                    </button>
                    <button x-show="!confirmImport" type="button" @click="confirmImport = true" :disabled="!fileReady || (!mapping.code && !mapping.name)" class="rounded-xl border-2 border-brand-800 bg-brand-700 px-5 py-2.5 text-xs font-extrabold text-white hover:bg-brand-800 disabled:cursor-not-allowed disabled:opacity-50">
                        Langkah 3: Konfirmasi
                    </button>
                    <div x-show="confirmImport" class="flex items-center gap-2">
                        <button type="button" @click="confirmImport = false" class="rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200">Kembali</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-brand-800 bg-brand-700 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm hover:bg-brand-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Unggah & Proses Impor
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    window.salesRecapImportWizard = function (initialImportModal) {
        return {
            importModal: initialImportModal,
            confirmImport: false,
            fileName: '',
            fileReady: false,
            errorMessage: '',
            delimiter: ',',
            headers: [],
            previewRows: [],
            rowCount: 0,
            mappingFields: [
                { key: 'code', label: 'Kode Produk' },
                { key: 'name', label: 'Nama Produk' },
                { key: 'year', label: 'Tahun' },
                { key: 'month', label: 'Bulan' },
                { key: 'units', label: 'Unit Terjual' },
                { key: 'revenue', label: 'Omzet (Rp)' },
                { key: 'notes', label: 'Catatan' },
            ],
            mapping: { code: '', name: '', year: '', month: '', units: '', revenue: '', notes: '' },

            openImportModal() {
                this.resetImportWizard();
                this.importModal = true;
            },

            closeImportModal() {
                this.importModal = false;
                this.resetImportWizard();
            },

            resetImportWizard() {
                this.confirmImport = false;
                this.fileName = '';
                this.fileReady = false;
                this.errorMessage = '';
                this.delimiter = ',';
                this.headers = [];
                this.previewRows = [];
                this.rowCount = 0;
                this.mapping = { code: '', name: '', year: '', month: '', units: '', revenue: '', notes: '' };
                if (this.$refs.csvFile) this.$refs.csvFile.value = '';
            },

            async readCsvFile(event) {
                const file = event.target.files[0];
                this.confirmImport = false;
                this.fileReady = false;
                this.errorMessage = '';
                this.headers = [];
                this.previewRows = [];
                this.rowCount = 0;
                this.mapping = { code: '', name: '', year: '', month: '', units: '', revenue: '', notes: '' };
                if (!file) return;

                this.fileName = file.name;
                if (file.size > 5 * 1024 * 1024) {
                    this.errorMessage = 'Ukuran berkas melebihi batas 5 MB.';
                    this.fileName = '';
                    event.target.value = '';
                    return;
                }

                try {
                    const text = await file.text();
                    this.delimiter = this.detectDelimiter(text);
                    const rows = this.parseCsv(text, this.delimiter);
                    if (rows.length < 2 || rows[0].length < 1) {
                        throw new Error('Berkas harus memiliki header dan setidaknya satu baris data.');
                    }

                    this.headers = rows[0].map((header) => String(header || '').replace(/^\uFEFF/, '').trim());
                    this.previewRows = rows.slice(1, 6);
                    this.rowCount = rows.length - 1;
                    this.mapping = this.detectMapping(this.headers);
                    this.fileReady = true;
                } catch (error) {
                    this.errorMessage = error.message || 'Berkas CSV tidak dapat dibaca.';
                    this.fileName = '';
                    event.target.value = '';
                }
            },

            detectDelimiter(text) {
                const firstLine = String(text).split(/\r?\n/).find((line) => line.trim() !== '') || '';
                let commas = 0;
                let semicolons = 0;
                let quoted = false;
                for (let index = 0; index < firstLine.length; index++) {
                    const char = firstLine[index];
                    if (char === '"' && firstLine[index + 1] === '"' && quoted) {
                        index++;
                    } else if (char === '"') {
                        quoted = !quoted;
                    } else if (!quoted && char === ',') {
                        commas++;
                    } else if (!quoted && char === ';') {
                        semicolons++;
                    }
                }
                return semicolons > commas ? ';' : ',';
            },

            parseCsv(text, delimiter) {
                const rows = [];
                let row = [];
                let field = '';
                let quoted = false;
                const source = String(text).replace(/^\uFEFF/, '');

                for (let index = 0; index < source.length; index++) {
                    const char = source[index];
                    if (char === '"' && quoted && source[index + 1] === '"') {
                        field += '"';
                        index++;
                    } else if (char === '"') {
                        quoted = !quoted;
                    } else if (!quoted && char === delimiter) {
                        row.push(field);
                        field = '';
                    } else if (!quoted && (char === '\n' || char === '\r')) {
                        if (char === '\r' && source[index + 1] === '\n') index++;
                        row.push(field);
                        if (row.some((cell) => cell.trim() !== '')) rows.push(row);
                        row = [];
                        field = '';
                    } else {
                        field += char;
                    }
                }

                if (quoted) throw new Error('CSV memiliki tanda kutip yang belum ditutup.');
                row.push(field);
                if (row.some((cell) => cell.trim() !== '')) rows.push(row);
                return rows;
            },

            detectMapping(headers) {
                const mapping = { code: '', name: '', year: '', month: '', units: '', revenue: '', notes: '' };
                const aliases = {
                    code: ['kodeproduk', 'kode', 'productcode', 'code'],
                    name: ['namaproduk', 'nama', 'productname', 'name', 'itemname'],
                    year: ['tahun', 'year', 'yr'],
                    month: ['bulan', 'month', 'mo'],
                    units: ['totalunitterjual', 'totalunit', 'totalunits', 'units', 'unit', 'qty', 'jumlah', 'volumepenjualan'],
                    revenue: ['totalomzetrupiah', 'totalomzet', 'totalrevenue', 'omzet', 'revenue', 'omset', 'totalomset'],
                    notes: ['catatan', 'notes', 'keterangan', 'note'],
                };
                headers.forEach((header, index) => {
                    const normalized = header.toLowerCase().replace(/[\s_\-"'"]/g, '');
                    Object.entries(aliases).forEach(([field, names]) => {
                        if (mapping[field] === '' && names.includes(normalized)) mapping[field] = String(index);
                    });
                });

                if (mapping.code === '') {
                    mapping.code = '0';
                    if (headers.length >= 7) {
                        mapping.name = '1';
                        mapping.year = '2';
                        mapping.month = '3';
                        mapping.units = '4';
                        mapping.revenue = '5';
                        mapping.notes = '6';
                    } else if (headers.length >= 5) {
                        mapping.year = '1';
                        mapping.month = '2';
                        mapping.units = '3';
                        mapping.revenue = '4';
                    }
                }
                return mapping;
            },
        };
    };
</script>
@endpush

