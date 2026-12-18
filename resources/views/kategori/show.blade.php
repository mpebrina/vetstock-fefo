@extends('layouts.app')

@section('title', 'Detail Kategori: ' . $kategori->nama)

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('kategori.index') }}" class="shrink-0 hover:text-[#6D28D9]">Kategori Obat</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">{{ $kategori->nama }}</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">{{ $kategori->nama }}</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">{{ $kategori->deskripsi ?: 'Tidak ada deskripsi kategori.' }}</p>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0 sm:items-center">
            <a
                href="{{ route('kategori.edit', $kategori) }}"
                class="inline-flex items-center justify-center rounded-full bg-[#6D28D9] px-4 py-2 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6]"
            >
                Edit Kategori
            </a>
            <a
                href="{{ route('kategori.index') }}"
                class="inline-flex items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC]"
            >
                Kembali
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        <div class="border-b border-[#E2E8F0] px-4 py-4 sm:px-6">
            <h2 class="text-[15px] font-semibold text-[#0F172A]">Daftar Obat dalam Kategori Ini ({{ $obatList->total() }})</h2>
        </div>

        @if ($obatList->isEmpty())
            <div class="px-6 py-10 text-center text-[13px] text-[#64748B]">
                Belum ada obat yang terdaftar pada kategori ini.
            </div>
        @else
            {{-- Mobile Card List (< sm) --}}
            <div class="divide-y divide-[#E2E8F0] sm:hidden">
                @foreach ($obatList as $obat)
                    <div class="space-y-1.5 p-4 text-[12.5px]">
                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('obat.show', $obat) }}" class="truncate font-semibold text-[#0F172A] hover:text-[#6D28D9]">{{ $obat->nama_obat }}</a>
                            <span class="shrink-0 font-mono text-[11.5px] text-[#64748B]">{{ $obat->kode_obat }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[#475569]">
                            <span>Rp {{ number_format((float) $obat->harga, 0, ',', '.') }} / {{ $obat->satuan?->nama }}</span>
                            <span class="font-semibold text-[#0F172A]">Stok: {{ number_format((int) ($obat->stok_layak_sum ?? 0), 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table (>= sm) --}}
            <div class="hidden overflow-x-auto sm:block">
                <table class="w-full min-w-[540px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                            <th class="px-6 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Obat</th>
                            <th class="px-4 py-3">Satuan</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-6 py-3 text-right">Stok Layak</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($obatList as $obat)
                            <tr class="hover:bg-[#F8FAFC]/80">
                                <td class="px-6 py-3.5 font-mono text-[12.5px] text-[#475569]">{{ $obat->kode_obat }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A]">
                                    <a href="{{ route('obat.show', $obat) }}" class="hover:text-[#6D28D9]">{{ $obat->nama_obat }}</a>
                                </td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $obat->satuan?->nama }}</td>
                                <td class="px-4 py-3.5 text-right text-[#0F172A]">Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-3.5 text-right font-medium text-[#0F172A]">{{ number_format((int) ($obat->stok_layak_sum ?? 0), 0, ',', '.') }}</td>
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
