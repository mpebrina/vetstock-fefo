@extends('layouts.app')

@section('title', $obat->nama_obat)

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('obat.index') }}" class="shrink-0 hover:text-[#6D28D9]">Data Obat</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">{{ $obat->kode_obat }}</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full border border-[#E2E8F0] bg-white px-2.5 py-0.5 font-mono text-[12px] font-medium text-[#475569]">
                    {{ $obat->kode_obat }}
                </span>
                <span class="rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11.5px] font-medium text-[#6D28D9]">
                    {{ $obat->kategori?->nama }}
                </span>
            </div>
            <h1 class="mt-2 text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">{{ $obat->nama_obat }}</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">{{ $obat->deskripsi ?: 'Tidak ada deskripsi obat.' }}</p>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0 sm:items-center">
            <a
                href="{{ route('obat.edit', $obat) }}"
                class="inline-flex items-center justify-center rounded-full bg-[#6D28D9] px-4 py-2 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6]"
            >
                Edit Obat
            </a>
            <a
                href="{{ route('obat.index') }}"
                class="inline-flex items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC]"
            >
                Kembali
            </a>
        </div>
    </div>

    {{-- Summary Specs Row (2x2 on mobile/tablet, 4 cols on lg) --}}
    <div class="mb-5 grid grid-cols-2 gap-3 sm:mb-6 sm:gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Harga Satuan</p>
            <p class="mt-2 text-lg font-semibold text-[#0F172A] sm:text-xl">Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11.5px] text-[#64748B] sm:text-[12px]">per {{ $obat->satuan?->nama }}</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Stok Layak Pakai</p>
            <p class="mt-2 text-lg font-semibold text-emerald-700 sm:text-xl">{{ number_format($totalStokLayak, 0, ',', '.') }} {{ $obat->satuan?->nama }}</p>
            <p class="mt-1 text-[11.5px] text-[#64748B] sm:text-[12px]">Min: {{ $obat->stok_minimum }} {{ $obat->satuan?->nama }}</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Stok Expired</p>
            <p class="mt-2 text-lg font-semibold text-red-600 sm:text-xl">{{ number_format($totalStokExpired, 0, ',', '.') }} {{ $obat->satuan?->nama }}</p>
            <p class="mt-1 text-[11.5px] text-[#64748B] sm:text-[12px]">Tidak layak FEFO</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[11.5px] font-medium text-[#64748B] sm:text-[12px]">Total Batch</p>
            <p class="mt-2 text-lg font-semibold text-[#0F172A] sm:text-xl">{{ $batches->count() }} Batch</p>
            <p class="mt-1 text-[11.5px] text-[#64748B] sm:text-[12px]">Urutan prioritas FEFO</p>
        </div>
    </div>

    {{-- Batch List (FEFO Order) --}}
    <div class="mb-5 rounded-2xl border border-[#E2E8F0] bg-white sm:mb-6 sm:rounded-3xl">
        <div class="border-b border-[#E2E8F0] px-4 py-4 sm:px-6">
            <h2 class="text-[15px] font-semibold text-[#0F172A]">Daftar Batch Stok (Urutan FEFO)</h2>
        </div>

        @if ($batches->isEmpty())
            <div class="px-6 py-10 text-center text-[13px] text-[#64748B]">
                Belum ada batch stok untuk obat ini.
            </div>
        @else
            {{-- Mobile Cards (< md) --}}
            <div class="divide-y divide-[#E2E8F0] md:hidden">
                @foreach ($batches as $batch)
                    @php
                        $sisaHari = $batch->sisa_hari;
                        $status = $batch->status_kedaluwarsa;
                    @endphp
                    <div class="space-y-2 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[13px] font-semibold text-[#0F172A]">{{ $batch->nomor_batch }}</span>
                            @if ($batch->jumlah <= 0)
                                <span class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-0.5 text-[11px] font-medium text-[#64748B]">Habis</span>
                            @elseif ($status === 'expired')
                                <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700">Expired</span>
                            @elseif ($status === 'warning')
                                <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700">Warning</span>
                            @else
                                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Aman</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-[12px]">
                            <div>
                                <p class="text-[10.5px] text-[#64748B]">Masuk</p>
                                <p class="text-[#334155]">{{ $batch->tanggal_masuk->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10.5px] text-[#64748B]">Jumlah</p>
                                <p class="font-semibold text-[#0F172A]">{{ number_format($batch->jumlah, 0, ',', '.') }} {{ $obat->satuan?->nama }}</p>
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
                                @else
                                    <p class="text-[#334155]">{{ $sisaHari }} hari</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[640px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                            <th class="px-6 py-3">Nomor Batch</th>
                            <th class="px-4 py-3">Tanggal Masuk</th>
                            <th class="px-4 py-3">Tanggal Expired</th>
                            <th class="px-4 py-3">Sisa Hari</th>
                            <th class="px-4 py-3 text-right">Jumlah</th>
                            <th class="px-6 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($batches as $batch)
                            @php
                                $sisaHari = $batch->sisa_hari;
                                $status = $batch->status_kedaluwarsa;
                            @endphp
                            <tr class="hover:bg-[#F8FAFC]/80">
                                <td class="px-6 py-3.5 font-mono text-[12.5px] font-medium text-[#0F172A]">{{ $batch->nomor_batch }}</td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $batch->tanggal_masuk->format('d M Y') }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A]">{{ $batch->tanggal_expired->format('d M Y') }}</td>
                                <td class="px-4 py-3.5 text-[#475569]">
                                    @if ($sisaHari < 0)
                                        <span class="text-red-600">Lewat {{ abs($sisaHari) }} hari</span>
                                    @elseif ($sisaHari === 0)
                                        <span class="text-red-600">Hari ini</span>
                                    @else
                                        {{ $sisaHari }} hari
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold text-[#0F172A]">
                                    {{ number_format($batch->jumlah, 0, ',', '.') }} {{ $obat->satuan?->nama }}
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    @if ($batch->jumlah <= 0)
                                        <span class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-0.5 text-[11.5px] font-medium text-[#64748B]">Habis</span>
                                    @elseif ($status === 'expired')
                                        <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11.5px] font-medium text-red-700">Expired</span>
                                    @elseif ($status === 'warning')
                                        <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11.5px] font-medium text-amber-700">Warning</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11.5px] font-medium text-emerald-700">Aman</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Recent Mutation History --}}
    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        <div class="border-b border-[#E2E8F0] px-4 py-4 sm:px-6">
            <h2 class="text-[15px] font-semibold text-[#0F172A]">Riwayat Mutasi Terakhir</h2>
        </div>

        @if ($riwayatMutasi->isEmpty())
            <div class="px-6 py-10 text-center text-[13px] text-[#64748B]">
                Belum ada riwayat mutasi untuk obat ini.
            </div>
        @else
            {{-- Mobile Cards (< md) --}}
            <div class="divide-y divide-[#E2E8F0] md:hidden">
                @foreach ($riwayatMutasi as $mutasi)
                    <div class="space-y-1.5 p-4 text-[12.5px]">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                @if ($mutasi->tipe === 'masuk')
                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Masuk</span>
                                @else
                                    <span class="inline-flex rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11px] font-medium text-[#6D28D9]">Keluar</span>
                                @endif
                                <span class="font-mono text-[12px] text-[#334155]">{{ $mutasi->nomor_batch }}</span>
                            </div>
                            <span class="font-semibold text-[#0F172A]">{{ number_format($mutasi->jumlah, 0, ',', '.') }} {{ $obat->satuan?->nama }}</span>
                        </div>
                        @if ($mutasi->keterangan)
                            <p class="text-[#475569]">{{ $mutasi->keterangan }}</p>
                        @endif
                        <p class="text-[11.5px] text-[#94A3B8]">{{ $mutasi->tanggal->format('d M Y') }} &middot; {{ $mutasi->user?->name ?? '-' }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[640px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Nomor Batch</th>
                            <th class="px-4 py-3 text-right">Jumlah</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-6 py-3">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($riwayatMutasi as $mutasi)
                            <tr class="hover:bg-[#F8FAFC]/80">
                                <td class="px-6 py-3 text-[#475569]">{{ $mutasi->tanggal->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    @if ($mutasi->tipe === 'masuk')
                                        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Masuk</span>
                                    @else
                                        <span class="inline-flex rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-0.5 text-[11px] font-medium text-[#6D28D9]">Keluar</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-mono text-[12.5px] text-[#334155]">{{ $mutasi->nomor_batch }}</td>
                                <td class="px-4 py-3 text-right font-medium text-[#0F172A]">{{ number_format($mutasi->jumlah, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-[#475569]">{{ $mutasi->keterangan ?: '—' }}</td>
                                <td class="px-6 py-3 text-[#64748B]">{{ $mutasi->user?->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
