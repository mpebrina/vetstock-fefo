@extends('layouts.app')

@section('title', 'Monitoring Kedaluwarsa')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="hidden sm:inline">Monitoring</span>
    <svg class="hidden h-3.5 w-3.5 shrink-0 text-[#CBD5E1] sm:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Kedaluwarsa</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Monitoring Kedaluwarsa</h1>
        </div>
        <a
            href="{{ route('stok.keluar.create') }}"
            class="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-[#6D28D9] px-4 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:w-auto sm:py-2"
        >
            <span>Keluarkan Stok (FEFO)</span>
        </a>
    </div>

    {{-- Pemisahan Stok Layak Pakai vs Expired + Ringkasan 3 Tingkat --}}
    <div class="mb-5 grid grid-cols-2 gap-3 sm:mb-6 sm:gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-emerald-200 bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-emerald-700 sm:text-[12px]">Total Stok Layak Pakai</p>
            <p class="mt-2 text-2xl font-semibold text-[#0F172A]">@qty($qtyLayakPakai)</p>
            <p class="mt-1 text-[11px] text-[#64748B]">{{ $counts['warning'] + $counts['aman'] }} batch non-expired</p>
        </div>

        <div class="rounded-2xl border border-red-200 bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-red-700 sm:text-[12px]">Sudah Expired (&le;0 Hari)</p>
            <p class="mt-2 text-2xl font-semibold text-red-600">{{ $counts['expired'] }} <span class="text-sm font-normal text-[#64748B]">batch</span></p>
            <p class="mt-1 text-[11px] text-[#64748B]">@qty($qtyExpired) unit tidak layak pakai</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-amber-700 sm:text-[12px]">Warning (1&ndash;30 Hari)</p>
            <p class="mt-2 text-2xl font-semibold text-amber-700">{{ $counts['warning'] }} <span class="text-sm font-normal text-[#64748B]">batch</span></p>
            <p class="mt-1 text-[11px] text-[#64748B]">@qty($qtyWarning) unit ({{ $counts['kritis'] }} batch &le;7 hari)</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Status Aman (&gt;30 Hari)</p>
            <p class="mt-2 text-2xl font-semibold text-[#0F172A]">{{ $counts['aman'] }} <span class="text-sm font-normal text-[#64748B]">batch</span></p>
            <p class="mt-1 text-[11px] text-[#64748B]">@qty($qtyAman) unit stok aman</p>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        {{-- Filter Status Tabs --}}
        <div class="flex flex-wrap items-center gap-2 border-b border-[#E2E8F0] p-4 sm:px-6">
            @php
                $tabs = [
                    'semua' => ['label' => 'Semua', 'count' => $counts['semua']],
                    'expired' => ['label' => 'Expired', 'count' => $counts['expired']],
                    'kritis' => ['label' => '≤ 7 Hari', 'count' => $counts['kritis']],
                    'warning' => ['label' => '≤ 30 Hari', 'count' => $counts['warning']],
                    'aman' => ['label' => 'Aman', 'count' => $counts['aman']],
                ];
            @endphp
            @foreach ($tabs as $key => $item)
                <a
                    href="{{ route('monitoring.index', array_filter(['status' => $key, 'kategori_id' => $kategoriId, 'search' => $search])) }}"
                    @class([
                        'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-[12.5px] font-medium transition-colors',
                        'border-[#DDD6FE] bg-[#F5F3FF] text-[#5B21B6]' => $status === $key,
                        'border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]' => $status !== $key,
                    ])
                >
                    <span>{{ $item['label'] }}</span>
                    <span
                        @class([
                            'rounded-full px-1.5 py-0.2 text-[11px] font-semibold',
                            'bg-white text-[#5B21B6]' => $status === $key,
                            'bg-white text-[#64748B]' => $status !== $key,
                        ])
                    >
                        {{ $item['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        {{-- Search & Kategori Filter --}}
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('monitoring.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center">
                <input type="hidden" name="status" value="{{ $status }}">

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
                        placeholder="Cari nama obat, kode, atau nomor batch..."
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

                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] lg:flex-none"
                    >
                        Terapkan
                    </button>

                    @if ($search !== '' || ($kategoriId !== null && $kategoriId !== '') || $status !== 'semua')
                        <a
                            href="{{ route('monitoring.index') }}"
                            class="inline-flex items-center justify-center rounded-full border border-[#E2E8F0] px-3.5 py-2 text-[12.5px] font-medium text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A] lg:border-transparent"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($batches->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-[14px] font-medium text-[#334155]">Tidak ada batch pada kategori filter ini</p>
                <p class="mt-1 text-[12.5px] text-[#64748B]">Ubah tab status kedaluwarsa atau kata kunci pencarian.</p>
            </div>
        @else
            {{-- Mobile Card List (< md) --}}
            <div class="divide-y divide-[#E2E8F0] md:hidden">
                @foreach ($batches as $batch)
                    @php
                        $sisaHari = $batch->sisa_hari;
                        $badge = $batch->status_kedaluwarsa;
                    @endphp
                    <div class="space-y-2.5 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('obat.show', $batch->obat) }}" class="block truncate text-[14px] font-semibold text-[#0F172A] hover:text-[#6D28D9]">
                                    {{ $batch->obat->nama_obat }}
                                </a>
                                <p class="text-[11.5px] text-[#64748B]">{{ $batch->obat->kode_obat }} &middot; {{ $batch->obat->kategori?->nama }}</p>
                            </div>
                            @if ($badge === 'expired')
                                <span class="inline-flex shrink-0 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700">Expired</span>
                            @elseif ($badge === 'warning')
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
                                <p class="text-[10.5px] text-[#64748B]">Stok</p>
                                <p class="font-semibold text-[#0F172A]">@qty($batch->jumlah) {{ $batch->obat->satuan?->nama }}</p>
                            </div>
                            <div>
                                <p class="text-[10.5px] text-[#64748B]">Expired</p>
                                <p class="font-medium text-[#0F172A]">{{ $batch->tanggal_expired->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10.5px] text-[#64748B]">Sisa Hari</p>
                                @if ($sisaHari < 0)
                                    <p class="font-medium text-red-600">Lewat {{ abs($sisaHari) }} hari</p>
                                @elseif ($sisaHari === 0)
                                    <p class="font-medium text-red-600">Hari ini</p>
                                @elseif ($sisaHari <= 30)
                                    <p class="font-medium text-amber-700">{{ $sisaHari }} hari lagi</p>
                                @else
                                    <p class="text-[#334155]">{{ $sisaHari }} hari lagi</p>
                                @endif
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
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Nomor Batch</th>
                            <th class="px-4 py-3">Tanggal Expired</th>
                            <th class="px-4 py-3">Sisa Hari</th>
                            <th class="px-4 py-3 text-right">Stok</th>
                            <th class="px-6 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($batches as $batch)
                            @php
                                $sisaHari = $batch->sisa_hari;
                                $badge = $batch->status_kedaluwarsa;
                            @endphp
                            <tr class="transition-colors hover:bg-[#F8FAFC]/80">
                                <td class="px-6 py-3.5">
                                    <a href="{{ route('obat.show', $batch->obat) }}" class="font-medium text-[#0F172A] hover:text-[#6D28D9]">
                                        {{ $batch->obat->nama_obat }}
                                    </a>
                                    <p class="text-[11.5px] text-[#64748B]">{{ $batch->obat->kode_obat }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $batch->obat->kategori?->nama }}</td>
                                <td class="px-4 py-3.5 font-mono text-[12.5px] font-medium text-[#334155]">{{ $batch->nomor_batch }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A]">{{ $batch->tanggal_expired->format('d M Y') }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($sisaHari < 0)
                                        <span class="font-medium text-red-600">Lewat {{ abs($sisaHari) }} hari</span>
                                    @elseif ($sisaHari === 0)
                                        <span class="font-medium text-red-600">Kedaluwarsa hari ini</span>
                                    @elseif ($sisaHari <= 30)
                                        <span class="font-medium text-amber-700">{{ $sisaHari }} hari lagi</span>
                                    @else
                                        <span class="text-[#475569]">{{ $sisaHari }} hari lagi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold text-[#0F172A]">
                                    @qty($batch->jumlah)
                                    <span class="font-normal text-[#64748B]">{{ $batch->obat->satuan?->nama }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    @if ($badge === 'expired')
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11.5px] font-medium text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                            Expired
                                        </span>
                                    @elseif ($badge === 'warning')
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

            @if ($batches->hasPages())
                <div class="border-t border-[#E2E8F0] px-4 py-4 sm:px-6">
                    {{ $batches->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
