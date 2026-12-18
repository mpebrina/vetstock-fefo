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
            <p class="mt-2 text-2xl font-semibold text-emerald-700">+@qty($totalMasuk)</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Total Stok Keluar</p>
            <p class="mt-2 text-2xl font-semibold text-[#6D28D9]">-@qty($totalKeluar)</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Selisih Bersih</p>
            <p class="mt-2 text-2xl font-semibold text-[#0F172A]">@qty($selisih)</p>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        {{-- Filter Bar --}}
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('mutasi.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center">
                <div class="relative sm:col-span-2 lg:min-w-[240px] lg:max-w-sm lg:flex-1">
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
                        placeholder="Cari obat, nama racikan, batch, atau kode resep..."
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
                    <option value="racikan" @selected($tipe === 'racikan')>Racikan</option>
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
                @foreach ($mutasiList as $entry)
                    @if ($entry['is_racikan'])
                        @php $mobileDetailId = 'racikan-mobile-' . $loop->index; @endphp
                        <div class="space-y-2.5 p-4 text-[12.5px]">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="mb-1 flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11px] font-medium text-[#5B21B6]">
                                            Racikan
                                        </span>
                                        <span class="font-mono text-[11px] text-[#64748B]">{{ $entry['kode_referensi'] }}</span>
                                    </div>
                                    <p class="truncate text-[13.5px] font-semibold text-[#0F172A]">{{ $entry['nama_racikan'] }}</p>
                                    <p class="text-[11.5px] text-[#64748B]">
                                        {{ $entry['jumlah_obat'] }} obat &middot; {{ $entry['jumlah_batch'] }} batch FEFO
                                    </p>
                                </div>

                                <span class="inline-flex shrink-0 rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11px] font-semibold text-[#5B21B6]">
                                    {{ $entry['hasil_racikan'] ?: '-' . \App\Support\Qty::format($entry['total_jumlah']) . ' unit' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11.5px] text-[#94A3B8]">
                                    {{ $entry['tanggal']->format('d M Y') }} &middot; {{ $entry['user_name'] }}
                                </span>
                                <button
                                    type="button"
                                    data-racikan-toggle="{{ $mobileDetailId }}"
                                    aria-expanded="false"
                                    aria-controls="{{ $mobileDetailId }}"
                                    class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-3 py-1 text-[11.5px] font-medium text-[#5B21B6] transition-colors hover:bg-[#EDE9FE]"
                                >
                                    <span class="js-toggle-label">Lihat Rincian</span>
                                    <svg class="js-toggle-chevron h-3.5 w-3.5 transition-transform duration-150" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                            </div>

                            <div id="{{ $mobileDetailId }}" class="hidden overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#F8FAFC]">
                                <div class="divide-y divide-[#E2E8F0]">
                                    @foreach ($entry['items'] as $detail)
                                        <div class="flex items-center justify-between gap-2 px-3 py-2 text-[12px]">
                                            <div class="min-w-0">
                                                <p class="truncate font-medium text-[#0F172A]">{{ $detail->obat?->nama_obat ?? '-' }}</p>
                                                <p class="font-mono text-[11px] text-[#64748B]">
                                                    {{ $detail->nomor_batch }} &middot; Exp {{ $detail->tanggal_expired->format('d M Y') }}
                                                </p>
                                            </div>
                                            <span class="shrink-0 font-semibold text-[#5B21B6]">
                                                -@qty($detail->jumlah) {{ $detail->obat?->satuan?->nama }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        @php
                            $mutasi = $entry['mutasi'];
                            $isMasuk = $mutasi->tipe === 'masuk';
                        @endphp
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
                                        'border-sky-200 bg-sky-50 text-sky-700' => ! $isMasuk,
                                    ])
                                >
                                    {{ $isMasuk ? '+' : '-' }}@qty($mutasi->jumlah) {{ $mutasi->obat?->satuan?->nama }}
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
                    @endif
                @endforeach
            </div>

            {{-- Desktop Table (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[860px] text-left text-[13px]">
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
                        @foreach ($mutasiList as $entry)
                            @if ($entry['is_racikan'])
                                @php $desktopDetailId = 'racikan-desktop-' . $loop->index; @endphp
                                <tr class="bg-[#F5F3FF]/25 transition-colors hover:bg-[#F5F3FF]/50">
                                    <td class="whitespace-nowrap px-6 py-3.5 text-[#475569]">
                                        {{ $entry['tanggal']->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11.5px] font-medium text-[#5B21B6]">
                                            Racikan
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <p class="font-semibold text-[#0F172A]">{{ $entry['nama_racikan'] }}</p>
                                        <p class="text-[11.5px] text-[#64748B]">
                                            <span class="font-mono">{{ $entry['kode_referensi'] }}</span> &bull; {{ $entry['jumlah_obat'] }} obat
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-[12.5px] text-[#64748B]">
                                        {{ $entry['jumlah_batch'] }} batch FEFO
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-[#94A3B8]">
                                        &mdash;
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold text-[#5B21B6]">
                                        @if ($entry['hasil_racikan'])
                                            {{ $entry['hasil_racikan'] }}
                                        @else
                                            -@qty($entry['total_jumlah']) <span class="font-normal text-[#64748B]">unit</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <button
                                                type="button"
                                                data-racikan-toggle="{{ $desktopDetailId }}"
                                                aria-expanded="false"
                                                aria-controls="{{ $desktopDetailId }}"
                                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-3 py-1 text-[12px] font-medium text-[#5B21B6] transition-colors hover:bg-[#EDE9FE]"
                                            >
                                                <span class="js-toggle-label">Lihat Rincian</span>
                                                <svg class="js-toggle-chevron h-3.5 w-3.5 transition-transform duration-150" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m6 9 6 6 6-6" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3.5 text-[#64748B]">
                                        {{ $entry['user_name'] }}
                                    </td>
                                </tr>

                                {{-- Expandable Sub-Row: Komposisi Obat Penyusun Resep Racikan --}}
                                <tr id="{{ $desktopDetailId }}" class="hidden bg-[#F8FAFC]/80">
                                    <td colspan="8" class="px-6 py-3.5">
                                        <div class="overflow-hidden rounded-xl border border-[#E2E8F0] bg-white">
                                            <table class="w-full text-left text-[12.5px]">
                                                <thead>
                                                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-semibold tracking-wide text-[#64748B] uppercase">
                                                        <th class="px-4 py-2">Nama Obat</th>
                                                        <th class="px-4 py-2">Nomor Batch</th>
                                                        <th class="px-4 py-2">Tgl Expired</th>
                                                        <th class="px-4 py-2 text-right">Jumlah Keluar</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-[#E2E8F0]">
                                                    @foreach ($entry['items'] as $detail)
                                                        <tr class="hover:bg-[#F8FAFC]/60">
                                                            <td class="px-4 py-2.5">
                                                                @if ($detail->obat)
                                                                    <a href="{{ route('obat.show', $detail->obat) }}" class="font-medium text-[#0F172A] hover:text-[#6D28D9]">
                                                                        {{ $detail->obat->nama_obat }}
                                                                    </a>
                                                                    <span class="ml-1.5 font-mono text-[11px] text-[#64748B]">{{ $detail->obat->kode_obat }}</span>
                                                                @else
                                                                    <span>-</span>
                                                                @endif
                                                            </td>
                                                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[12px] text-[#334155]">
                                                                {{ $detail->nomor_batch }}
                                                            </td>
                                                            <td class="whitespace-nowrap px-4 py-2.5 text-[#475569]">
                                                                {{ $detail->tanggal_expired->format('d M Y') }}
                                                            </td>
                                                            <td class="whitespace-nowrap px-4 py-2.5 text-right font-semibold text-[#5B21B6]">
                                                                -@qty($detail->jumlah)
                                                                <span class="font-normal text-[#64748B]">{{ $detail->obat?->satuan?->nama }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            @else
                                @php
                                    $mutasi = $entry['mutasi'];
                                    $isMasuk = $mutasi->tipe === 'masuk';
                                @endphp
                                <tr class="transition-colors hover:bg-[#F8FAFC]/80">
                                    <td class="whitespace-nowrap px-6 py-3.5 text-[#475569]">
                                        {{ $mutasi->tanggal->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if ($isMasuk)
                                            <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11.5px] font-medium text-emerald-700">Masuk</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-[11.5px] font-medium text-sky-700">Keluar</span>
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
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold {{ $isMasuk ? 'text-emerald-700' : 'text-sky-700' }}">
                                        {{ $isMasuk ? '+' : '-' }}@qty($mutasi->jumlah)
                                        <span class="font-normal text-[#64748B]">{{ $mutasi->obat?->satuan?->nama }}</span>
                                    </td>
                                    <td class="max-w-xs px-4 py-3.5 text-[#475569]">
                                        {{ $mutasi->keterangan ?: '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3.5 text-[#64748B]">
                                        {{ $mutasi->user?->name ?? '-' }}
                                    </td>
                                </tr>
                            @endif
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-racikan-toggle]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = button.getAttribute('data-racikan-toggle');
                    const detailEl = targetId ? document.getElementById(targetId) : null;
                    if (!detailEl) {
                        return;
                    }

                    const isHidden = detailEl.classList.contains('hidden');
                    detailEl.classList.toggle('hidden', !isHidden);
                    button.setAttribute('aria-expanded', isHidden ? 'true' : 'false');

                    const labelEl = button.querySelector('.js-toggle-label');
                    const chevronEl = button.querySelector('.js-toggle-chevron');
                    if (labelEl) {
                        labelEl.textContent = isHidden ? 'Tutup Rincian' : 'Lihat Rincian';
                    }
                    if (chevronEl) {
                        chevronEl.classList.toggle('rotate-180', isHidden);
                    }
                });
            });
        });
    </script>
@endpush
