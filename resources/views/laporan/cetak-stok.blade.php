@extends('layouts.print')

@section('title', 'Laporan Stok & Status Kedaluwarsa')
@section('back_url', route('laporan.stok', array_filter(['status' => $status, 'kategori_id' => $kategoriId])))
@section('report_code', 'LAP-STOK-' . now()->format('Ymd'))
@section('report_title', 'LAPORAN STOK & MONITORING KEDALUWARSA OBAT HEWAN')
@section('report_meta')
    Status: {{ strtoupper($status) }} &middot; Kategori: {{ $selectedKategori?->nama ?? 'Semua Kategori' }}
@endsection

@section('content')
    <div class="mb-5 grid grid-cols-3 gap-3 text-[12px]">
        <div class="rounded-xl border border-red-200 bg-red-50/50 p-3">
            <p class="text-red-700">Sudah Expired</p>
            <p class="mt-1 text-base font-bold text-red-700">{{ $ringkasan['expired_batch'] }} Batch (@qty($ringkasan['expired_qty']) unit)</p>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-3">
            <p class="text-amber-700">Hampir Expired (&le;30 Hari)</p>
            <p class="mt-1 text-base font-bold text-amber-700">{{ $ringkasan['warning_batch'] }} Batch (@qty($ringkasan['warning_qty']) unit)</p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-3">
            <p class="text-emerald-700">Aman (&gt;30 Hari)</p>
            <p class="mt-1 text-base font-bold text-emerald-700">{{ $ringkasan['aman_batch'] }} Batch (@qty($ringkasan['aman_qty']) unit)</p>
        </div>
    </div>

    <table class="w-full border-collapse border border-[#CBD5E1] text-left text-[12px]">
        <thead>
            <tr class="bg-[#F1F5F9] text-[11px] font-semibold text-[#0F172A] uppercase">
                <th class="border border-[#CBD5E1] px-2.5 py-2 text-center">No</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Kode &amp; Nama Obat</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Nomor Batch</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Tgl Masuk</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Tgl Expired</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2 text-right">Stok</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2 text-center">Sisa Hari</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2 text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($batches as $index => $batch)
                @php
                    $sisaHari = $batch->sisa_hari;
                    $badge = $batch->status_kedaluwarsa;
                @endphp
                <tr>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 text-center">{{ $index + 1 }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2">
                        <span class="font-medium">{{ $batch->obat->nama_obat }}</span>
                        <span class="block text-[10.5px] text-[#64748B]">{{ $batch->obat->kode_obat }} &middot; {{ $batch->obat->kategori?->nama }}</span>
                    </td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 font-mono">{{ $batch->nomor_batch }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2">{{ $batch->tanggal_masuk->format('d/m/Y') }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 font-medium">{{ $batch->tanggal_expired->format('d/m/Y') }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 text-right font-semibold">@qty($batch->jumlah) {{ $batch->obat->satuan?->nama }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 text-center">
                        {{ $sisaHari <= 0 ? 'Lewat ' . abs($sisaHari) . ' hr' : $sisaHari . ' hr' }}
                    </td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 text-center font-semibold uppercase">{{ $badge }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="border border-[#CBD5E1] px-3 py-6 text-center text-[#64748B]">Tidak ada data batch.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
