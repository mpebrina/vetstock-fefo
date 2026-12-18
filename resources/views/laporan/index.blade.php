@extends('layouts.app')

@section('title', 'Laporan Sistem')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="hidden sm:inline">Manager</span>
    <svg class="hidden h-3.5 w-3.5 shrink-0 text-[#CBD5E1] sm:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Laporan</span>
@endsection

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Laporan Sistem</h1>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        {{-- Card 1: Laporan Data Obat --}}
        <a href="{{ route('laporan.obat') }}" class="group flex flex-col justify-between rounded-3xl border border-[#E2E8F0] bg-white p-6 transition-colors hover:border-[#DDD6FE]">
            <div>
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] text-[#6D28D9]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" />
                            <path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7" />
                        </svg>
                    </span>
                    <span class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-0.5 text-[11.5px] font-medium text-[#475569]">
                        {{ $totalObat }} jenis obat
                    </span>
                </div>
                <h2 class="text-[16px] font-semibold text-[#0F172A] group-hover:text-[#6D28D9]">Laporan Data Obat</h2>
                <p class="mt-1.5 text-[13px] text-[#64748B]">Rekapitulasi master obat hewan, kategori, satuan, harga, stok layak pakai, dan estimasi nilai aset.</p>
            </div>
            <div class="mt-5 inline-flex items-center gap-1.5 text-[13px] font-medium text-[#6D28D9]">
                <span>Buka Laporan</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </div>
        </a>

        {{-- Card 2: Laporan Stok & Status Kedaluwarsa --}}
        <a href="{{ route('laporan.stok') }}" class="group flex flex-col justify-between rounded-3xl border border-[#E2E8F0] bg-white p-6 transition-colors hover:border-amber-200">
            <div>
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full border border-amber-200 bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </span>
                    <span class="rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11.5px] font-medium text-red-700">
                        {{ $totalPeringatan }} peringatan
                    </span>
                </div>
                <h2 class="text-[16px] font-semibold text-[#0F172A] group-hover:text-[#6D28D9]">Laporan Stok &amp; Kedaluwarsa</h2>
                <p class="mt-1.5 text-[13px] text-[#64748B]">Analisis seluruh batch aktif ({{ $totalBatchAktif }} batch) beserta klasifikasi Expired ({{ $totalExpired }}), Warning &le;30 hari, dan Aman.</p>
            </div>
            <div class="mt-5 inline-flex items-center gap-1.5 text-[13px] font-medium text-[#6D28D9]">
                <span>Buka Laporan</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </div>
        </a>

        {{-- Card 3: Laporan Mutasi Stok --}}
        <a href="{{ route('laporan.mutasi') }}" class="group flex flex-col justify-between rounded-3xl border border-[#E2E8F0] bg-white p-6 transition-colors hover:border-emerald-200">
            <div>
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full border border-emerald-200 bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                            <path d="M18 17V9" />
                            <path d="M13 17V5" />
                            <path d="M8 17v-3" />
                        </svg>
                    </span>
                    <span class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-0.5 text-[11.5px] font-medium text-[#475569]">
                        {{ $totalMutasi }} mutasi
                    </span>
                </div>
                <h2 class="text-[16px] font-semibold text-[#0F172A] group-hover:text-[#6D28D9]">Laporan Mutasi Stok</h2>
                <p class="mt-1.5 text-[13px] text-[#64748B]">Rincian keluar-masuk stok per nomor batch dengan filter rentang tanggal, tipe mutasi, dan selisih bersih.</p>
            </div>
            <div class="mt-5 inline-flex items-center gap-1.5 text-[13px] font-medium text-[#6D28D9]">
                <span>Buka Laporan</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </div>
        </a>
    </div>
@endsection
