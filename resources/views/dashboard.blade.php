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
    <div class="flex flex-col xl:h-[calc(100vh-6.75rem)]">
        {{-- Greeting Header Row --}}
        <div class="mb-3.5 shrink-0 xl:mb-4">
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
        </div>

        {{-- 4 Summary KPI Cards (2x2 on mobile/tablet, 4 cols on xl) --}}
        <div class="mb-3.5 grid shrink-0 grid-cols-2 gap-3 sm:gap-3.5 xl:mb-4 xl:grid-cols-4">
            {{-- 1. Total Jenis Obat --}}
            <a href="{{ route('obat.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-3.5 transition-colors hover:border-[#DDD6FE] sm:rounded-3xl sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-[12px] font-medium text-[#64748B]">Total Jenis Obat</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] text-[#6D28D9] sm:h-9 sm:w-9">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" />
                            <path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl leading-tight font-semibold tracking-tight text-[#0F172A] sm:text-[28px]">{{ number_format($totalJenisObat, 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-[#64748B] sm:text-[11.5px]">Master obat hewan</p>
            </a>

            {{-- 2. Total Stok Tersedia (Layak Pakai) --}}
            <a href="{{ route('stok.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-3.5 transition-colors hover:border-emerald-200 sm:rounded-3xl sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-[12px] font-medium text-[#64748B]">Total Stok Tersedia</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-emerald-200 bg-emerald-50 text-emerald-600 sm:h-9 sm:w-9">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <path d="m9 11 3 3L22 4" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl leading-tight font-semibold tracking-tight text-[#0F172A] sm:text-[28px]">@qty($totalStokTersedia)</p>
                <p class="mt-1 text-[11px] text-[#64748B] sm:text-[11.5px]">Unit layak pakai</p>
            </a>

            {{-- 3. Batch Warning (<= 30 hari) --}}
            <a href="{{ route('monitoring.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-3.5 transition-colors hover:border-amber-200 sm:rounded-3xl sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-[12px] font-medium text-[#64748B]">Batch Warning (&le;30 Hari)</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-amber-200 bg-amber-50 text-amber-600 sm:h-9 sm:w-9">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl leading-tight font-semibold tracking-tight text-[#0F172A] sm:text-[28px]">{{ number_format($batchWarningCount, 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-[#64748B] sm:text-[11.5px]">@qty($batchWarningQty) unit segera exp</p>
            </a>

            {{-- 4. Batch Expired --}}
            <a href="{{ route('notifikasi.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-3.5 transition-colors hover:border-red-200 sm:rounded-3xl sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-[12px] font-medium text-[#64748B]">Batch Expired</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-red-200 bg-red-50 text-red-600 sm:h-9 sm:w-9">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl leading-tight font-semibold tracking-tight text-[#0F172A] sm:text-[28px]">{{ number_format($batchExpiredCount, 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-[#64748B] sm:text-[11.5px]">
                    @qty($totalStokExpired) unit exp &middot; {{ $notifikasiCount ?? 0 }} Peringatan Kedaluwarsa
                </p>
            </a>
        </div>

        {{-- Chart + Recent Stock Mutations Row --}}
        <div class="grid min-h-0 flex-1 grid-cols-1 gap-4 xl:grid-cols-12">
            {{-- Grafik Batang Stok Masuk & Keluar --}}
            <div class="flex min-h-0 flex-col rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5 xl:col-span-7 xl:h-full">
                <div class="mb-3 flex shrink-0 flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-[15px] font-semibold tracking-tight text-[#0F172A]">Statistik Stok Masuk &amp; Keluar (6 Bulan)</h2>

                    <div class="flex flex-wrap items-center gap-3 text-[12px] text-[#475569] sm:gap-4">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#6D28D9]"></span>
                            Masuk (@qty($totalMutasiMasuk))
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#CBD5E1]"></span>
                            Keluar (@qty($totalMutasiKeluar))
                        </span>
                    </div>
                </div>

                <div class="relative min-h-[220px] w-full flex-1 xl:min-h-0">
                    <canvas id="stokMovementChart" aria-label="Grafik batang stok masuk dan keluar"></canvas>
                </div>

                <div class="mt-3 grid shrink-0 grid-cols-3 divide-x divide-[#E2E8F0] border-t border-[#E2E8F0] pt-3">
                    <div class="pr-3">
                        <p class="text-[11px] text-[#64748B]">Total Masuk</p>
                        <p class="mt-0.5 text-[14px] font-semibold text-[#5B21B6]">+@qty($totalMutasiMasuk)</p>
                    </div>
                    <div class="px-3">
                        <p class="text-[11px] text-[#64748B]">Total Keluar</p>
                        <p class="mt-0.5 text-[14px] font-semibold text-[#334155]">-@qty($totalMutasiKeluar)</p>
                    </div>
                    <div class="pl-3">
                        <p class="text-[11px] text-[#64748B]">Selisih Bersih</p>
                        <p class="mt-0.5 text-[14px] font-semibold text-[#0F172A]">@qty($totalMutasiMasuk - $totalMutasiKeluar)</p>
                    </div>
                </div>
            </div>

            {{-- Mutasi Stok Terbaru (5 Transaksi Terbaru, Flat Divided List) --}}
            <div class="flex min-h-0 flex-col rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:rounded-3xl sm:p-5 xl:col-span-5 xl:h-full">
                <div class="mb-2.5 flex shrink-0 items-center justify-between gap-2">
                    <h2 class="text-[15px] font-semibold tracking-tight text-[#0F172A]">Mutasi Stok Terbaru</h2>
                    <a href="{{ route('mutasi.index') }}" class="shrink-0 text-[12.5px] font-medium text-[#6D28D9] hover:underline">
                        Lihat semua
                    </a>
                </div>

                @if ($recentMutasi->isEmpty())
                    <div class="flex flex-1 flex-col items-center justify-center py-8 text-center">
                        <p class="text-[13px] text-[#64748B]">Belum ada mutasi stok.</p>
                    </div>
                @else
                    <div class="flex min-h-0 flex-1 flex-col divide-y divide-[#E2E8F0] xl:overflow-y-auto">
                        @foreach ($recentMutasi as $mutasi)
                            @php
                                $isMasuk = $mutasi->tipe === 'masuk';
                            @endphp
                            <div class="flex flex-1 items-center justify-between gap-2.5 py-2 first:pt-1 last:pb-0 xl:max-h-[88px]">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <span
                                        @class([
                                            'flex h-7 w-7 shrink-0 items-center justify-center rounded-full border',
                                            'border-emerald-200 bg-emerald-50 text-emerald-700' => $isMasuk,
                                            'border-[#DDD6FE] bg-[#F5F3FF] text-[#5B21B6]' => ! $isMasuk,
                                        ])
                                    >
                                        @if ($isMasuk)
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 5v14" />
                                                <path d="m19 12-7 7-7-7" />
                                            </svg>
                                        @else
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                            'border-[#DDD6FE] bg-[#F5F3FF] text-[#5B21B6]' => ! $isMasuk,
                                        ])
                                    >
                                        {{ $isMasuk ? '+' : '-' }}@qty($mutasi->jumlah) {{ $mutasi->obat?->satuan?->nama }}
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
