@extends('layouts.app')

@section('title', 'Riwayat Mutasi Stok')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="hidden sm:inline">Persediaan</span>
    <svg class="hidden h-3.5 w-3.5 shrink-0 text-[#CBD5E1] sm:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Riwayat Mutasi</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Riwayat Mutasi Stok</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">Log lengkap seluruh transaksi stok masuk dan stok keluar berbasis FEFO.</p>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0 sm:items-center">
            <a
                href="{{ route('stok.masuk.create') }}"
                class="inline-flex items-center justify-center rounded-full bg-[#6D28D9] px-4 py-2 text-[12.5px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:text-[13px]"
            >
                + Stok Masuk
            </a>
            <a
                href="{{ route('stok.keluar.create') }}"
                class="inline-flex items-center justify-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-4 py-2 text-[12.5px] font-medium text-[#6D28D9] transition-colors hover:bg-[#EDE9FE] sm:text-[13px]"
            >
                Stok Keluar FEFO
            </a>
        </div>
    </div>

    {{-- Summary Strip --}}
    <div class="mb-5 grid grid-cols-2 gap-3 sm:mb-6 sm:gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Total Transaksi</p>
            <p class="mt-2 text-2xl font-semibold text-[#0F172A]">{{ number_format($totalTransaksi, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Total Stok Masuk</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-700">+{{ number_format($totalMasuk, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Total Stok Keluar</p>
            <p class="mt-2 text-2xl font-semibold text-[#6D28D9]">-{{ number_format($totalKeluar, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Selisih Bersih</p>
            <p class="mt-2 text-2xl font-semibold text-[#0F172A]">{{ number_format($selisih, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        {{-- Filter Bar --}}
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('mutasi.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center">
                <div class="relative sm:col-span-2 lg:min-w-[220px] lg:max-w-xs lg:flex-1">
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
                        placeholder="Cari obat, kode, atau nomor batch..."
                        class="block w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] py-2 pr-4 pl-10 text-[13px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                    >
                </div>

                <select
                    name="tipe"
                    aria-label="Filter Tipe Mutasi"
                    class="w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15 lg:w-auto"
                >
                    <option value="">Semua Tipe</option>
                    <option value="masuk" @selected($tipe === 'masuk')>Stok Masuk</option>
                    <option value="keluar" @selected($tipe === 'keluar')>Stok Keluar</option>
                </select>

                <input
                    type="date"
                    name="tanggal_mulai"
                    value="{{ $tanggalMulai }}"
                    aria-label="Tanggal Mulai"
                    class="w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15 lg:w-auto"
                >

                <input
                    type="date"
                    name="tanggal_selesai"
                    value="{{ $tanggalSelesai }}"
                    aria-label="Tanggal Selesai"
                    class="w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15 lg:w-auto"
                >

                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                    <button
                        type="submit"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] lg:flex-none"
                    >
                        Filter
                    </button>

                    @if ($search !== '' || $tipe !== '' || $tanggalMulai !== '' || $tanggalSelesai !== '')
                        <a
                            href="{{ route('mutasi.index') }}"
                            class="inline-flex items-center justify-center rounded-full border border-[#E2E8F0] px-3.5 py-2 text-[12.5px] font-medium text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A] lg:border-transparent"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($mutasiList->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-[14px] font-medium text-[#334155]">Riwayat mutasi tidak ditemukan</p>
                <p class="mt-1 text-[12.5px] text-[#64748B]">Ubah kata kunci pencarian, tipe mutasi, atau rentang tanggal.</p>
            </div>
        @else
            {{-- Mobile Cards (< md) --}}
            <div class="divide-y divide-[#E2E8F0] md:hidden">
                @foreach ($mutasiList as $mutasi)
                    @php $isMasuk = $mutasi->tipe === 'masuk'; @endphp
                    <div class="space-y-2 p-4 text-[12.5px]">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-[13.5px] font-semibold text-[#0F172A]">{{ $mutasi->obat?->nama_obat ?? '-' }}</p>
                                <p class="font-mono text-[11.5px] text-[#64748B]">Batch {{ $mutasi->nomor_batch }} &middot; Exp {{ $mutasi->tanggal_expired->format('d M Y') }}</p>
                            </div>
                            <span
                                @class([
                                    'inline-flex shrink-0 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold',
                                    'border-emerald-200 bg-emerald-50 text-emerald-700' => $isMasuk,
                                    'border-[#DDD6FE] bg-[#F5F3FF] text-[#6D28D9]' => ! $isMasuk,
                                ])
                            >
                                {{ $isMasuk ? '+' : '-' }}{{ number_format($mutasi->jumlah, 0, ',', '.') }} {{ $mutasi->obat?->satuan?->nama }}
                            </span>
                        </div>
                        @if ($mutasi->keterangan)
                            <p class="text-[#475569]">{{ $mutasi->keterangan }}</p>
                        @endif
                        <div class="flex items-center justify-between text-[11.5px] text-[#94A3B8]">
                            <span>{{ $mutasi->tanggal->format('d M Y') }}</span>
                            <span>{{ $mutasi->user?->name ?? '-' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[820px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Obat Hewan</th>
                            <th class="px-4 py-3">Nomor Batch</th>
                            <th class="px-4 py-3">Expired</th>
                            <th class="px-4 py-3 text-right">Jumlah</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-6 py-3">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($mutasiList as $mutasi)
                            @php $isMasuk = $mutasi->tipe === 'masuk'; @endphp
                            <tr class="transition-colors hover:bg-[#F8FAFC]/80">
                                <td class="whitespace-nowrap px-6 py-3.5 text-[#475569]">
                                    {{ $mutasi->tanggal->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($isMasuk)
                                        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11.5px] font-medium text-emerald-700">Masuk</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11.5px] font-medium text-[#6D28D9]">Keluar</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($mutasi->obat)
                                        <a href="{{ route('obat.show', $mutasi->obat) }}" class="font-medium text-[#0F172A] hover:text-[#6D28D9]">
                                            {{ $mutasi->obat->nama_obat }}
                                        </a>
                                        <p class="text-[11.5px] text-[#64748B]">{{ $mutasi->obat->kode_obat }}</p>
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-mono text-[12.5px] text-[#334155]">
                                    {{ $mutasi->nomor_batch }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-[#475569]">
                                    {{ $mutasi->tanggal_expired->format('d M Y') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold {{ $isMasuk ? 'text-emerald-700' : 'text-[#6D28D9]' }}">
                                    {{ $isMasuk ? '+' : '-' }}{{ number_format($mutasi->jumlah, 0, ',', '.') }}
                                    <span class="font-normal text-[#64748B]">{{ $mutasi->obat?->satuan?->nama }}</span>
                                </td>
                                <td class="max-w-xs px-4 py-3.5 text-[#475569]">
                                    {{ $mutasi->keterangan ?: '—' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-[#64748B]">
                                    {{ $mutasi->user?->name ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($mutasiList->hasPages())
                <div class="border-t border-[#E2E8F0] px-4 py-4 sm:px-6">
                    {{ $mutasiList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
