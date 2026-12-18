@extends('layouts.app')

@section('title', 'Laporan Stok & Status Kedaluwarsa')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('laporan.index') }}" class="shrink-0 hover:text-[#6D28D9]">Laporan</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Stok &amp; Kedaluwarsa</span>
@endsection

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Laporan Stok &amp; Status Kedaluwarsa</h1>
        </div>
        <a
            href="{{ route('laporan.stok.cetak', array_filter(['status' => $status, 'kategori_id' => $kategoriId])) }}"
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

    {{-- 3 Classification Summary Cards --}}
    <div class="mb-5 grid grid-cols-1 gap-3 sm:mb-6 sm:grid-cols-3 sm:gap-4">
        <div class="rounded-2xl border border-red-200 bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-red-700">Sudah Expired (&le;0 Hari)</p>
            <p class="mt-2 text-2xl font-semibold text-red-600">{{ $ringkasan['expired_batch'] }} <span class="text-sm font-normal text-[#64748B]">batch</span></p>
            <p class="mt-1 text-[12px] text-[#64748B]">@qty($ringkasan['expired_qty']) unit tidak layak pakai</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-amber-700">Hampir Expired (&le;30 Hari)</p>
            <p class="mt-2 text-2xl font-semibold text-amber-700">{{ $ringkasan['warning_batch'] }} <span class="text-sm font-normal text-[#64748B]">batch</span></p>
            <p class="mt-1 text-[12px] text-[#64748B]">@qty($ringkasan['warning_qty']) unit prioritas FEFO</p>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-white p-4 sm:rounded-3xl sm:p-5">
            <p class="text-[12px] font-medium text-emerald-700">Aman (&gt;30 Hari)</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-700">{{ $ringkasan['aman_batch'] }} <span class="text-sm font-normal text-[#64748B]">batch</span></p>
            <p class="mt-1 text-[12px] text-[#64748B]">@qty($ringkasan['aman_qty']) unit stok aman</p>
        </div>
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-white sm:rounded-3xl">
        <div class="border-b border-[#E2E8F0] p-4 sm:px-6">
            <form method="GET" action="{{ route('laporan.stok') }}" class="grid grid-cols-1 gap-2.5 sm:flex sm:flex-wrap sm:items-center">
                <select name="status" aria-label="Filter Status" class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] focus:border-[#6D28D9] focus:bg-white focus:outline-none">
                    <option value="semua" @selected($status === 'semua')>Semua Status</option>
                    <option value="expired" @selected($status === 'expired')>Sudah Expired</option>
                    <option value="warning" @selected($status === 'warning')>Hampir Expired (&le;30 Hari)</option>
                    <option value="aman" @selected($status === 'aman')>Aman (&gt;30 Hari)</option>
                </select>
                <select name="kategori_id" aria-label="Filter Kategori" class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-[13px] text-[#334155] focus:border-[#6D28D9] focus:bg-white focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriOptions as $kat)
                        <option value="{{ $kat->id }}" @selected((string) $kategoriId === (string) $kat->id)>{{ $kat->nama }}</option>
                    @endforeach
                </select>
                <button type="submit" class="cursor-pointer rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-[13px] font-medium text-[#334155] hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]">Terapkan</button>
                @if ($status !== 'semua' || $kategoriId)
                    <a href="{{ route('laporan.stok') }}" class="rounded-full px-3 py-2 text-center text-[12.5px] font-medium text-[#64748B] hover:text-[#0F172A]">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-[13px]">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11.5px] font-semibold tracking-wide text-[#64748B] uppercase">
                        <th class="px-6 py-3">Obat Hewan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Nomor Batch</th>
                        <th class="px-4 py-3">Tanggal Masuk</th>
                        <th class="px-4 py-3">Tanggal Expired</th>
                        <th class="px-4 py-3 text-right">Stok</th>
                        <th class="px-6 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($batches as $batch)
                        @php $badge = $batch->status_kedaluwarsa; @endphp
                        <tr class="hover:bg-[#F8FAFC]/80">
                            <td class="px-6 py-3 font-medium text-[#0F172A]">
                                {{ $batch->obat->nama_obat }}
                                <span class="block text-[11.5px] font-normal text-[#64748B]">{{ $batch->obat->kode_obat }}</span>
                            </td>
                            <td class="px-4 py-3 text-[#475569]">{{ $batch->obat->kategori?->nama }}</td>
                            <td class="px-4 py-3 font-mono text-[12.5px] text-[#334155]">{{ $batch->nomor_batch }}</td>
                            <td class="px-4 py-3 text-[#475569]">{{ $batch->tanggal_masuk->format('d M Y') }}</td>
                            <td class="px-4 py-3 font-medium text-[#0F172A]">{{ $batch->tanggal_expired->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-[#0F172A]">@qty($batch->jumlah) {{ $batch->obat->satuan?->nama }}</td>
                            <td class="px-6 py-3 text-center">
                                @if ($badge === 'expired')
                                    <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700">Expired</span>
                                @elseif ($badge === 'warning')
                                    <span class="inline-flex rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700">Warning ({{ $batch->sisa_hari }}h)</span>
                                @else
                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-[#64748B]">Tidak ada data batch sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
