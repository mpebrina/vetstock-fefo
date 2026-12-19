@extends('layouts.app')

@section('title', 'Stok Masuk')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('stok.index') }}" class="shrink-0 hover:text-[#6D28D9]">Stok Obat</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Stok Masuk</span>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-5">
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Catat Stok Masuk</h1>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:rounded-3xl sm:p-8">
            <form method="POST" action="{{ route('stok.masuk.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="obat_id" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Pilih Obat Hewan <span class="text-red-500">*</span>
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
                                @selected((string) old('obat_id', $selectedObatId) === (string) $obat->id)
                            >
                                {{ $obat->kode_obat }} — {{ $obat->nama_obat }} (Stok layak: @qty($obat->stok_layak_sum ?? 0) {{ $obat->satuan?->nama }})
                            </option>
                        @endforeach
                    </select>
                    @error('obat_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nomor_batch" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Nomor Batch <span class="font-normal text-[#94A3B8]">(opsional)</span>
                        </label>
                        <input
                            id="nomor_batch"
                            name="nomor_batch"
                            type="text"
                            value="{{ old('nomor_batch') }}"
                            placeholder="Kosongkan jika tidak ada di kemasan (otomatis dibuat sistem)"
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 font-mono text-[13.5px] text-[#0F172A] placeholder:font-sans placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nomor_batch'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('nomor_batch'),
                            ])
                        >
                        <p class="mt-1.5 text-[11.5px] text-[#64748B]">
                            Kosongkan jika tidak ada di kemasan (otomatis dibuat sistem).
                        </p>
                        @error('nomor_batch')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jumlah" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Jumlah Masuk <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="jumlah"
                            name="jumlah"
                            type="number"
                            min="0.01"
                            step="0.01"
                            value="{{ old('jumlah') }}"
                            required
                            placeholder="Contoh: 10 atau 2.5"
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
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tanggal_masuk" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Tanggal Masuk
                        </label>
                        <input
                            id="tanggal_masuk"
                            name="tanggal_masuk"
                            type="date"
                            value="{{ old('tanggal_masuk', now()->toDateString()) }}"
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('tanggal_masuk'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('tanggal_masuk'),
                            ])
                        >
                        @error('tanggal_masuk')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_expired" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Tanggal Kedaluwarsa <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="tanggal_expired"
                            name="tanggal_expired"
                            type="date"
                            min="{{ now()->addDay()->toDateString() }}"
                            value="{{ old('tanggal_expired') }}"
                            required
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('tanggal_expired'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('tanggal_expired'),
                            ])
                        >
                        @error('tanggal_expired')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="keterangan" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Keterangan
                    </label>
                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="3"
                        placeholder="Contoh: Penerimaan pengadaan bulanan dari supplier..."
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

                <div class="flex flex-col-reverse gap-2.5 border-t border-[#E2E8F0] pt-5 sm:flex-row sm:items-center sm:justify-end">
                    <a
                        href="{{ route('stok.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2.5 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A] sm:w-auto sm:py-2"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-[#6D28D9] px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:w-auto sm:py-2"
                    >
                        Simpan Stok Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
