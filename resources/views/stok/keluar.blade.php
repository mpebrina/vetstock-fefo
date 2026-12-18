@extends('layouts.app')

@section('title', 'Stok Keluar (FEFO)')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('stok.index') }}" class="shrink-0 hover:text-[#6D28D9]">Stok Obat</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Stok Keluar FEFO</span>
@endsection

@php
    $oldRacikanItems = old('items');
    if (! is_array($oldRacikanItems) || count($oldRacikanItems) === 0) {
        $oldRacikanItems = [
            ['obat_id' => '', 'jumlah' => ''],
            ['obat_id' => '', 'jumlah' => ''],
        ];
    } else {
        $oldRacikanItems = array_values($oldRacikanItems);
    }

    $obatSelectData = $obatOptions->map(fn ($obat) => [
        'id' => (string) $obat->id,
        'label' => $obat->kode_obat.' — '.$obat->nama_obat.' ('.\App\Support\Qty::format($obat->stok_layak_sum ?? 0).' '.($obat->satuan?->nama ?? '').')',
    ])->values();
@endphp

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Stok Keluar (FEFO)</h1>

            {{-- Mode Toggle Pill --}}
            <div class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-white p-1" role="tablist" aria-label="Mode Pengeluaran Obat">
                <button
                    type="button"
                    id="tab-btn-tunggal"
                    role="tab"
                    aria-selected="{{ $activeMode === 'tunggal' ? 'true' : 'false' }}"
                    data-mode="tunggal"
                    @class([
                        'cursor-pointer rounded-full px-3.5 py-1.5 text-[12.5px] font-medium transition-colors',
                        'bg-[#6D28D9] text-white' => $activeMode === 'tunggal',
                        'text-[#475569] hover:text-[#0F172A]' => $activeMode !== 'tunggal',
                    ])
                >
                    Pengeluaran Tunggal
                </button>
                <button
                    type="button"
                    id="tab-btn-racikan"
                    role="tab"
                    aria-selected="{{ $activeMode === 'racikan' ? 'true' : 'false' }}"
                    data-mode="racikan"
                    @class([
                        'cursor-pointer rounded-full px-3.5 py-1.5 text-[12.5px] font-medium transition-colors',
                        'bg-[#6D28D9] text-white' => $activeMode === 'racikan',
                        'text-[#475569] hover:text-[#0F172A]' => $activeMode !== 'racikan',
                    ])
                >
                    Pengeluaran Racikan
                </button>
            </div>
        </div>

        <a
            href="{{ route('stok.index') }}"
            class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-white px-3.5 py-1.5 text-[12.5px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A]"
        >
            Kembali ke Stok
        </a>
    </div>

    {{-- ==================== PANEL 1: PENGELUARAN TUNGGAL ==================== --}}
    <div id="panel-tunggal" class="grid grid-cols-1 gap-5 xl:grid-cols-12 {{ $activeMode === 'racikan' ? 'hidden' : '' }}">
        {{-- Left Column: Form Input --}}
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:rounded-3xl sm:p-6 xl:col-span-4">
            <h2 class="mb-4 text-[15px] font-semibold text-[#0F172A]">Input Pengeluaran</h2>

            <form method="POST" action="{{ route('stok.keluar.store') }}" id="form-stok-keluar" class="space-y-4">
                @csrf

                <div>
                    <label for="obat_id" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Obat Hewan <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="obat_id"
                        name="obat_id"
                        required
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('obat_id'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('obat_id'),
                        ])
                    >
                        <option value="">-- Pilih Obat --</option>
                        @foreach ($obatOptions as $obat)
                            <option
                                value="{{ $obat->id }}"
                                @selected((string) $selectedObatId === (string) $obat->id)
                            >
                                {{ $obat->kode_obat }} — {{ $obat->nama_obat }} (@qty($obat->stok_layak_sum ?? 0) {{ $obat->satuan?->nama }})
                            </option>
                        @endforeach
                    </select>
                    @error('obat_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Jumlah Keluar <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="jumlah"
                        name="jumlah"
                        type="number"
                        min="0.01"
                        step="0.01"
                        value="{{ old('jumlah') }}"
                        required
                        placeholder="Contoh: 0.5 atau 2"
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('jumlah'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('jumlah'),
                        ])
                    >
                    @error('jumlah')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="keterangan" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Keterangan
                    </label>
                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="3"
                        placeholder="Opsional (mis. resep klinik)"
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('keterangan'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('keterangan'),
                        ])
                    >{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-[#E2E8F0] pt-4 sm:flex-row sm:items-center sm:justify-end">
                    <a
                        href="{{ route('stok.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A] sm:w-auto"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        id="btn-submit-fefo"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-[#6D28D9] px-5 py-2 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                    >
                        Konfirmasi FEFO
                    </button>
                </div>
            </form>
        </div>

        {{-- Right Column: Live FEFO Allocation Preview (Flat Table inside Main Card, No Nested Cards) --}}
        <div class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E2E8F0] px-5 py-4 sm:px-6">
                <h2 class="text-[15px] font-semibold text-[#0F172A]">Preview Alokasi Batch FEFO</h2>
                <span id="preview-split-badge" class="hidden rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11px] font-medium text-[#5B21B6]">
                    Split Batch
                </span>
            </div>

            {{-- Empty State --}}
            <div id="fefo-empty-state" class="px-6 py-14 text-center">
                <p class="text-[13.5px] font-medium text-[#475569]">Pilih obat untuk melihat urutan alokasi FEFO.</p>
            </div>

            {{-- Preview Content --}}
            <div id="fefo-preview-content" class="hidden">
                {{-- Flat Metric Row (No Nested Cards) --}}
                <div class="grid grid-cols-3 divide-x divide-[#E2E8F0] border-b border-[#E2E8F0] bg-[#F8FAFC]/70">
                    <div class="px-4 py-3 sm:px-6">
                        <p class="text-[11px] text-[#64748B]">Stok Layak</p>
                        <p id="preview-total-layak" class="mt-0.5 text-[14.5px] font-semibold text-emerald-700">0</p>
                    </div>
                    <div class="px-4 py-3 sm:px-6">
                        <p class="text-[11px] text-[#64748B]">Diminta</p>
                        <p id="preview-jumlah-diminta" class="mt-0.5 text-[14.5px] font-semibold text-[#5B21B6]">0</p>
                    </div>
                    <div class="px-4 py-3 sm:px-6">
                        <p class="text-[11px] text-[#64748B]">Sisa Akhir</p>
                        <p id="preview-sisa-akhir" class="mt-0.5 text-[14.5px] font-semibold text-[#0F172A]">0</p>
                    </div>
                </div>

                {{-- Concise Alert Banners --}}
                <div id="preview-expired-notice" class="hidden flex items-center gap-2 border-b border-amber-200 bg-amber-50/70 px-5 py-2.5 text-[12.5px] font-medium text-amber-800 sm:px-6">
                    <svg class="h-4 w-4 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                    <span id="preview-expired-text"></span>
                </div>

                <div id="preview-insufficient-alert" class="hidden flex items-center gap-2 border-b border-red-200 bg-red-50/70 px-5 py-2.5 text-[12.5px] font-medium text-red-700 sm:px-6">
                    <svg class="h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                    <span id="preview-insufficient-text"></span>
                </div>

                {{-- Clean Flat Table --}}
                <div id="preview-batch-table-wrap" class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-[13px]">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-semibold tracking-wide text-[#64748B] uppercase">
                                <th class="px-5 py-2.5 sm:px-6">Prioritas</th>
                                <th class="px-3 py-2.5">No. Batch</th>
                                <th class="px-3 py-2.5">Tgl Masuk</th>
                                <th class="px-3 py-2.5">Tgl Expired</th>
                                <th class="px-3 py-2.5 text-right">Stok Awal</th>
                                <th class="px-3 py-2.5 text-center">Dipotong</th>
                                <th class="px-5 py-2.5 text-right sm:px-6">Sisa Akhir</th>
                            </tr>
                        </thead>
                        <tbody id="preview-batch-tbody" class="divide-y divide-[#E2E8F0]"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== PANEL 2: PENGELUARAN RACIKAN (MULTI-OBAT) ==================== --}}
    <div id="panel-racikan" class="grid grid-cols-1 gap-5 xl:grid-cols-12 {{ $activeMode === 'racikan' ? '' : 'hidden' }}">
        {{-- Left Column: Form Racikan --}}
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:rounded-3xl sm:p-6 xl:col-span-5">
            <h2 class="mb-4 text-[15px] font-semibold text-[#0F172A]">Input Pengeluaran Racikan</h2>

            <form method="POST" action="{{ route('stok.keluar.racikan.store') }}" id="form-stok-racikan" class="space-y-4">
                @csrf
                <input type="hidden" name="mode" value="racikan">

                <div>
                    <label for="nama_racikan" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Nama / Keterangan Racikan <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="nama_racikan"
                        name="nama_racikan"
                        type="text"
                        value="{{ old('nama_racikan') }}"
                        required
                        placeholder="Contoh: Racikan Antibiotik Kucing"
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama_racikan'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('nama_racikan'),
                        ])
                    >
                    @error('nama_racikan')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="hasil_racikan" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Hasil Racikan <span class="font-normal text-[#94A3B8]">(opsional)</span>
                    </label>
                    <input
                        id="hasil_racikan"
                        name="hasil_racikan"
                        type="text"
                        value="{{ old('hasil_racikan') }}"
                        placeholder="Contoh: 10 Kapsul"
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('hasil_racikan'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('hasil_racikan'),
                        ])
                    >
                    @error('hasil_racikan')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Dynamic Komposisi Obat --}}
                <div class="border-t border-[#E2E8F0] pt-4">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="text-[13px] font-medium text-[#334155]">
                            Komposisi Obat <span class="text-red-500">*</span>
                        </span>
                        <button
                            type="button"
                            id="btn-add-racikan-row"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-3 py-1 text-[12px] font-medium text-[#5B21B6] transition-colors hover:bg-[#EDE9FE]"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            </svg>
                            Tambah Obat
                        </button>
                    </div>

                    @error('items')
                        <p class="mb-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <div id="racikan-items-container" class="divide-y divide-[#E2E8F0] rounded-xl border border-[#E2E8F0] bg-[#F8FAFC]/50">
                        @foreach ($oldRacikanItems as $idx => $oldItem)
                            <div class="racikan-item-row p-3" data-row-index="{{ $idx }}">
                                <div class="flex items-start gap-2">
                                    <div class="min-w-0 flex-1 space-y-2 sm:flex sm:items-start sm:gap-2 sm:space-y-0">
                                        <div class="min-w-0 flex-1">
                                            <select
                                                name="items[{{ $idx }}][obat_id]"
                                                required
                                                @class([
                                                    'racikan-obat-select block w-full rounded-xl border px-3 py-2 text-[13px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                                    'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has("items.{$idx}.obat_id"),
                                                    'border-[#E2E8F0] bg-white hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has("items.{$idx}.obat_id"),
                                                ])
                                            >
                                                <option value="">-- Pilih Obat --</option>
                                                @foreach ($obatOptions as $obat)
                                                    <option
                                                        value="{{ $obat->id }}"
                                                        @selected((string) ($oldItem['obat_id'] ?? '') === (string) $obat->id)
                                                    >
                                                        {{ $obat->kode_obat }} — {{ $obat->nama_obat }} (@qty($obat->stok_layak_sum ?? 0) {{ $obat->satuan?->nama }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="w-full sm:w-28">
                                            <input
                                                type="number"
                                                name="items[{{ $idx }}][jumlah]"
                                                min="0.01"
                                                step="0.01"
                                                value="{{ $oldItem['jumlah'] ?? '' }}"
                                                required
                                                placeholder="0.5"
                                                @class([
                                                    'racikan-jumlah-input block w-full rounded-xl border px-3 py-2 text-[13px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                                    'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has("items.{$idx}.jumlah"),
                                                    'border-[#E2E8F0] bg-white hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has("items.{$idx}.jumlah"),
                                                ])
                                            >
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        title="Hapus baris"
                                        aria-label="Hapus baris"
                                        class="btn-remove-racikan-row inline-flex h-[38px] w-[38px] shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#E2E8F0] bg-white text-[#64748B] transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-600 disabled:cursor-not-allowed disabled:opacity-40"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                        </svg>
                                    </button>
                                </div>

                                @error("items.{$idx}.obat_id")
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                                @error("items.{$idx}.jumlah")
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-[#E2E8F0] pt-4 sm:flex-row sm:items-center sm:justify-end">
                    <a
                        href="{{ route('stok.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A] sm:w-auto"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        id="btn-submit-racikan"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-[#6D28D9] px-5 py-2 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                    >
                        Konfirmasi Pengeluaran Racikan
                    </button>
                </div>
            </form>
        </div>

        {{-- Right Column: Live Multi-Obat FEFO Preview (Flat Table Sections inside Single Main Card) --}}
        <div class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl xl:col-span-7">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E2E8F0] px-5 py-4 sm:px-6">
                <h2 class="text-[15px] font-semibold text-[#0F172A]">Preview Alokasi Batch FEFO Racikan</h2>
                <span id="racikan-count-badge" class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-0.5 text-[11px] font-medium text-[#475569]">
                    0 Obat
                </span>
            </div>

            {{-- Duplicate Warning Banner --}}
            <div id="racikan-duplicate-alert" class="hidden flex items-center gap-2 border-b border-red-200 bg-red-50/70 px-5 py-2.5 text-[12.5px] font-medium text-red-700 sm:px-6">
                <svg class="h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <span>Obat yang sama tidak boleh dipilih dua kali dalam satu racikan.</span>
            </div>

            {{-- Empty State --}}
            <div id="racikan-empty-state" class="px-6 py-14 text-center">
                <p class="text-[13.5px] font-medium text-[#475569]">Pilih obat penyusun racikan untuk melihat alokasi batch FEFO.</p>
            </div>

            {{-- Per-Medicine Flat Preview List --}}
            <div id="racikan-preview-list" class="hidden divide-y divide-[#E2E8F0]"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const obatSelectData = @json($obatSelectData);
            const previewUrl = @json(route('stok.preview-fefo'));
            const previewRacikanUrl = @json(route('stok.preview-racikan-fefo'));
            const initialPreview = @json($initialPreview);

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text ?? '';
                return div.innerHTML;
            }

            function formatQty(value) {
                const rounded = Math.round((Number(value || 0) + Number.EPSILON) * 100) / 100;
                const normalized = Object.is(rounded, -0) ? 0 : rounded;
                const parts = normalized.toFixed(2).split('.');
                const intPart = Number(parts[0]).toLocaleString('en-US');
                const decPart = parts[1].replace(/0+$/, '');
                return decPart ? `${intPart}.${decPart}` : intPart;
            }

            // ==================== TAB TOGGLE ====================
            const tabBtnTunggal = document.getElementById('tab-btn-tunggal');
            const tabBtnRacikan = document.getElementById('tab-btn-racikan');
            const panelTunggal = document.getElementById('panel-tunggal');
            const panelRacikan = document.getElementById('panel-racikan');

            function setActiveMode(mode) {
                const isRacikan = mode === 'racikan';

                panelTunggal.classList.toggle('hidden', isRacikan);
                panelRacikan.classList.toggle('hidden', !isRacikan);

                tabBtnTunggal.setAttribute('aria-selected', String(!isRacikan));
                tabBtnRacikan.setAttribute('aria-selected', String(isRacikan));

                if (isRacikan) {
                    tabBtnRacikan.classList.add('bg-[#6D28D9]', 'text-white');
                    tabBtnRacikan.classList.remove('text-[#475569]', 'hover:text-[#0F172A]');
                    tabBtnTunggal.classList.remove('bg-[#6D28D9]', 'text-white');
                    tabBtnTunggal.classList.add('text-[#475569]', 'hover:text-[#0F172A]');
                    fetchRacikanPreview();
                } else {
                    tabBtnTunggal.classList.add('bg-[#6D28D9]', 'text-white');
                    tabBtnTunggal.classList.remove('text-[#475569]', 'hover:text-[#0F172A]');
                    tabBtnRacikan.classList.remove('bg-[#6D28D9]', 'text-white');
                    tabBtnRacikan.classList.add('text-[#475569]', 'hover:text-[#0F172A]');
                }
            }

            tabBtnTunggal.addEventListener('click', () => setActiveMode('tunggal'));
            tabBtnRacikan.addEventListener('click', () => setActiveMode('racikan'));

            // ==================== SHARED BATCH TABLE ROWS RENDERER ====================
            function renderBatchRows(alokasi, satuan) {
                if (!alokasi || alokasi.length === 0) {
                    return `
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-[13px] text-[#64748B]">
                                Tidak ada batch layak pakai.
                            </td>
                        </tr>
                    `;
                }

                return alokasi.map(function (item) {
                    const willCut = Number(item.akan_dipotong) > 0;
                    const rowBg = willCut ? 'bg-[#F5F3FF]/35' : '';

                    const priorityPill = willCut
                        ? `<span class="inline-flex items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11.5px] font-semibold text-[#5B21B6]">#${item.prioritas}</span>`
                        : `<span class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-0.5 text-[11.5px] font-medium text-[#64748B]">#${item.prioritas}</span>`;

                    const statusNote = item.status_kedaluwarsa === 'warning'
                        ? `<span class="mt-0.5 block text-[11px] font-medium text-amber-700">${item.sisa_hari} hari lagi</span>`
                        : `<span class="mt-0.5 block text-[11px] text-[#64748B]">${item.sisa_hari} hari lagi</span>`;

                    const cutBadge = willCut
                        ? `<span class="inline-flex items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11.5px] font-semibold text-[#5B21B6]">-${formatQty(item.akan_dipotong)} ${escapeHtml(satuan)}</span>`
                        : `<span class="text-[12px] text-[#94A3B8]">—</span>`;

                    return `
                        <tr class="${rowBg} transition-colors hover:bg-[#F8FAFC]">
                            <td class="whitespace-nowrap px-5 py-3 sm:px-6">${priorityPill}</td>
                            <td class="whitespace-nowrap px-3 py-3 font-mono text-[12.5px] font-medium text-[#0F172A]">${escapeHtml(item.nomor_batch)}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-[#475569]">${escapeHtml(item.tanggal_masuk)}</td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="font-medium text-[#0F172A]">${escapeHtml(item.tanggal_expired)}</span>
                                ${statusNote}
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right font-medium text-[#0F172A]">${formatQty(item.stok_tersedia)} ${escapeHtml(satuan)}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-center">${cutBadge}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-semibold ${Number(item.sisa_setelah_potong) === 0 && willCut ? 'text-[#5B21B6]' : 'text-[#0F172A]'} sm:px-6">${formatQty(item.sisa_setelah_potong)} ${escapeHtml(satuan)}</td>
                        </tr>
                    `;
                }).join('');
            }

            // ==================== MODE 1: PENGELUARAN TUNGGAL ====================
            const obatSelect = document.getElementById('obat_id');
            const jumlahInput = document.getElementById('jumlah');
            const submitBtn = document.getElementById('btn-submit-fefo');
            const emptyState = document.getElementById('fefo-empty-state');
            const previewContent = document.getElementById('fefo-preview-content');
            const splitBadge = document.getElementById('preview-split-badge');
            const totalLayakEl = document.getElementById('preview-total-layak');
            const jumlahDimintaEl = document.getElementById('preview-jumlah-diminta');
            const sisaAkhirEl = document.getElementById('preview-sisa-akhir');
            const expiredNotice = document.getElementById('preview-expired-notice');
            const expiredText = document.getElementById('preview-expired-text');
            const insufficientAlert = document.getElementById('preview-insufficient-alert');
            const insufficientText = document.getElementById('preview-insufficient-text');
            const tbodyEl = document.getElementById('preview-batch-tbody');

            let tunggalDebounceTimer = null;

            function renderPreview(data) {
                if (!data) {
                    emptyState.classList.remove('hidden');
                    previewContent.classList.add('hidden');
                    splitBadge.classList.add('hidden');
                    submitBtn.disabled = false;
                    return;
                }

                emptyState.classList.add('hidden');
                previewContent.classList.remove('hidden');

                const satuan = data.obat.satuan;
                const diminta = Number(data.jumlah_diminta || 0);
                const layak = Number(data.total_layak_pakai || 0);

                totalLayakEl.textContent = `${formatQty(layak)} ${satuan}`;
                jumlahDimintaEl.textContent = `${formatQty(diminta)} ${satuan}`;
                sisaAkhirEl.textContent = data.cukup
                    ? `${formatQty(layak - diminta)} ${satuan}`
                    : '—';

                splitBadge.classList.toggle('hidden', !data.split_batch);

                if (data.jumlah_batch_expired > 0) {
                    expiredNotice.classList.remove('hidden');
                    expiredText.textContent = `${data.jumlah_batch_expired} batch expired (${formatQty(data.total_expired)} ${satuan}) dilewati.`;
                } else {
                    expiredNotice.classList.add('hidden');
                }

                if (!data.cukup && diminta > 0) {
                    insufficientAlert.classList.remove('hidden');
                    insufficientText.textContent = `Stok layak tidak cukup (maks. ${formatQty(layak)} ${satuan}).`;
                    submitBtn.disabled = true;
                } else if (layak === 0) {
                    insufficientAlert.classList.remove('hidden');
                    insufficientText.textContent = `Stok layak kosong (0 ${satuan}).`;
                    submitBtn.disabled = true;
                } else {
                    insufficientAlert.classList.add('hidden');
                    submitBtn.disabled = false;
                }

                tbodyEl.innerHTML = renderBatchRows(data.alokasi, satuan);
            }

            async function fetchPreview() {
                const obatId = obatSelect.value;
                if (!obatId) {
                    renderPreview(null);
                    return;
                }

                const parsed = parseFloat(jumlahInput.value || '0');
                const jumlah = Number.isFinite(parsed) && parsed > 0 ? Math.round(parsed * 100) / 100 : 0;
                const params = new URLSearchParams({ obat_id: obatId, jumlah: String(jumlah) });

                try {
                    const response = await fetch(`${previewUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    renderPreview(data);
                } catch (error) {
                    // Server-side FEFO validation still guards submission.
                }
            }

            obatSelect.addEventListener('change', fetchPreview);
            jumlahInput.addEventListener('input', function () {
                clearTimeout(tunggalDebounceTimer);
                tunggalDebounceTimer = setTimeout(fetchPreview, 150);
            });

            if (initialPreview) {
                renderPreview(initialPreview);
            }

            // ==================== MODE 2: PENGELUARAN RACIKAN ====================
            const racikanContainer = document.getElementById('racikan-items-container');
            const btnAddRacikanRow = document.getElementById('btn-add-racikan-row');
            const btnSubmitRacikan = document.getElementById('btn-submit-racikan');
            const racikanCountBadge = document.getElementById('racikan-count-badge');
            const racikanDuplicateAlert = document.getElementById('racikan-duplicate-alert');
            const racikanEmptyState = document.getElementById('racikan-empty-state');
            const racikanPreviewList = document.getElementById('racikan-preview-list');

            let racikanDebounceTimer = null;

            function buildObatOptionsHtml(selectedValue = '') {
                const options = ['<option value="">-- Pilih Obat --</option>'];
                obatSelectData.forEach(function (obat) {
                    const selected = String(selectedValue) === String(obat.id) ? ' selected' : '';
                    options.push(`<option value="${escapeHtml(obat.id)}"${selected}>${escapeHtml(obat.label)}</option>`);
                });
                return options.join('');
            }

            function reindexRacikanRows() {
                const rows = racikanContainer.querySelectorAll('.racikan-item-row');
                rows.forEach(function (row, idx) {
                    row.dataset.rowIndex = String(idx);
                    const select = row.querySelector('.racikan-obat-select');
                    const input = row.querySelector('.racikan-jumlah-input');
                    const removeBtn = row.querySelector('.btn-remove-racikan-row');

                    if (select) {
                        select.name = `items[${idx}][obat_id]`;
                    }
                    if (input) {
                        input.name = `items[${idx}][jumlah]`;
                    }
                    if (removeBtn) {
                        removeBtn.disabled = rows.length <= 1;
                    }
                });
            }

            function createRacikanRow(obatId = '', jumlah = '') {
                const row = document.createElement('div');
                row.className = 'racikan-item-row p-3';
                row.innerHTML = `
                    <div class="flex items-start gap-2">
                        <div class="min-w-0 flex-1 space-y-2 sm:flex sm:items-start sm:gap-2 sm:space-y-0">
                            <div class="min-w-0 flex-1">
                                <select
                                    required
                                    class="racikan-obat-select block w-full rounded-xl border border-[#E2E8F0] bg-white px-3 py-2 text-[13px] text-[#0F172A] transition-colors hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                                >
                                    ${buildObatOptionsHtml(obatId)}
                                </select>
                            </div>
                            <div class="w-full sm:w-28">
                                <input
                                    type="number"
                                    min="0.01"
                                    step="0.01"
                                    value="${escapeHtml(jumlah)}"
                                    required
                                    placeholder="0.5"
                                    class="racikan-jumlah-input block w-full rounded-xl border border-[#E2E8F0] bg-white px-3 py-2 text-[13px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                                >
                            </div>
                        </div>
                        <button
                            type="button"
                            title="Hapus baris"
                            aria-label="Hapus baris"
                            class="btn-remove-racikan-row inline-flex h-[38px] w-[38px] shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#E2E8F0] bg-white text-[#64748B] transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-600 disabled:cursor-not-allowed disabled:opacity-40"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18" />
                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                            </svg>
                        </button>
                    </div>
                `;
                racikanContainer.appendChild(row);
                reindexRacikanRows();
            }

            function collectRacikanItems() {
                const items = [];
                const rows = racikanContainer.querySelectorAll('.racikan-item-row');
                rows.forEach(function (row) {
                    const obatId = row.querySelector('.racikan-obat-select')?.value || '';
                    const rawJumlah = row.querySelector('.racikan-jumlah-input')?.value || '';
                    if (obatId) {
                        const parsed = parseFloat(rawJumlah);
                        const jumlah = Number.isFinite(parsed) && parsed > 0 ? Math.round(parsed * 100) / 100 : 0;
                        items.push({ obat_id: Number(obatId), jumlah });
                    }
                });
                return items;
            }

            function renderRacikanPreview(data) {
                if (!data || !data.items || data.items.length === 0) {
                    racikanEmptyState.classList.remove('hidden');
                    racikanPreviewList.classList.add('hidden');
                    racikanDuplicateAlert.classList.add('hidden');
                    racikanCountBadge.textContent = '0 Obat';
                    btnSubmitRacikan.disabled = false;
                    return;
                }

                racikanEmptyState.classList.add('hidden');
                racikanPreviewList.classList.remove('hidden');
                racikanCountBadge.textContent = `${data.items.length} Obat`;
                racikanDuplicateAlert.classList.toggle('hidden', !data.has_duplicate);
                btnSubmitRacikan.disabled = !data.semua_cukup;

                racikanPreviewList.innerHTML = data.items.map(function (entry) {
                    const satuan = entry.obat.satuan;
                    const diminta = Number(entry.jumlah_diminta || 0);
                    const layak = Number(entry.total_layak_pakai || 0);
                    const sisaAkhir = entry.cukup ? `${formatQty(layak - diminta)} ${escapeHtml(satuan)}` : '—';

                    const badges = [];
                    if (entry.is_duplicate) {
                        badges.push('<span class="rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700">Duplikat</span>');
                    }
                    if (entry.split_batch) {
                        badges.push('<span class="rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11px] font-medium text-[#5B21B6]">Split Batch</span>');
                    }

                    let alertsHtml = '';
                    if (entry.jumlah_batch_expired > 0) {
                        alertsHtml += `
                            <div class="flex items-center gap-2 border-b border-amber-200 bg-amber-50/70 px-5 py-2 text-[12px] font-medium text-amber-800 sm:px-6">
                                <svg class="h-3.5 w-3.5 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                </svg>
                                <span>${entry.jumlah_batch_expired} batch expired (${formatQty(entry.total_expired)} ${escapeHtml(satuan)}) dilewati.</span>
                            </div>
                        `;
                    }

                    if (!entry.cukup && diminta > 0) {
                        alertsHtml += `
                            <div class="flex items-center gap-2 border-b border-red-200 bg-red-50/70 px-5 py-2 text-[12px] font-medium text-red-700 sm:px-6">
                                <svg class="h-3.5 w-3.5 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" x2="12" y1="8" y2="12" />
                                    <line x1="12" x2="12.01" y1="16" y2="16" />
                                </svg>
                                <span>Stok layak tidak cukup (maks. ${formatQty(layak)} ${escapeHtml(satuan)}).</span>
                            </div>
                        `;
                    } else if (layak === 0) {
                        alertsHtml += `
                            <div class="flex items-center gap-2 border-b border-red-200 bg-red-50/70 px-5 py-2 text-[12px] font-medium text-red-700 sm:px-6">
                                <svg class="h-3.5 w-3.5 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" x2="12" y1="8" y2="12" />
                                    <line x1="12" x2="12.01" y1="16" y2="16" />
                                </svg>
                                <span>Stok layak kosong (0 ${escapeHtml(satuan)}).</span>
                            </div>
                        `;
                    }

                    return `
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E2E8F0] bg-[#F8FAFC]/80 px-5 py-3 sm:px-6">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[13.5px] font-semibold text-[#0F172A]">${escapeHtml(entry.obat.nama_obat)}</span>
                                    <span class="font-mono text-[11.5px] text-[#64748B]">${escapeHtml(entry.obat.kode_obat)}</span>
                                    ${badges.join('')}
                                </div>
                                <div class="flex flex-wrap items-center gap-3 text-[12px]">
                                    <span class="text-[#64748B]">Layak: <strong class="font-semibold text-emerald-700">${formatQty(layak)} ${escapeHtml(satuan)}</strong></span>
                                    <span class="text-[#64748B]">Diminta: <strong class="font-semibold text-[#5B21B6]">${formatQty(diminta)} ${escapeHtml(satuan)}</strong></span>
                                    <span class="text-[#64748B]">Sisa: <strong class="font-semibold text-[#0F172A]">${sisaAkhir}</strong></span>
                                </div>
                            </div>
                            ${alertsHtml}
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[640px] text-left text-[13px]">
                                    <thead>
                                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-semibold tracking-wide text-[#64748B] uppercase">
                                            <th class="px-5 py-2 sm:px-6">Prioritas</th>
                                            <th class="px-3 py-2">No. Batch</th>
                                            <th class="px-3 py-2">Tgl Masuk</th>
                                            <th class="px-3 py-2">Tgl Expired</th>
                                            <th class="px-3 py-2 text-right">Stok Awal</th>
                                            <th class="px-3 py-2 text-center">Dipotong</th>
                                            <th class="px-5 py-2 text-right sm:px-6">Sisa Akhir</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E2E8F0]">
                                        ${renderBatchRows(entry.alokasi, satuan)}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            async function fetchRacikanPreview() {
                const items = collectRacikanItems();
                if (items.length === 0) {
                    renderRacikanPreview(null);
                    return;
                }

                try {
                    const response = await fetch(previewRacikanUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ items }),
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    renderRacikanPreview(data);
                } catch (error) {
                    // Server-side FEFO validation still guards submission.
                }
            }

            function scheduleRacikanPreview() {
                clearTimeout(racikanDebounceTimer);
                racikanDebounceTimer = setTimeout(fetchRacikanPreview, 150);
            }

            btnAddRacikanRow.addEventListener('click', function () {
                createRacikanRow();
            });

            racikanContainer.addEventListener('click', function (event) {
                const removeBtn = event.target.closest('.btn-remove-racikan-row');
                if (!removeBtn) {
                    return;
                }

                const rows = racikanContainer.querySelectorAll('.racikan-item-row');
                if (rows.length <= 1) {
                    return;
                }

                removeBtn.closest('.racikan-item-row')?.remove();
                reindexRacikanRows();
                fetchRacikanPreview();
            });

            racikanContainer.addEventListener('change', function (event) {
                if (event.target.classList.contains('racikan-obat-select')) {
                    fetchRacikanPreview();
                }
            });

            racikanContainer.addEventListener('input', function (event) {
                if (event.target.classList.contains('racikan-jumlah-input')) {
                    scheduleRacikanPreview();
                }
            });

            reindexRacikanRows();
            if (@json($activeMode) === 'racikan') {
                fetchRacikanPreview();
            }
        });
    </script>
@endpush
