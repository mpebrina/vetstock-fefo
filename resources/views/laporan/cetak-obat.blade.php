@extends('layouts.print')

@section('title', 'Laporan Data Obat')
@section('back_url', route('laporan.obat', array_filter(['kategori_id' => $kategoriId, 'satuan_id' => $satuanId])))
@section('report_code', 'LAP-OBAT-' . now()->format('Ymd'))
@section('report_title', 'LAPORAN DATA OBAT HEWAN')
@section('report_meta')
    Kategori: {{ $selectedKategori?->nama ?? 'Semua Kategori' }} &middot; Satuan: {{ $selectedSatuan?->nama ?? 'Semua Satuan' }}
@endsection

@section('content')
    <div class="mb-5 grid grid-cols-3 gap-3 text-[12.5px]">
        <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
            <p class="text-[#64748B]">Total Jenis Obat</p>
            <p class="mt-1 text-base font-bold text-[#0F172A]">{{ $obatList->count() }} Item</p>
        </div>
        <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
            <p class="text-[#64748B]">Total Stok Layak Pakai</p>
            <p class="mt-1 text-base font-bold text-[#0F172A]">@qty($totalStokLayak) Unit</p>
        </div>
        <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
            <p class="text-[#64748B]">Estimasi Nilai Aset</p>
            <p class="mt-1 text-base font-bold text-[#0F172A]">Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}</p>
        </div>
    </div>

    <table class="w-full border-collapse border border-[#CBD5E1] text-left text-[12px]">
        <thead>
            <tr class="bg-[#F1F5F9] text-[11px] font-semibold text-[#0F172A] uppercase">
                <th class="border border-[#CBD5E1] px-3 py-2 text-center">No</th>
                <th class="border border-[#CBD5E1] px-3 py-2">Kode</th>
                <th class="border border-[#CBD5E1] px-3 py-2">Nama Obat</th>
                <th class="border border-[#CBD5E1] px-3 py-2">Kategori</th>
                <th class="border border-[#CBD5E1] px-3 py-2">Satuan</th>
                <th class="border border-[#CBD5E1] px-3 py-2 text-right">Harga</th>
                <th class="border border-[#CBD5E1] px-3 py-2 text-right">Stok Layak</th>
                <th class="border border-[#CBD5E1] px-3 py-2 text-right">Nilai Aset</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($obatList as $index => $obat)
                @php
                    $layak = round((float) ($obat->stok_layak_sum ?? 0), 2);
                    $nilai = round($layak * (float) $obat->harga, 2);
                @endphp
                <tr>
                    <td class="border border-[#CBD5E1] px-3 py-2 text-center">{{ $index + 1 }}</td>
                    <td class="border border-[#CBD5E1] px-3 py-2 font-mono">{{ $obat->kode_obat }}</td>
                    <td class="border border-[#CBD5E1] px-3 py-2 font-medium">{{ $obat->nama_obat }}</td>
                    <td class="border border-[#CBD5E1] px-3 py-2">{{ $obat->kategori?->nama }}</td>
                    <td class="border border-[#CBD5E1] px-3 py-2">{{ $obat->satuan?->nama }}</td>
                    <td class="border border-[#CBD5E1] px-3 py-2 text-right">Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}</td>
                    <td class="border border-[#CBD5E1] px-3 py-2 text-right font-semibold">@qty($layak)</td>
                    <td class="border border-[#CBD5E1] px-3 py-2 text-right">Rp {{ number_format($nilai, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="border border-[#CBD5E1] px-3 py-6 text-center text-[#64748B]">Tidak ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
