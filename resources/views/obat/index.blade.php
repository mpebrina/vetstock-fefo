@extends('layouts.app')

@section('title', 'Data Obat')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="hidden sm:inline">Persediaan</span>
    <svg class="hidden h-3.5 w-3.5 shrink-0 text-[#CBD5E1] sm:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Data Obat</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Data Obat Hewan</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">Kelola master data obat hewan lengkap dengan kategori, satuan, harga, dan stok minimum.</p>
        </div>

        <a
            href="{{ route('obat.create') }}"
            class="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-[#6D28D9] px-4 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:w-auto sm:py-2"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="M12 5v14" />
            </svg>
            <span>Tambah Obat</span>
        </a>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        {{-- Responsive Search & Filter Bar --}}
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('obat.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center">
                <div class="relative sm:col-span-2 lg:min-w-[240px] lg:max-w-xs lg:flex-1">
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
                        placeholder="Cari kode atau nama obat..."
                        class="block w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] py-2 pr-4 pl-10 text-[13px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                    >
                </div>

                <select
                    name="kategori_id"
                    aria-label="Filter Kategori"
                    class="w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15 lg:w-auto"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriOptions as $kat)
                        <option value="{{ $kat->id }}" @selected((string) $kategoriId === (string) $kat->id)>
                            {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>

                <select
                    name="satuan_id"
                    aria-label="Filter Satuan"
                    class="w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15 lg:w-auto"
                >
                    <option value="">Semua Satuan</option>
                    @foreach ($satuanOptions as $sat)
                        <option value="{{ $sat->id }}" @selected((string) $satuanId === (string) $sat->id)>
                            {{ $sat->nama }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                    <button
                        type="submit"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] lg:flex-none"
                    >
                        Terapkan
                    </button>

                    @if ($search !== '' || ($kategoriId !== null && $kategoriId !== '') || ($satuanId !== null && $satuanId !== ''))
                        <a
                            href="{{ route('obat.index') }}"
                            class="inline-flex items-center justify-center rounded-full border border-[#E2E8F0] px-3.5 py-2 text-[12.5px] font-medium text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A] lg:border-transparent"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($obatList->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-[14px] font-medium text-[#334155]">Data obat tidak ditemukan</p>
                <p class="mt-1 text-[12.5px] text-[#64748B]">Sesuaikan pencarian/filter atau tambahkan data obat baru.</p>
            </div>
        @else
            {{-- Mobile Card List (< md) --}}
            <div class="divide-y divide-[#E2E8F0] md:hidden">
                @foreach ($obatList as $obat)
                    @php
                        $stokLayak = (int) ($obat->stok_layak_sum ?? 0);
                        $stokExpired = (int) ($obat->stok_expired_sum ?? 0);
                    @endphp
                    <div class="space-y-3 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-mono text-[11.5px] font-medium text-[#64748B]">{{ $obat->kode_obat }}</span>
                                    <span class="rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2 py-0.5 text-[10.5px] font-medium text-[#6D28D9]">
                                        {{ $obat->kategori?->nama }}
                                    </span>
                                </div>
                                <a href="{{ route('obat.show', $obat) }}" class="mt-1 block truncate text-[14px] font-semibold text-[#0F172A] hover:text-[#6D28D9]">
                                    {{ $obat->nama_obat }}
                                </a>
                            </div>

                            @if ($stokLayak <= 0)
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                    Habis
                                </span>
                            @elseif ($stokLayak <= $obat->stok_minimum)
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                    Menipis
                                </span>
                            @else
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Tersedia
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-[12px]">
                            <div>
                                <p class="text-[10.5px] text-[#64748B]">Harga / {{ $obat->satuan?->nama }}</p>
                                <p class="font-semibold text-[#0F172A]">Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10.5px] text-[#64748B]">Stok Layak (Min {{ $obat->stok_minimum }})</p>
                                <p class="font-semibold text-[#0F172A]">
                                    {{ number_format($stokLayak, 0, ',', '.') }} {{ $obat->satuan?->nama }}
                                    @if ($stokExpired > 0)
                                        <span class="font-normal text-red-600">({{ $stokExpired }} exp)</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2">
                            <a
                                href="{{ route('obat.show', $obat) }}"
                                class="inline-flex items-center gap-1 rounded-full border border-[#E2E8F0] bg-white px-3 py-1.5 text-[12px] font-medium text-[#475569] hover:border-[#DDD6FE] hover:text-[#6D28D9]"
                            >
                                Detail
                            </a>
                            <a
                                href="{{ route('obat.edit', $obat) }}"
                                class="inline-flex items-center gap-1 rounded-full border border-[#E2E8F0] bg-white px-3 py-1.5 text-[12px] font-medium text-[#475569] hover:border-[#DDD6FE] hover:text-[#6D28D9]"
                            >
                                Edit
                            </a>
                            <form
                                method="POST"
                                action="{{ route('obat.destroy', $obat) }}"
                                onsubmit="return confirm('Hapus obat {{ addslashes($obat->nama_obat) }}?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-[#E2E8F0] bg-white px-3 py-1.5 text-[12px] font-medium text-red-600 hover:border-red-200 hover:bg-red-50"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop/Tablet Table (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[780px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                            <th class="px-6 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Obat</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Satuan</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-4 py-3 text-right">Stok Layak</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($obatList as $obat)
                            @php
                                $stokLayak = (int) ($obat->stok_layak_sum ?? 0);
                                $stokExpired = (int) ($obat->stok_expired_sum ?? 0);
                            @endphp
                            <tr class="transition-colors hover:bg-[#F8FAFC]/80">
                                <td class="px-6 py-3.5 font-mono text-[12.5px] font-medium text-[#475569]">
                                    {{ $obat->kode_obat }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('obat.show', $obat) }}" class="font-medium text-[#0F172A] hover:text-[#6D28D9]">
                                        {{ $obat->nama_obat }}
                                    </a>
                                    @if ($obat->deskripsi)
                                        <p class="max-w-xs truncate text-[11.5px] text-[#64748B]">{{ $obat->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11.5px] font-medium text-[#6D28D9]">
                                        {{ $obat->kategori?->nama }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-[#475569]">
                                    {{ $obat->satuan?->nama }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-medium text-[#0F172A]">
                                    Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <p class="font-semibold text-[#0F172A]">{{ number_format($stokLayak, 0, ',', '.') }}</p>
                                    <p class="text-[11px] text-[#64748B]">
                                        Min: {{ $obat->stok_minimum }}
                                        @if ($stokExpired > 0)
                                            &middot; <span class="text-red-600">{{ $stokExpired }} exp</span>
                                        @endif
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if ($stokLayak <= 0)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11.5px] font-medium text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                            Habis
                                        </span>
                                    @elseif ($stokLayak <= $obat->stok_minimum)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11.5px] font-medium text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Menipis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11.5px] font-medium text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Tersedia
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('obat.show', $obat) }}"
                                            title="Detail"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#475569] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]"
                                        >
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
                                        <a
                                            href="{{ route('obat.edit', $obat) }}"
                                            title="Edit"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#475569] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]"
                                        >
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                            </svg>
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('obat.destroy', $obat) }}"
                                            onsubmit="return confirm('Hapus obat {{ addslashes($obat->nama_obat) }}?');"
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

            @if ($obatList->hasPages())
                <div class="border-t border-[#E2E8F0] px-4 py-4 sm:px-6">
                    {{ $obatList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
