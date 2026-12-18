@extends('layouts.app')

@section('title', 'Tambah Kategori Obat')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('kategori.index') }}" class="hover:text-[#6D28D9]">Kategori Obat</a>
    <svg class="h-3.5 w-3.5 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="font-medium text-[#334155]">Tambah</span>
@endsection

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-5 sm:mb-6">
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Tambah Kategori Obat</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">Buat kategori baru untuk mengelompokkan obat hewan di VetStock.</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:rounded-3xl sm:p-8">
            <form method="POST" action="{{ route('kategori.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="nama" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        value="{{ old('nama') }}"
                        required
                        autofocus
                        placeholder="Contoh: Antibiotik"
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('nama'),
                        ])
                    >
                    @error('nama')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deskripsi" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Deskripsi
                    </label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="3"
                        placeholder="Keterangan singkat mengenai kegunaan kategori obat ini..."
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
                        href="{{ route('kategori.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2.5 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A] sm:w-auto sm:py-2"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-[#6D28D9] px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:w-auto sm:py-2"
                    >
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
