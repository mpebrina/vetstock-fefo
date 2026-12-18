@extends('layouts.app')

@section('title', 'Stok Keluar (FEFO)')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('stok.index') }}" class="shrink-0 hover:text-[#6D28D9]">Stok Obat</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Stok Keluar FEFO</span>
@endsection

@section('content')
    <div class="mb-5 sm:mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Pengeluaran Obat (Algoritma FEFO)</h1>
        <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">
            Sistem otomatis memprioritaskan batch layak pakai dengan tanggal kedaluwarsa terdekat dan mendukung split batch otomatis.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        {{-- Left Column: Form Input --}}
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:rounded-3xl sm:p-7 xl:col-span-5">
            <h2 class="mb-4 text-[15px] font-semibold text-[#0F172A]">Form Pengeluaran Obat</h2>

            <form method="POST" action="{{ route('stok.keluar.store') }}" id="form-stok-keluar" class="space-y-4">
                @csrf

                <div>
                    <label for="obat_id" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Pilih Obat Hewan <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="obat_id"
                        name="obat_id"
                        required
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('obat_id'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('obat_id'),
                        ])
                    >
                        <option value="">-- Pilih Obat --</option>
                        @foreach ($obatOptions as $obat)
                            <option
                                value="{{ $obat->id }}"
                                @selected((string) $selectedObatId === (string) $obat->id)
                            >
                                {{ $obat->kode_obat }} — {{ $obat->nama_obat }} (Layak: {{ (int) ($obat->stok_layak_sum ?? 0) }} {{ $obat->satuan?->nama }})
                            </option>
                        @endforeach
                    </select>
                    @error('obat_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Jumlah Keluar <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="jumlah"
                        name="jumlah"
                        type="number"
                        min="1"
                        step="1"
                        value="{{ old('jumlah') }}"
                        required
                        placeholder="Masukkan jumlah obat yang dikeluarkan"
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('jumlah'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('jumlah'),
                        ])
                    >
                    @error('jumlah')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="keterangan" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                        Keterangan
                    </label>
                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="3"
                        placeholder="Contoh: Pengeluaran resep pasien klinik hewan..."
                        @class([
                            'block w-full rounded-xl border px-3.5 py-2.5 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('keterangan'),
                            'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('keterangan'),
                        ])
                    >{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-2.5 border-t border-[#E2E8F0] pt-4 sm:flex-row sm:items-center sm:justify-end">
                    <a
                        href="{{ route('stok.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2.5 text-[13px] font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A] sm:w-auto sm:py-2"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        id="btn-submit-fefo"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-full bg-[#6D28D9] px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#5B21B6] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto sm:py-2"
                    >
                        <span>Konfirmasi Pengeluaran FEFO</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Right Column: Live FEFO Allocation Preview Panel --}}
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:rounded-3xl sm:p-7 xl:col-span-7">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#0F172A]">Preview Alokasi Batch FEFO</h2>
                    <p class="mt-0.5 text-[12.5px] text-[#64748B]">Urutan batch yang akan dipotong sebelum konfirmasi transaksi</p>
                </div>
                <span id="preview-split-badge" class="hidden rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-3 py-1 text-[11px] font-medium text-[#6D28D9]">
                    Split Batch Otomatis
                </span>
            </div>

            {{-- Empty State --}}
            <div id="fefo-empty-state" class="rounded-2xl border border-dashed border-[#E2E8F0] bg-[#F8FAFC] px-5 py-12 text-center">
                <p class="text-[13.5px] font-medium text-[#334155]">Pilih obat hewan terlebih dahulu</p>
                <p class="mt-1 text-[12.5px] text-[#64748B]">
                    Daftar batch layak pakai terurut FEFO (expired terdekat &rarr; masuk terawal) akan ditampilkan secara otomatis di sini.
                </p>
            </div>

            {{-- Preview Content --}}
            <div id="fefo-preview-content" class="hidden space-y-4">
                {{-- Summary Strip --}}
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5">
                        <p class="text-[11px] text-[#64748B]">Stok Layak Pakai</p>
                        <p id="preview-total-layak" class="mt-0.5 text-[15px] font-semibold text-emerald-700">0</p>
                    </div>
                    <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5">
                        <p class="text-[11px] text-[#64748B]">Jumlah Diminta</p>
                        <p id="preview-jumlah-diminta" class="mt-0.5 text-[15px] font-semibold text-[#6D28D9]">0</p>
                    </div>
                    <div class="col-span-2 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 sm:col-span-1">
                        <p class="text-[11px] text-[#64748B]">Sisa Setelah Keluar</p>
                        <p id="preview-sisa-akhir" class="mt-0.5 text-[15px] font-semibold text-[#0F172A]">0</p>
                    </div>
                </div>

                {{-- Expired Skip Notice --}}
                <div id="preview-expired-notice" class="hidden flex items-start gap-2.5 rounded-2xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-[12.5px] text-amber-800">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                    <span id="preview-expired-text"></span>
                </div>

                {{-- Insufficient Stock Alert --}}
                <div id="preview-insufficient-alert" class="hidden flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-[12.5px] text-red-700">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                    <span id="preview-insufficient-text"></span>
                </div>

                {{-- Batch Allocation List --}}
                <div id="preview-batch-list" class="space-y-2.5"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const obatSelect = document.getElementById('obat_id');
            const jumlahInput = document.getElementById('jumlah');
            const submitBtn = document.getElementById('btn-submit-fefo');
            const emptyState = document.getElementById('fefo-empty-state');
            const previewContent = document.getElementById('fefo-preview-content');
            const splitBadge = document.getElementById('preview-split-badge');
            const totalLayakEl = document.getElementById('preview-total-layak');
            const jumlahDimintaEl = document.getElementById('preview-jumlah-diminta');
            const sisaAkhirEl = document.getElementById('preview-sisa-akhir');
            const expiredNotice = document.getElementById('preview-expired-notice');
            const expiredText = document.getElementById('preview-expired-text');
            const insufficientAlert = document.getElementById('preview-insufficient-alert');
            const insufficientText = document.getElementById('preview-insufficient-text');
            const batchListEl = document.getElementById('preview-batch-list');

            const previewUrl = @json(route('stok.preview-fefo'));
            const initialPreview = @json($initialPreview);
            let debounceTimer = null;

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text ?? '';
                return div.innerHTML;
            }

            function renderPreview(data) {
                if (!data) {
                    emptyState.classList.remove('hidden');
                    previewContent.classList.add('hidden');
                    splitBadge.classList.add('hidden');
                    submitBtn.disabled = false;
                    return;
                }

                emptyState.classList.add('hidden');
                previewContent.classList.remove('hidden');

                const satuan = data.obat.satuan;
                const diminta = Number(data.jumlah_diminta || 0);
                const layak = Number(data.total_layak_pakai || 0);

                totalLayakEl.textContent = `${layak.toLocaleString('id-ID')} ${satuan}`;
                jumlahDimintaEl.textContent = `${diminta.toLocaleString('id-ID')} ${satuan}`;
                sisaAkhirEl.textContent = data.cukup
                    ? `${(layak - diminta).toLocaleString('id-ID')} ${satuan}`
                    : 'Tidak mencukupi';

                splitBadge.classList.toggle('hidden', !data.split_batch);

                if (data.jumlah_batch_expired > 0) {
                    expiredNotice.classList.remove('hidden');
                    expiredText.textContent = `Terdapat ${data.total_expired} ${satuan} pada ${data.jumlah_batch_expired} batch expired yang otomatis dilewati dan tidak akan dipotong.`;
                } else {
                    expiredNotice.classList.add('hidden');
                }

                if (!data.cukup && diminta > 0) {
                    insufficientAlert.classList.remove('hidden');
                    insufficientText.textContent = `Jumlah keluar (${diminta} ${satuan}) melebihi stok layak pakai yang tersedia (${layak} ${satuan}). Transaksi tidak dapat diproses.`;
                    submitBtn.disabled = true;
                } else if (layak === 0) {
                    insufficientAlert.classList.remove('hidden');
                    insufficientText.textContent = `Tidak ada stok layak pakai untuk ${data.obat.nama_obat}.`;
                    submitBtn.disabled = true;
                } else {
                    insufficientAlert.classList.add('hidden');
                    submitBtn.disabled = false;
                }

                if (!data.alokasi || data.alokasi.length === 0) {
                    batchListEl.innerHTML = `
                        <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-6 text-center text-[13px] text-[#64748B]">
                            Tidak ada batch layak pakai (non-expired) yang tersedia untuk obat ini.
                        </div>
                    `;
                    return;
                }

                batchListEl.innerHTML = data.alokasi.map(function (item) {
                    const willCut = item.akan_dipotong > 0;
                    const cardClass = willCut
                        ? 'border-[#DDD6FE] bg-[#F5F3FF]/60'
                        : 'border-[#E2E8F0] bg-[#F8FAFC]';

                    const statusBadge = item.status_kedaluwarsa === 'warning'
                        ? `<span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10.5px] font-medium text-amber-700">Warning (${item.sisa_hari} hari)</span>`
                        : `<span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10.5px] font-medium text-emerald-700">Aman (${item.sisa_hari} hari)</span>`;

                    const cutBadge = willCut
                        ? `<span class="rounded-full bg-[#6D28D9] px-2.5 py-0.5 text-[11px] font-semibold text-white">Dipotong -${item.akan_dipotong} ${escapeHtml(satuan)}</span>`
                        : `<span class="rounded-full border border-[#E2E8F0] bg-white px-2.5 py-0.5 text-[11px] font-medium text-[#64748B]">Tidak terpotong</span>`;

                    return `
                        <div class="rounded-2xl border ${cardClass} p-3.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full ${willCut ? 'bg-[#6D28D9] text-white' : 'bg-white border border-[#E2E8F0] text-[#475569]'} text-[11px] font-semibold">
                                        #${item.prioritas}
                                    </span>
                                    <span class="font-mono text-[13px] font-semibold text-[#0F172A]">${escapeHtml(item.nomor_batch)}</span>
                                    ${statusBadge}
                                </div>
                                ${cutBadge}
                            </div>
                            <div class="mt-2.5 grid grid-cols-2 gap-2 text-[12px] text-[#475569] sm:grid-cols-4">
                                <div>
                                    <span class="block text-[10.5px] text-[#64748B]">Tgl Masuk</span>
                                    <span>${escapeHtml(item.tanggal_masuk)}</span>
                                </div>
                                <div>
                                    <span class="block text-[10.5px] text-[#64748B]">Tgl Expired</span>
                                    <span class="font-medium text-[#0F172A]">${escapeHtml(item.tanggal_expired)}</span>
                                </div>
                                <div>
                                    <span class="block text-[10.5px] text-[#64748B]">Stok Awal</span>
                                    <span class="font-medium text-[#0F172A]">${item.stok_tersedia} ${escapeHtml(satuan)}</span>
                                </div>
                                <div>
                                    <span class="block text-[10.5px] text-[#64748B]">Sisa Akhir</span>
                                    <span class="font-semibold ${item.sisa_setelah_potong === 0 && willCut ? 'text-[#6D28D9]' : 'text-[#0F172A]'}">${item.sisa_setelah_potong} ${escapeHtml(satuan)}</span>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            async function fetchPreview() {
                const obatId = obatSelect.value;
                if (!obatId) {
                    renderPreview(null);
                    return;
                }

                const jumlah = Math.max(0, parseInt(jumlahInput.value || '0', 10) || 0);
                const params = new URLSearchParams({ obat_id: obatId, jumlah: String(jumlah) });

                try {
                    const response = await fetch(`${previewUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    renderPreview(data);
                } catch (error) {
                    // Keep form functional; server-side FEFO validation still guards submission.
                }
            }

            obatSelect.addEventListener('change', fetchPreview);
            jumlahInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fetchPreview, 150);
            });

            if (initialPreview) {
                renderPreview(initialPreview);
            }
        });
    </script>
@endpush
