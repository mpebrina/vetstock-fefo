@extends('layouts.app')

@section('title', 'Laporan Mutasi Stok')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('laporan.index') }}" class="shrink-0 hover:text-[#6D28D9]">Laporan</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Mutasi Stok</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Laporan Mutasi Stok</h1>
        </div>
        <a
            href="{{ route('laporan.mutasi.cetak', array_filter(['tipe' => $tipe, 'tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai, 'search' => $search])) }}"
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

    {{-- Summary Strip --}}
    <div class="mb-5 grid grid-cols-1 gap-3 sm:mb-6 sm:grid-cols-3 sm:gap-4">
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Total Stok Masuk</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-700">+@qty($totalMasuk)</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Total Stok Keluar</p>
            <p class="mt-2 text-2xl font-semibold text-[#6D28D9]">-@qty($totalKeluar)</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Selisih Bersih</p>
            <p class="mt-2 text-2xl font-semibold text-[#0F172A]">@qty($selisih)</p>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('laporan.mutasi') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari obat atau nomor batch..."
                    class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-2 text-[13px] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#6D28D9] focus:bg-white focus:outline-none sm:col-span-2 lg:w-56"
                >

                <select name="tipe" aria-label="Filter Tipe" class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] focus:border-[#6D28D9] focus:bg-white focus:outline-none">
                    <option value="">Semua Tipe</option>
                    <option value="masuk" @selected($tipe === 'masuk')>Stok Masuk</option>
                    <option value="keluar" @selected($tipe === 'keluar')>Stok Keluar</option>
                </select>

                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" aria-label="Tanggal Mulai" class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] focus:border-[#6D28D9] focus:bg-white focus:outline-none">
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" aria-label="Tanggal Selesai" class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] focus:border-[#6D28D9] focus:bg-white focus:outline-none">

                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                    <button type="submit" class="flex-1 cursor-pointer rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] lg:flex-none">Terapkan</button>
                    @if ($tipe !== '' || $tanggalMulai !== '' || $tanggalSelesai !== '' || $search !== '')
                        <a href="{{ route('laporan.mutasi') }}" class="rounded-full px-3 py-2 text-[12.5px] font-medium text-[#64748B] hover:text-[#0F172A]">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-[13px]">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Obat Hewan</th>
                        <th class="px-4 py-3">Nomor Batch</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-6 py-3">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($mutasiList as $mutasi)
                        @php $isMasuk = $mutasi->tipe === 'masuk'; @endphp
                        <tr class="hover:bg-[#F8FAFC]/80">
                            <td class="whitespace-nowrap px-6 py-3 text-[#475569]">{{ $mutasi->tanggal->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($isMasuk)
                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Masuk</span>
                                @else
                                    <span class="inline-flex rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11px] font-medium text-[#6D28D9]">Keluar</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium text-[#0F172A]">
                                {{ $mutasi->obat?->nama_obat ?? '-' }}
                                <span class="block text-[11px] font-normal text-[#64748B]">{{ $mutasi->obat?->kode_obat }}</span>
                            </td>
                            <td class="px-4 py-3 font-mono text-[12.5px] text-[#334155]">{{ $mutasi->nomor_batch }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-semibold {{ $isMasuk ? 'text-emerald-700' : 'text-[#6D28D9]' }}">
                                {{ $isMasuk ? '+' : '-' }}@qty($mutasi->jumlah) {{ $mutasi->obat?->satuan?->nama }}
                            </td>
                            <td class="max-w-xs px-4 py-3 text-[#475569]">{{ $mutasi->keterangan ?: '—' }}</td>
                            <td class="whitespace-nowrap px-6 py-3 text-[#64748B]">{{ $mutasi->user?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-[#64748B]">Tidak ada data mutasi stok sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
