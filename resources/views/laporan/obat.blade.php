@extends('layouts.app')

@section('title', 'Laporan Data Obat')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('laporan.index') }}" class="shrink-0 hover:text-[#6D28D9]">Laporan</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Data Obat</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Laporan Data Obat</h1>
        </div>
        <a
            href="{{ route('laporan.obat.cetak', array_filter(['kategori_id' => $kategoriId, 'satuan_id' => $satuanId])) }}"
            target="_blank"
            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#6D28D9] px-4 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:w-auto sm:py-2"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                <rect x="6" y="14" width="12" height="8" rx="1" />
            </svg>
            <span>Cetak / Export PDF</span>
        </a>
    </div>

    {{-- Summary --}}
    <div class="mb-5 grid grid-cols-1 gap-3 sm:mb-6 sm:grid-cols-3 sm:gap-4">
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Total Jenis Obat</p>
            <p class="mt-2 text-2xl font-semibold text-[#0F172A]">{{ $obatList->count() }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Total Stok Layak Pakai</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-700">@qty($totalStokLayak)</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Estimasi Nilai Persediaan</p>
            <p class="mt-2 text-2xl font-semibold text-[#6D28D9]">Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('laporan.obat') }}" class="grid grid-cols-1 gap-2.5 sm:flex sm:flex-wrap sm:items-center">
                <select name="kategori_id" aria-label="Filter Kategori" class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] focus:border-[#6D28D9] focus:bg-white focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriOptions as $kat)
                        <option value="{{ $kat->id }}" @selected((string) $kategoriId === (string) $kat->id)>{{ $kat->nama }}</option>
                    @endforeach
                </select>
                <select name="satuan_id" aria-label="Filter Satuan" class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] focus:border-[#6D28D9] focus:bg-white focus:outline-none">
                    <option value="">Semua Satuan</option>
                    @foreach ($satuanOptions as $sat)
                        <option value="{{ $sat->id }}" @selected((string) $satuanId === (string) $sat->id)>{{ $sat->nama }}</option>
                    @endforeach
                </select>
                <button type="submit" class="cursor-pointer rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]">Terapkan</button>
                @if ($kategoriId || $satuanId)
                    <a href="{{ route('laporan.obat') }}" class="rounded-full px-3 py-2 text-center text-[12.5px] font-medium text-[#64748B] hover:text-[#0F172A]">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[740px] text-left text-[13px]">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Obat</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Satuan</th>
                        <th class="px-4 py-3 text-right">Harga</th>
                        <th class="px-4 py-3 text-right">Stok Layak</th>
                        <th class="px-6 py-3 text-right">Nilai Aset</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($obatList as $obat)
                        @php
                            $layak = round((float) ($obat->stok_layak_sum ?? 0), 2);
                            $nilai = round($layak * (float) $obat->harga, 2);
                        @endphp
                        <tr class="hover:bg-[#F8FAFC]/80">
                            <td class="px-6 py-3 font-mono text-[12.5px] text-[#475569]">{{ $obat->kode_obat }}</td>
                            <td class="px-4 py-3 font-medium text-[#0F172A]">{{ $obat->nama_obat }}</td>
                            <td class="px-4 py-3 text-[#475569]">{{ $obat->kategori?->nama }}</td>
                            <td class="px-4 py-3 text-[#475569]">{{ $obat->satuan?->nama }}</td>
                            <td class="px-4 py-3 text-right text-[#0F172A]">Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-[#0F172A]">@qty($layak)</td>
                            <td class="px-6 py-3 text-right font-medium text-[#0F172A]">Rp {{ number_format($nilai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-[#64748B]">Tidak ada data obat sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
