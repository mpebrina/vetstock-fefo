@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('obat.index') }}" class="hover:text-[#6D28D9]">Data Obat</a>
    <svg class="h-3.5 w-3.5 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="font-medium text-[#334155]">Tambah</span>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-5 sm:mb-6">
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Tambah Data Obat</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">Daftarkan master obat hewan baru ke dalam sistem VetStock.</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:rounded-3xl sm:p-8">
            <form method="POST" action="{{ route('obat.store') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="kode_obat" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Kode Obat <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="kode_obat"
                            name="kode_obat"
                            type="text"
                            value="{{ old('kode_obat', $suggestedKode) }}"
                            required
                            placeholder="OBT-009"
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 font-mono text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('kode_obat'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('kode_obat'),
                            ])
                        >
                        @error('kode_obat')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama_obat" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Nama Obat <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="nama_obat"
                            name="nama_obat"
                            type="text"
                            value="{{ old('nama_obat') }}"
                            required
                            autofocus
                            placeholder="Contoh: Anthel Cat"
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama_obat'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('nama_obat'),
                            ])
                        >
                        @error('nama_obat')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="kategori_id" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Kategori Obat <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="kategori_id"
                            name="kategori_id"
                            required
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('kategori_id'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('kategori_id'),
                            ])
                        >
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoriOptions as $kat)
                                <option value="{{ $kat->id }}" @selected((string) old('kategori_id') === (string) $kat->id)>
                                    {{ $kat->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="satuan_id" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Satuan Obat <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="satuan_id"
                            name="satuan_id"
                            required
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('satuan_id'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('satuan_id'),
                            ])
                        >
                            <option value="">-- Pilih Satuan --</option>
                            @foreach ($satuanOptions as $sat)
                                <option value="{{ $sat->id }}" @selected((string) old('satuan_id') === (string) $sat->id)>
                                    {{ $sat->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('satuan_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="harga" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Harga Satuan (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="harga"
                            name="harga"
                            type="number"
                            min="0"
                            step="1"
                            value="{{ old('harga', 0) }}"
                            required
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('harga'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('harga'),
                            ])
                        >
                        @error('harga')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stok_minimum" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Stok Minimum <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="stok_minimum"
                            name="stok_minimum"
                            type="number"
                            min="0.01"
                            step="0.01"
                            value="{{ old('stok_minimum', 10) }}"
                            required
                            @class([
                                'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('stok_minimum'),
                                'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('stok_minimum'),
                            ])
                        >
                        @error('stok_minimum')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Deskripsi
                    </label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="3"
                        placeholder="Indikasi, komposisi singkat, atau catatan penyimpanan obat..."
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('deskripsi'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('deskripsi'),
                        ])
                    >{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-2.5 border-t border-[#E2E8F0] pt-5 sm:flex-row sm:items-center sm:justify-end">
                    <a
                        href="{{ route('obat.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2.5 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A] sm:w-auto sm:py-2"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-[#6D28D9] px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:w-auto sm:py-2"
                    >
                        Simpan Obat
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
