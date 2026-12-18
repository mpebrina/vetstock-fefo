@extends('layouts.app')

@section('title', 'Notifikasi Kedaluwarsa')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="hidden sm:inline">Monitoring</span>
    <svg class="hidden h-3.5 w-3.5 shrink-0 text-[#CBD5E1] sm:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Notifikasi</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Notifikasi Kedaluwarsa</h1>
        </div>
        <a
            href="{{ route('monitoring.index') }}"
            class="inline-flex w-full items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2.5 text-[13px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] sm:w-auto sm:py-2"
        >
            Monitoring Lengkap
        </a>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        {{-- Quick Filter Tabs: Semua, Sudah Expired, Kritis (<=7 hari), Warning (8-30 hari) --}}
        <div class="flex flex-wrap items-center gap-2 border-b border-[#E2E8F0] p-4 sm:px-6">
            @php
                $tabs = [
                    'semua' => ['label' => 'Semua', 'count' => $counts['semua']],
                    'expired' => ['label' => 'Sudah Expired', 'count' => $counts['expired']],
                    'kritis' => ['label' => 'Kritis (≤7 Hari)', 'count' => $counts['kritis']],
                    'warning' => ['label' => 'Warning (8–30 Hari)', 'count' => $counts['warning']],
                ];
            @endphp
            @foreach ($tabs as $key => $item)
                <a
                    href="{{ route('notifikasi.index', array_filter(['tab' => $key, 'search' => $search])) }}"
                    @class([
                        'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-[12.5px] font-medium transition-colors',
                        'border-[#DDD6FE] bg-[#F5F3FF] text-[#5B21B6]' => $tab === $key,
                        'border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]' => $tab !== $key,
                    ])
                >
                    <span>{{ $item['label'] }}</span>
                    <span
                        @class([
                            'rounded-full px-1.5 text-[11px] font-semibold',
                            'bg-white text-[#5B21B6]' => $tab === $key,
                            'bg-white text-[#64748B]' => $tab !== $key,
                        ])
                    >
                        {{ $item['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        {{-- Search Bar --}}
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('notifikasi.index') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="relative flex-1 sm:max-w-sm">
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
                        placeholder="Cari nama obat atau nomor batch..."
                        class="block w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] py-2 pr-4 pl-10 text-[13px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                    >
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] sm:flex-none"
                    >
                        Cari
                    </button>
                    @if ($search !== '' || $tab !== 'semua')
                        <a href="{{ route('notifikasi.index') }}" class="rounded-full px-3 py-2 text-[12.5px] font-medium text-[#64748B] hover:text-[#0F172A]">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($notifikasiList->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-[14px] font-medium text-[#334155]">Tidak ada peringatan pada tab ini</p>
                <p class="mt-1 text-[12.5px] text-[#64748B]">Seluruh batch pada kategori ini dalam kondisi aman.</p>
            </div>
        @else
            <div class="divide-y divide-[#E2E8F0]">
                @foreach ($notifikasiList as $batch)
                    @php
                        $sisaHari = $batch->sisa_hari;
                        $isExpired = $sisaHari <= 0;
                        $isCritical = ! $isExpired && $sisaHari <= 7;
                    @endphp
                    <div class="flex flex-col gap-3 p-4 transition-colors hover:bg-[#F8FAFC]/80 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div class="flex min-w-0 items-start gap-3">
                            <span
                                @class([
                                    'mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border',
                                    'border-red-200 bg-red-50 text-red-600' => $isExpired,
                                    'border-orange-200 bg-orange-50 text-orange-600' => $isCritical,
                                    'border-amber-200 bg-amber-50 text-amber-600' => ! $isExpired && ! $isCritical,
                                ])
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                </svg>
                            </span>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('obat.show', $batch->obat) }}" class="text-[14px] font-semibold text-[#0F172A] hover:text-[#6D28D9]">
                                        {{ $batch->obat->nama_obat }}
                                    </a>
                                    @if ($isExpired)
                                        <span class="rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700">Sudah Expired</span>
                                    @elseif ($isCritical)
                                        <span class="rounded-full border border-orange-200 bg-orange-50 px-2.5 py-0.5 text-[11px] font-medium text-orange-700">Kritis (&le;7 Hari)</span>
                                    @else
                                        <span class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700">Warning (8&ndash;30 Hari)</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-[12.5px] text-[#475569]">
                                    Batch <span class="font-mono font-medium text-[#0F172A]">{{ $batch->nomor_batch }}</span>
                                    &middot; Stok: <span class="font-semibold text-[#0F172A]">@qty($batch->jumlah) {{ $batch->obat->satuan?->nama }}</span>
                                    &middot; Expired: <span class="font-medium text-[#0F172A]">{{ $batch->tanggal_expired->format('d M Y') }}</span>
                                </p>
                                <p class="mt-0.5 text-[12px] {{ $isExpired ? 'font-medium text-red-600' : 'text-amber-700' }}">
                                    @if ($sisaHari < 0)
                                        Lewat {{ abs($sisaHari) }} hari &middot; Karantina batch
                                    @elseif ($sisaHari === 0)
                                        Expired hari ini &middot; Tidak layak pakai
                                    @else
                                        Sisa {{ $sisaHari }} hari &middot; Prioritas FEFO
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2 sm:ml-4">
                            <a
                                href="{{ route('obat.show', $batch->obat) }}"
                                class="rounded-full border border-[#E2E8F0] bg-white px-3.5 py-1.5 text-[12px] font-medium text-[#475569] hover:border-[#DDD6FE] hover:text-[#6D28D9]"
                            >
                                Detail Obat
                            </a>
                            @if (! $isExpired)
                                <a
                                    href="{{ route('stok.keluar.create', ['obat_id' => $batch->obat_id]) }}"
                                    class="rounded-full bg-[#6D28D9] px-3.5 py-1.5 text-[12px] font-medium text-white hover:bg-[#5B21B6]"
                                >
                                    Keluarkan FEFO
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($notifikasiList->hasPages())
                <div class="border-t border-[#E2E8F0] px-4 py-4 sm:px-6">
                    {{ $notifikasiList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
