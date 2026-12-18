@extends('layouts.print')

@section('title', 'Laporan Mutasi Stok')
@section('back_url', route('laporan.mutasi', array_filter(['tipe' => $tipe, 'tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai, 'search' => $search])))
@section('report_code', 'LAP-MUTASI-' . now()->format('Ymd'))
@section('report_title', 'LAPORAN MUTASI STOK OBAT HEWAN (MASUK & KELUAR)')
@section('report_meta')
    Tipe: {{ $tipe !== '' ? strtoupper($tipe) : 'SEMUA TIPE' }}
    &middot; Periode: {{ $tanggalMulai !== '' ? $tanggalMulai : 'Awal' }} s/d {{ $tanggalSelesai !== '' ? $tanggalSelesai : 'Sekarang' }}
@endsection

@section('content')
    <div class="mb-5 grid grid-cols-3 gap-3 text-[12px]">
        <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
            <p class="text-[#64748B]">Total Stok Masuk</p>
            <p class="mt-1 text-base font-bold text-emerald-700">+@qty($totalMasuk) Unit</p>
        </div>
        <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
            <p class="text-[#64748B]">Total Stok Keluar</p>
            <p class="mt-1 text-base font-bold text-[#6D28D9]">-@qty($totalKeluar) Unit</p>
        </div>
        <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
            <p class="text-[#64748B]">Selisih Bersih</p>
            <p class="mt-1 text-base font-bold text-[#0F172A]">@qty($selisih) Unit</p>
        </div>
    </div>

    <table class="w-full border-collapse border border-[#CBD5E1] text-left text-[12px]">
        <thead>
            <tr class="bg-[#F1F5F9] text-[11px] font-semibold text-[#0F172A] uppercase">
                <th class="border border-[#CBD5E1] px-2.5 py-2 text-center">No</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Tanggal</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2 text-center">Tipe</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Obat Hewan</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Nomor Batch</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2 text-right">Jumlah</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Keterangan</th>
                <th class="border border-[#CBD5E1] px-2.5 py-2">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mutasiList as $index => $mutasi)
                @php $isMasuk = $mutasi->tipe === 'masuk'; @endphp
                <tr>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 text-center">{{ $index + 1 }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2">{{ $mutasi->tanggal->format('d/m/Y') }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 text-center font-semibold uppercase">{{ $mutasi->tipe }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2">
                        <span class="font-medium">{{ $mutasi->obat?->nama_obat ?? '-' }}</span>
                        <span class="block text-[10.5px] text-[#64748B]">{{ $mutasi->obat?->kode_obat }}</span>
                    </td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 font-mono">{{ $mutasi->nomor_batch }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2 text-right font-semibold">
                        {{ $isMasuk ? '+' : '-' }}@qty($mutasi->jumlah) {{ $mutasi->obat?->satuan?->nama }}
                    </td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2">{{ $mutasi->keterangan ?: '-' }}</td>
                    <td class="border border-[#CBD5E1] px-2.5 py-2">{{ $mutasi->user?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="border border-[#CBD5E1] px-3 py-6 text-center text-[#64748B]">Tidak ada data mutasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
