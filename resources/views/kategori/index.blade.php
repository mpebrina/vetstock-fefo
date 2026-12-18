@extends('layouts.app')

@section('title', 'Kategori Obat')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="hidden sm:inline">Persediaan</span>
    <svg class="hidden h-3.5 w-3.5 shrink-0 text-[#CBD5E1] sm:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Kategori Obat</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Kategori Obat</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">Kelola pengelompokan jenis obat hewan untuk memudahkan pencarian dan pelaporan.</p>
        </div>
        <a
            href="{{ route('kategori.create') }}"
            class="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-[#6D28D9] px-4 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:w-auto sm:py-2"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="M12 5v14" />
            </svg>
            <span>Tambah Kategori</span>
        </a>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        {{-- Search Bar --}}
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('kategori.index') }}" class="flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
                <div class="relative flex-1 sm:min-w-[240px] sm:max-w-sm">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#94A3B8]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau deskripsi kategori..."
                        class="block w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] py-2 pr-4 pl-10 text-[13px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                    >
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] sm:flex-none"
                    >
                        Cari
                    </button>

                    @if ($search !== '')
                        <a
                            href="{{ route('kategori.index') }}"
                            class="inline-flex items-center justify-center rounded-full border border-[#E2E8F0] px-3.5 py-2 text-[12.5px] font-medium text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A] sm:border-transparent"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($kategoriList->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-[14px] font-medium text-[#334155]">Data kategori obat tidak ditemukan</p>
                <p class="mt-1 text-[12.5px] text-[#64748B]">
                    {{ $search !== '' ? 'Coba kata kunci pencarian lain.' : 'Tambahkan kategori obat baru untuk memulai.' }}
                </p>
            </div>
        @else
            {{-- Mobile Card List (< sm) --}}
            <div class="divide-y divide-[#E2E8F0] sm:hidden">
                @foreach ($kategoriList as $kategori)
                    <div class="space-y-2.5 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <a href="{{ route('kategori.show', $kategori) }}" class="text-[14px] font-semibold text-[#0F172A] hover:text-[#6D28D9]">
                                {{ $kategori->nama }}
                            </a>
                            <span class="inline-flex shrink-0 items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11px] font-medium text-[#6D28D9]">
                                {{ $kategori->obat_count }} obat
                            </span>
                        </div>
                        <p class="text-[12.5px] text-[#64748B]">{{ $kategori->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <a href="{{ route('kategori.show', $kategori) }}" class="rounded-full border border-[#E2E8F0] bg-white px-3 py-1.5 text-[12px] font-medium text-[#475569] hover:border-[#DDD6FE] hover:text-[#6D28D9]">Detail</a>
                            <a href="{{ route('kategori.edit', $kategori) }}" class="rounded-full border border-[#E2E8F0] bg-white px-3 py-1.5 text-[12px] font-medium text-[#475569] hover:border-[#DDD6FE] hover:text-[#6D28D9]">Edit</a>
                            <form method="POST" action="{{ route('kategori.destroy', $kategori) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($kategori->nama) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer rounded-full border border-[#E2E8F0] bg-white px-3 py-1.5 text-[12px] font-medium text-red-600 hover:border-red-200 hover:bg-red-50">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop/Tablet Table (>= sm) --}}
            <div class="hidden overflow-x-auto sm:block">
                <table class="w-full min-w-[600px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                            <th class="px-6 py-3">Nama Kategori</th>
                            <th class="px-4 py-3">Deskripsi</th>
                            <th class="px-4 py-3 text-center">Jumlah Obat</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($kategoriList as $kategori)
                            <tr class="transition-colors hover:bg-[#F8FAFC]/80">
                                <td class="px-6 py-3.5 font-medium text-[#0F172A]">
                                    <a href="{{ route('kategori.show', $kategori) }}" class="hover:text-[#6D28D9]">
                                        {{ $kategori->nama }}
                                    </a>
                                </td>
                                <td class="max-w-md px-4 py-3.5 text-[#475569]">
                                    {{ $kategori->deskripsi ?: '—' }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="inline-flex items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11.5px] font-medium text-[#6D28D9]">
                                        {{ $kategori->obat_count }} obat
                                    </span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('kategori.show', $kategori) }}"
                                            title="Detail"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#475569] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]"
                                        >
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
                                        <a
                                            href="{{ route('kategori.edit', $kategori) }}"
                                            title="Edit"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#475569] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]"
                                        >
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                            </svg>
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('kategori.destroy', $kategori) }}"
                                            onsubmit="return confirm('Hapus kategori {{ addslashes($kategori->nama) }}?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Hapus"
                                                class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#475569] transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($kategoriList->hasPages())
                <div class="border-t border-[#E2E8F0] px-4 py-4 sm:px-6">
                    {{ $kategoriList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
