@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Dashboard</span>
@endsection

@section('content')
    {{-- Greeting Header Row --}}
    <div class="mb-5 flex flex-col gap-3.5 sm:mb-6 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">
                Ringkasan persediaan obat hewan dan pemantauan kedaluwarsa berbasis algoritma FEFO.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0 sm:items-center">
            <a
                href="{{ route('obat.create') }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#6D28D9] px-3.5 py-2 text-[12.5px] font-medium text-white transition-colors hover:bg-[#5B21B6] sm:px-4 sm:text-[13px]"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                <span>Tambah Obat</span>
            </a>
            <a
                href="{{ route('stok.index') }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#E2E8F0] bg-white px-3.5 py-2 text-[12.5px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] sm:px-4 sm:text-[13px]"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 3 4 7l4 4" />
                    <path d="M4 7h16" />
                    <path d="m16 21 4-4-4-4" />
                    <path d="M20 17H4" />
                </svg>
                <span>Transaksi Stok</span>
            </a>
        </div>
    </div>

    {{-- 4 Summary KPI Cards (2x2 on mobile/tablet, 4 cols on xl) --}}
    <div class="mb-5 grid grid-cols-2 gap-3 sm:mb-6 sm:gap-4 xl:grid-cols-4">
        {{-- 1. Total Jenis Obat --}}
        <a href="{{ route('obat.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-4 transition-colors hover:border-[#DDD6FE] sm:rounded-3xl sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[12px] font-medium text-[#64748B] sm:text-[12.5px]">Total Jenis Obat</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] text-[#6D28D9] sm:h-10 sm:w-10">
                    <svg class="h-4 w-4 sm:h-4.5 sm:w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                        <path d="M12 22V12" />
                        <path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7" />
                    </svg>
                </span>
            </div>
            <p class="mt-2.5 text-2xl font-semibold tracking-tight text-[#0F172A] sm:mt-3 sm:text-3xl">{{ number_format($totalJenisObat, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#64748B] sm:mt-1.5 sm:text-[12px]">Master obat hewan</p>
        </a>

        {{-- 2. Total Stok Tersedia (Layak Pakai) --}}
        <a href="{{ route('stok.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-4 transition-colors hover:border-emerald-200 sm:rounded-3xl sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[12px] font-medium text-[#64748B] sm:text-[12.5px]">Total Stok Tersedia</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-emerald-200 bg-emerald-50 text-emerald-600 sm:h-10 sm:w-10">
                    <svg class="h-4 w-4 sm:h-4.5 sm:w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="m9 11 3 3L22 4" />
                    </svg>
                </span>
            </div>
            <p class="mt-2.5 text-2xl font-semibold tracking-tight text-[#0F172A] sm:mt-3 sm:text-3xl">{{ number_format($totalStokTersedia, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#64748B] sm:mt-1.5 sm:text-[12px]">Unit layak pakai</p>
        </a>

        {{-- 3. Batch Warning (<= 30 hari) --}}
        <a href="{{ route('monitoring.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-4 transition-colors hover:border-amber-200 sm:rounded-3xl sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[12px] font-medium text-[#64748B] sm:text-[12.5px]">Batch Warning (&le;30 Hari)</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-amber-200 bg-amber-50 text-amber-600 sm:h-10 sm:w-10">
                    <svg class="h-4 w-4 sm:h-4.5 sm:w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </span>
            </div>
            <p class="mt-2.5 text-2xl font-semibold tracking-tight text-[#0F172A] sm:mt-3 sm:text-3xl">{{ number_format($batchWarningCount, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#64748B] sm:mt-1.5 sm:text-[12px]">{{ number_format($batchWarningQty, 0, ',', '.') }} unit segera exp</p>
        </a>

        {{-- 4. Batch Expired --}}
        <a href="{{ route('notifikasi.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-4 transition-colors hover:border-red-200 sm:rounded-3xl sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[12px] font-medium text-[#64748B] sm:text-[12.5px]">Batch Expired</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-red-200 bg-red-50 text-red-600 sm:h-10 sm:w-10">
                    <svg class="h-4 w-4 sm:h-4.5 sm:w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                </span>
            </div>
            <p class="mt-2.5 text-2xl font-semibold tracking-tight text-[#0F172A] sm:mt-3 sm:text-3xl">{{ number_format($batchExpiredCount, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#64748B] sm:mt-1.5 sm:text-[12px]">
                {{ number_format($totalStokExpired, 0, ',', '.') }} unit exp &middot; {{ $notifikasiCount ?? 0 }} Peringatan Kedaluwarsa
            </p>
        </a>
    </div>

    {{-- Chart + Recent Stock Mutations Row --}}
    <div class="mb-5 grid grid-cols-1 gap-4 sm:mb-6 sm:gap-5 xl:grid-cols-12">
        {{-- Grafik Batang Stok Masuk & Keluar --}}
        <div class="flex flex-col rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-6 xl:col-span-7">
            <div class="mb-4 flex flex-col gap-2.5 sm:mb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-[15px] font-semibold tracking-tight text-[#0F172A] sm:text-[15.5px]">Statistik Stok Masuk &amp; Keluar</h2>
                    <p class="mt-0.5 text-[12px] text-[#64748B] sm:text-[12.5px]">Pergerakan mutasi obat selama 6 bulan terakhir</p>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-[12px] text-[#475569] sm:gap-4">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#6D28D9]"></span>
                        Masuk ({{ number_format($totalMutasiMasuk, 0, ',', '.') }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#CBD5E1]"></span>
                        Keluar ({{ number_format($totalMutasiKeluar, 0, ',', '.') }})
                    </span>
                </div>
            </div>

            <div class="relative min-h-[240px] w-full flex-1 sm:min-h-[280px]">
                <canvas id="stokMovementChart" aria-label="Grafik batang stok masuk dan keluar"></canvas>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-2 border-t border-[#E2E8F0] pt-4">
                <div class="rounded-xl bg-[#F8FAFC] px-3 py-2">
                    <p class="text-[11px] text-[#64748B]">Total Masuk</p>
                    <p class="mt-0.5 text-[14px] font-semibold text-[#6D28D9]">+{{ number_format($totalMutasiMasuk, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl bg-[#F8FAFC] px-3 py-2">
                    <p class="text-[11px] text-[#64748B]">Total Keluar</p>
                    <p class="mt-0.5 text-[14px] font-semibold text-[#334155]">-{{ number_format($totalMutasiKeluar, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl bg-[#F8FAFC] px-3 py-2">
                    <p class="text-[11px] text-[#64748B]">Selisih Bersih</p>
                    <p class="mt-0.5 text-[14px] font-semibold text-[#0F172A]">{{ number_format($totalMutasiMasuk - $totalMutasiKeluar, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        {{-- Mutasi Stok Terbaru --}}
        <div class="flex flex-col rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-6 xl:col-span-5">
            <div class="mb-4 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-[15px] font-semibold tracking-tight text-[#0F172A] sm:text-[15.5px]">Mutasi Stok Terbaru</h2>
                    <p class="mt-0.5 text-[12px] text-[#64748B] sm:text-[12.5px]">Transaksi masuk dan keluar terakhir</p>
                </div>
                <a href="{{ route('mutasi.index') }}" class="shrink-0 text-[12.5px] font-medium text-[#6D28D9] hover:underline">
                    Lihat semua
                </a>
            </div>

            @if ($recentMutasi->isEmpty())
                <div class="flex flex-1 flex-col items-center justify-center rounded-2xl border border-dashed border-[#E2E8F0] bg-[#F8FAFC] px-4 py-10 text-center">
                    <p class="text-[13.5px] font-medium text-[#334155]">Belum ada mutasi stok</p>
                    <p class="mt-1 text-[12px] text-[#64748B]">Transaksi obat masuk atau keluar akan muncul di sini.</p>
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach ($recentMutasi as $mutasi)
                        @php
                            $isMasuk = $mutasi->tipe === 'masuk';
                        @endphp
                        <div class="flex items-center justify-between gap-2.5 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2.5 sm:px-3.5">
                            <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">
                                <span
                                    @class([
                                        'flex h-8 w-8 shrink-0 items-center justify-center rounded-full border bg-white',
                                        'border-emerald-200 text-emerald-600' => $isMasuk,
                                        'border-[#DDD6FE] text-[#6D28D9]' => ! $isMasuk,
                                    ])
                                >
                                    @if ($isMasuk)
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14" />
                                            <path d="m19 12-7 7-7-7" />
                                        </svg>
                                    @else
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m5 12 7-7 7 7" />
                                            <path d="M12 19V5" />
                                        </svg>
                                    @endif
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-[13px] font-medium text-[#0F172A]">
                                        {{ $mutasi->obat?->nama_obat ?? '-' }}
                                    </p>
                                    <p class="truncate text-[11.5px] text-[#64748B]">
                                        Batch {{ $mutasi->nomor_batch }} &middot; {{ $mutasi->user?->name ?? 'Sistem' }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0 text-right">
                                <span
                                    @class([
                                        'inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] font-semibold',
                                        'border-emerald-200 bg-emerald-50 text-emerald-700' => $isMasuk,
                                        'border-[#DDD6FE] bg-[#F5F3FF] text-[#6D28D9]' => ! $isMasuk,
                                    ])
                                >
                                    {{ $isMasuk ? '+' : '-' }}{{ number_format($mutasi->jumlah, 0, ',', '.') }} {{ $mutasi->obat?->satuan?->nama }}
                                </span>
                                <p class="mt-0.5 text-[10.5px] text-[#94A3B8]">
                                    {{ $mutasi->tanggal->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Tabel Peringatan Dini (Early Warning — Prioritas FEFO) --}}
    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        <div class="flex flex-col gap-3 border-b border-[#E2E8F0] px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5">
            <div>
                <h2 class="text-[15px] font-semibold tracking-tight text-[#0F172A] sm:text-[15.5px]">
                    Peringatan Dini Kedaluwarsa (Prioritas FEFO)
                </h2>
                <p class="mt-0.5 text-[12px] text-[#64748B] sm:text-[12.5px]">
                    Batch aktif terurut dari kedaluwarsa terdekat dan tanggal masuk terawal
                </p>
            </div>

            <a
                href="{{ route('monitoring.index') }}"
                class="inline-flex w-fit items-center gap-1.5 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-1.5 text-[12.5px] font-medium text-[#334155] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]"
            >
                <span>Monitoring Lengkap</span>
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </a>
        </div>

        @if ($earlyWarningBatches->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-[14px] font-medium text-[#334155]">Belum ada data batch stok aktif</p>
                <p class="mt-1 text-[12.5px] text-[#64748B]">Batch obat yang tersedia di gudang akan dipantau di tabel ini.</p>
            </div>
        @else
            {{-- Mobile Card List (< md) --}}
            <div class="divide-y divide-[#E2E8F0] md:hidden">
                @foreach ($earlyWarningBatches as $batch)
                    @php
                        $sisaHari = $batch->sisa_hari;
                        $status = $batch->status_kedaluwarsa;
                    @endphp
                    <div class="space-y-2.5 px-4 py-3.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('obat.show', $batch->obat) }}" class="block truncate text-[13.5px] font-semibold text-[#0F172A] hover:text-[#6D28D9]">
                                    {{ $batch->obat->nama_obat }}
                                </a>
                                <p class="text-[11.5px] text-[#64748B]">
                                    {{ $batch->obat->kode_obat }} &middot; {{ $batch->obat->kategori?->nama }}
                                </p>
                            </div>

                            @if ($status === 'expired')
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                    Expired
                                </span>
                            @elseif ($status === 'warning')
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                    Warning
                                </span>
                            @else
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Aman
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-[12px]">
                            <div>
                                <p class="text-[10.5px] text-[#64748B]">Nomor Batch</p>
                                <p class="font-mono font-medium text-[#0F172A]">{{ $batch->nomor_batch }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10.5px] text-[#64748B]">Stok</p>
                                <p class="font-semibold text-[#0F172A]">{{ number_format($batch->jumlah, 0, ',', '.') }} {{ $batch->obat->satuan?->nama }}</p>
                            </div>
                            <div>
                                <p class="text-[10.5px] text-[#64748B]">Tanggal Expired</p>
                                <p class="font-medium text-[#0F172A]">{{ $batch->tanggal_expired->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10.5px] text-[#64748B]">Sisa Waktu</p>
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

            {{-- Desktop/Tablet Table (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[740px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                            <th class="px-6 py-3">Obat Hewan</th>
                            <th class="px-4 py-3">Nomor Batch</th>
                            <th class="px-4 py-3">Tanggal Masuk</th>
                            <th class="px-4 py-3">Tanggal Expired</th>
                            <th class="px-4 py-3">Sisa Waktu</th>
                            <th class="px-4 py-3 text-right">Stok</th>
                            <th class="px-6 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($earlyWarningBatches as $batch)
                            @php
                                $sisaHari = $batch->sisa_hari;
                                $status = $batch->status_kedaluwarsa;
                            @endphp
                            <tr class="transition-colors hover:bg-[#F8FAFC]/80">
                                <td class="px-6 py-3.5">
                                    <a href="{{ route('obat.show', $batch->obat) }}" class="font-medium text-[#0F172A] hover:text-[#6D28D9]">
                                        {{ $batch->obat->nama_obat }}
                                    </a>
                                    <p class="text-[11.5px] text-[#64748B]">
                                        {{ $batch->obat->kode_obat }} &middot; {{ $batch->obat->kategori?->nama }}
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-[12.5px] text-[#334155]">
                                    {{ $batch->nomor_batch }}
                                </td>
                                <td class="px-4 py-3.5 text-[#475569]">
                                    {{ $batch->tanggal_masuk->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A]">
                                    {{ $batch->tanggal_expired->format('d M Y') }}
                                </td>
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
                                <td class="px-4 py-3.5 text-right font-medium text-[#0F172A]">
                                    {{ number_format($batch->jumlah, 0, ',', '.') }}
                                    <span class="font-normal text-[#64748B]">{{ $batch->obat->satuan?->nama }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    @if ($status === 'expired')
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11.5px] font-medium text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                            Expired
                                        </span>
                                    @elseif ($status === 'warning')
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
        @endif
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('stokMovementChart');
            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Stok Masuk',
                            data: @json($chartMasuk),
                            backgroundColor: '#6D28D9',
                            borderRadius: 6,
                            barPercentage: 0.7,
                            categoryPercentage: 0.65,
                        },
                        {
                            label: 'Stok Keluar',
                            data: @json($chartKeluar),
                            backgroundColor: '#CBD5E1',
                            borderRadius: 6,
                            barPercentage: 0.7,
                            categoryPercentage: 0.65,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            padding: 10,
                            cornerRadius: 8,
                            titleFont: { family: 'Inter, sans-serif', size: 12 },
                            bodyFont: { family: 'Inter, sans-serif', size: 12 },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { color: '#E2E8F0' },
                            ticks: { color: '#64748B', font: { family: 'Inter, sans-serif', size: 11 } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#F1F5F9' },
                            border: { display: false },
                            ticks: {
                                precision: 0,
                                color: '#64748B',
                                font: { family: 'Inter, sans-serif', size: 11 },
                            },
                        },
                    },
                },
            });
        });
    </script>
@endpush
