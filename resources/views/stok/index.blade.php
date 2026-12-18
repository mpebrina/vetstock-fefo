@extends('layouts.app')

@section('title', 'Stok Obat')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="hidden sm:inline">Persediaan</span>
    <svg class="hidden h-3.5 w-3.5 shrink-0 text-[#CBD5E1] sm:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Stok Obat</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3.5 sm:mb-6 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Stok Obat per Batch</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">Kelola penerimaan stok masuk dan pengeluaran obat otomatis berbasis prioritas FEFO.</p>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
            <a
                href="{{ route('stok.masuk.create') }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#6D28D9] px-4 py-2 text-[12.5px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:text-[13px]"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14" />
                    <path d="m19 12-7 7-7-7" />
                </svg>
                <span>Stok Masuk</span>
            </a>

            <a
                href="{{ route('stok.keluar.create') }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-4 py-2 text-[12.5px] font-medium text-[#6D28D9] transition-colors hover:bg-[#EDE9FE] sm:text-[13px]"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m5 12 7-7 7 7" />
                    <path d="M12 19V5" />
                </svg>
                <span>Stok Keluar (FEFO)</span>
            </a>

            <a
                href="{{ route('mutasi.index') }}"
                class="col-span-2 inline-flex items-center justify-center gap-1.5 rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[12.5px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] sm:col-span-1 sm:text-[13px]"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                    <path d="M3 3v5h5" />
                    <path d="M12 7v5l4 2" />
                </svg>
                <span>Riwayat Mutasi</span>
            </a>
        </div>
    </div>

    {{-- 3 Summary Cards --}}
    <div class="mb-5 grid grid-cols-1 gap-3 sm:mb-6 sm:grid-cols-3 sm:gap-4">
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Batch Aktif Bersaldo</p>
            <p class="mt-2 text-2xl font-semibold text-[#0F172A]">{{ number_format($totalBatchAktif, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11.5px] text-[#64748B]">Batch dengan jumlah &gt; 0</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Total Stok Layak Pakai</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-700">{{ number_format($totalStokLayak, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11.5px] text-[#64748B]">Tersedia untuk pengeluaran FEFO</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-[#64748B]">Total Stok Expired</p>
            <p class="mt-2 text-2xl font-semibold text-red-600">{{ number_format($totalStokExpired, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11.5px] text-[#64748B]">Otomatis dilewati saat stok keluar</p>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        {{-- Search & Filters --}}
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('stok.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center">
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
                        placeholder="Cari nomor batch atau nama obat..."
                        class="block w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] py-2 pr-4 pl-10 text-[13px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                    >
                </div>

                <select
                    name="obat_id"
                    aria-label="Filter Obat"
                    class="w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15 lg:w-auto"
                >
                    <option value="">Semua Obat</option>
                    @foreach ($obatOptions as $opt)
                        <option value="{{ $opt->id }}" @selected((string) $obatId === (string) $opt->id)>
                            {{ $opt->kode_obat }} — {{ $opt->nama_obat }}
                        </option>
                    @endforeach
                </select>

                <select
                    name="status"
                    aria-label="Filter Status Batch"
                    class="w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15 lg:w-auto"
                >
                    <option value="aktif" @selected($status === 'aktif')>Batch Aktif (Stok &gt; 0)</option>
                    <option value="layak" @selected($status === 'layak')>Layak Pakai (Non-Expired)</option>
                    <option value="warning" @selected($status === 'warning')>Warning (&le; 30 Hari)</option>
                    <option value="expired" @selected($status === 'expired')>Expired</option>
                    <option value="habis" @selected($status === 'habis')>Saldo Habis (0)</option>
                    <option value="semua" @selected($status === 'semua')>Semua Batch</option>
                </select>

                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                    <button
                        type="submit"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] lg:flex-none"
                    >
                        Terapkan
                    </button>

                    @if ($search !== '' || ($obatId !== null && $obatId !== '') || $status !== 'aktif')
                        <a
                            href="{{ route('stok.index') }}"
                            class="inline-flex items-center justify-center rounded-full border border-[#E2E8F0] px-3.5 py-2 text-[12.5px] font-medium text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A] lg:border-transparent"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($stokList->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-[14px] font-medium text-[#334155]">Data batch stok tidak ditemukan</p>
                <p class="mt-1 text-[12.5px] text-[#64748B]">Ubah filter atau catat transaksi stok masuk baru.</p>
            </div>
        @else
            {{-- Mobile Card List (< md) --}}
            <div class="divide-y divide-[#E2E8F0] md:hidden">
                @foreach ($stokList as $batch)
                    @php
                        $sisaHari = $batch->sisa_hari;
                        $statusBadge = $batch->status_kedaluwarsa;
                    @endphp
                    <div class="space-y-2.5 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('obat.show', $batch->obat) }}" class="block truncate text-[14px] font-semibold text-[#0F172A] hover:text-[#6D28D9]">
                                    {{ $batch->obat->nama_obat }}
                                </a>
                                <p class="text-[11.5px] text-[#64748B]">{{ $batch->obat->kode_obat }} &middot; {{ $batch->obat->kategori?->nama }}</p>
                            </div>
                            @if ($batch->jumlah <= 0)
                                <span class="inline-flex shrink-0 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-0.5 text-[11px] font-medium text-[#64748B]">Habis</span>
                            @elseif ($statusBadge === 'expired')
                                <span class="inline-flex shrink-0 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700">Expired</span>
                            @elseif ($statusBadge === 'warning')
                                <span class="inline-flex shrink-0 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700">Warning</span>
                            @else
                                <span class="inline-flex shrink-0 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Aman</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-[12px]">
                            <div>
                                <p class="text-[10.5px] text-[#64748B]">Nomor Batch</p>
                                <p class="font-mono font-medium text-[#0F172A]">{{ $batch->nomor_batch }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10.5px] text-[#64748B]">Saldo Batch</p>
                                <p class="font-semibold text-[#0F172A]">{{ number_format($batch->jumlah, 0, ',', '.') }} {{ $batch->obat->satuan?->nama }}</p>
                            </div>
                            <div>
                                <p class="text-[10.5px] text-[#64748B]">Expired</p>
                                <p class="font-medium text-[#0F172A]">{{ $batch->tanggal_expired->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10.5px] text-[#64748B]">Masuk</p>
                                <p class="text-[#334155]">{{ $batch->tanggal_masuk->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[780px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                            <th class="px-6 py-3">Obat Hewan</th>
                            <th class="px-4 py-3">Nomor Batch</th>
                            <th class="px-4 py-3">Tanggal Masuk</th>
                            <th class="px-4 py-3">Tanggal Expired</th>
                            <th class="px-4 py-3">Sisa Waktu</th>
                            <th class="px-4 py-3 text-right">Saldo</th>
                            <th class="px-6 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($stokList as $batch)
                            @php
                                $sisaHari = $batch->sisa_hari;
                                $statusBadge = $batch->status_kedaluwarsa;
                            @endphp
                            <tr class="transition-colors hover:bg-[#F8FAFC]/80">
                                <td class="px-6 py-3.5">
                                    <a href="{{ route('obat.show', $batch->obat) }}" class="font-medium text-[#0F172A] hover:text-[#6D28D9]">
                                        {{ $batch->obat->nama_obat }}
                                    </a>
                                    <p class="text-[11.5px] text-[#64748B]">{{ $batch->obat->kode_obat }} &middot; {{ $batch->obat->kategori?->nama }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-[12.5px] font-medium text-[#334155]">
                                    {{ $batch->nomor_batch }}
                                </td>
                                <td class="px-4 py-3.5 text-[#475569]">
                                    {{ $batch->tanggal_masuk->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A]">
                                    {{ $batch->tanggal_expired->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($batch->jumlah <= 0)
                                        <span class="text-[#94A3B8]">—</span>
                                    @elseif ($sisaHari < 0)
                                        <span class="font-medium text-red-600">Lewat {{ abs($sisaHari) }} hari</span>
                                    @elseif ($sisaHari === 0)
                                        <span class="font-medium text-red-600">Hari ini</span>
                                    @elseif ($sisaHari <= 30)
                                        <span class="font-medium text-amber-700">{{ $sisaHari }} hari lagi</span>
                                    @else
                                        <span class="text-[#475569]">{{ $sisaHari }} hari lagi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold text-[#0F172A]">
                                    {{ number_format($batch->jumlah, 0, ',', '.') }}
                                    <span class="font-normal text-[#64748B]">{{ $batch->obat->satuan?->nama }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    @if ($batch->jumlah <= 0)
                                        <span class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-0.5 text-[11.5px] font-medium text-[#64748B]">Habis</span>
                                    @elseif ($statusBadge === 'expired')
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11.5px] font-medium text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                            Expired
                                        </span>
                                    @elseif ($statusBadge === 'warning')
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11.5px] font-medium text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Warning
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11.5px] font-medium text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Aman
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($stokList->hasPages())
                <div class="border-t border-[#E2E8F0] px-4 py-4 sm:px-6">
                    {{ $stokList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
