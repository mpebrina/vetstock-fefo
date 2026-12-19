<?php

namespace App\Http\Controllers;

use App\Http\Requests\StokKeluarRequest;
use App\Http\Requests\StokMasukRequest;
use App\Http\Requests\StokRacikanRequest;
use App\Models\Obat;
use App\Models\StokObat;
use App\Services\FefoService;
use App\Support\Qty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokObatController extends Controller
{
    public function __construct(public FefoService $fefoService) {}

    /**
     * Tampilkan daftar stok obat per batch terurut FEFO beserta pencarian & filter.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $obatId = $request->query('obat_id');
        $status = (string) $request->query('status', 'aktif');
        $today = now()->toDateString();
        $warningLimit = now()->addDays(30)->toDateString();

        $stokList = StokObat::query()
            ->with(['obat.kategori', 'obat.satuan'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nomor_batch', 'like', "%{$search}%")
                        ->orWhereHas('obat', function ($obatQuery) use ($search): void {
                            $obatQuery->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kode_obat', 'like', "%{$search}%");
                        });
                });
            })
            ->when($obatId !== null && $obatId !== '', fn ($query) => $query->where('obat_id', (int) $obatId))
            ->when($status === 'aktif', fn ($query) => $query->where('jumlah', '>', 0))
            ->when($status === 'layak', fn ($query) => $query->where('jumlah', '>', 0)->whereDate('tanggal_expired', '>', $today))
            ->when($status === 'warning', fn ($query) => $query->where('jumlah', '>', 0)->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $warningLimit))
            ->when($status === 'expired', fn ($query) => $query->where('jumlah', '>', 0)->whereDate('tanggal_expired', '<=', $today))
            ->when($status === 'habis', fn ($query) => $query->where('jumlah', '<=', 0))
            ->urutanFefo()
            ->paginate(12)
            ->withQueryString();

        $totalBatchAktif = StokObat::query()->aktif()->count();
        $totalStokLayak = round((float) StokObat::query()->layakPakai()->sum('jumlah'), 2);
        $totalStokExpired = round((float) StokObat::query()->aktif()->whereDate('tanggal_expired', '<=', $today)->sum('jumlah'), 2);

        return view('stok.index', [
            'stokList' => $stokList,
            'obatOptions' => Obat::query()->orderBy('nama_obat')->get(['id', 'kode_obat', 'nama_obat']),
            'search' => $search,
            'obatId' => $obatId,
            'status' => $status,
            'totalBatchAktif' => $totalBatchAktif,
            'totalStokLayak' => $totalStokLayak,
            'totalStokExpired' => $totalStokExpired,
        ]);
    }

    /**
     * Tampilkan form pencatatan stok masuk.
     */
    public function createMasuk(Request $request): View
    {
        $obatOptions = Obat::query()
            ->with('satuan')
            ->withSum(['stokObat as stok_layak_sum' => fn ($query) => $query->layakPakai()], 'jumlah')
            ->orderBy('nama_obat')
            ->get();

        return view('stok.masuk', [
            'obatOptions' => $obatOptions,
            'selectedObatId' => $request->query('obat_id'),
        ]);
    }

    /**
     * Simpan transaksi stok masuk (batch baru + mutasi masuk).
     */
    public function storeMasuk(StokMasukRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $jumlah = round((float) $validated['jumlah'], 2);

        $result = $this->fefoService->catatStokMasuk(
            obatId: (int) $validated['obat_id'],
            nomorBatch: $validated['nomor_batch'] ?? null,
            jumlah: $jumlah,
            tanggalExpired: $validated['tanggal_expired'],
            userId: (int) $request->user()->id,
            keterangan: $validated['keterangan'] ?? null,
            tanggalMasuk: $validated['tanggal_masuk'] ?? null,
        );

        $obat = Obat::query()->with('satuan')->findOrFail((int) $validated['obat_id']);
        $satuan = $obat->satuan?->nama ?? 'unit';
        $jumlahFormatted = Qty::format($jumlah);

        return redirect()
            ->route('stok.index')
            ->with(
                'success',
                "Stok masuk berhasil dicatat: +{$jumlahFormatted} {$satuan} {$obat->nama_obat} (Batch {$result['stok_obat']->nomor_batch})."
            );
    }

    /**
     * Tampilkan form pencatatan stok keluar (mode Pengeluaran Tunggal & Pengeluaran Racikan FEFO).
     */
    public function createKeluar(Request $request): View
    {
        $obatOptions = Obat::query()
            ->with('satuan')
            ->withSum(['stokObat as stok_layak_sum' => fn ($query) => $query->layakPakai()], 'jumlah')
            ->orderBy('nama_obat')
            ->get();

        $selectedObatId = old('obat_id', $request->query('obat_id'));
        $initialJumlah = round((float) old('jumlah', 0), 2);
        $initialPreview = null;

        if ($selectedObatId !== null && $selectedObatId !== '' && Obat::query()->whereKey((int) $selectedObatId)->exists()) {
            $initialPreview = $this->fefoService->simulasiAlokasiFefo((int) $selectedObatId, $initialJumlah);
        }

        $activeMode = old('mode', $request->query('mode', 'tunggal'));
        if ($activeMode !== 'racikan' && (old('nama_racikan') !== null || old('items') !== null)) {
            $activeMode = 'racikan';
        }

        return view('stok.keluar', [
            'obatOptions' => $obatOptions,
            'selectedObatId' => $selectedObatId,
            'initialPreview' => $initialPreview,
            'activeMode' => $activeMode === 'racikan' ? 'racikan' : 'tunggal',
        ]);
    }

    /**
     * Endpoint JSON preview alokasi batch FEFO untuk pengeluaran tunggal.
     */
    public function previewFefo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'obat_id' => ['required', 'integer', 'exists:obat,id'],
            'jumlah' => ['nullable', 'numeric', 'min:0'],
        ]);

        $preview = $this->fefoService->simulasiAlokasiFefo(
            obatId: (int) $validated['obat_id'],
            jumlahKeluar: round((float) ($validated['jumlah'] ?? 0), 2),
        );

        return response()->json($preview);
    }

    /**
     * Proses pengeluaran stok tunggal menggunakan algoritma FEFO.
     */
    public function storeKeluar(StokKeluarRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $result = $this->fefoService->keluarkanStokFefo(
            obatId: (int) $validated['obat_id'],
            jumlahKeluar: round((float) $validated['jumlah'], 2),
            userId: (int) $request->user()->id,
            keterangan: $validated['keterangan'] ?? null,
        );

        $satuan = $result['obat']->satuan?->nama ?? 'unit';
        $totalKeluarFormatted = Qty::format($result['total_keluar']);
        $detailBatch = collect($result['rincian'])
            ->map(fn (array $item): string => 'Batch '.$item['nomor_batch'].' (-'.Qty::format($item['jumlah']).')')
            ->implode(', ');

        return redirect()
            ->route('stok.index')
            ->with(
                'success',
                "Pengeluaran FEFO berhasil: {$totalKeluarFormatted} {$satuan} {$result['obat']->nama_obat} dipotong dari {$detailBatch}."
            );
    }

    /**
     * Endpoint JSON preview alokasi batch FEFO untuk pengeluaran obat racikan (multi-obat).
     */
    public function previewRacikanFefo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obat,id'],
            'items.*.jumlah' => ['nullable', 'numeric', 'min:0'],
        ]);

        $items = collect($validated['items'])
            ->map(fn (array $row): array => [
                'obat_id' => (int) $row['obat_id'],
                'jumlah' => round((float) ($row['jumlah'] ?? 0), 2),
            ])
            ->values()
            ->all();

        return response()->json($this->fefoService->simulasiAlokasiRacikanFefo($items));
    }

    /**
     * Proses pengeluaran obat racikan (multi-obat) secara atomik berbasis FEFO.
     */
    public function storeKeluarRacikan(StokRacikanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $items = collect($validated['items'])
            ->map(fn (array $row): array => [
                'obat_id' => (int) $row['obat_id'],
                'jumlah' => round((float) $row['jumlah'], 2),
            ])
            ->values()
            ->all();

        $result = $this->fefoService->keluarkanStokRacikanFefo(
            namaRacikan: $validated['nama_racikan'],
            items: $items,
            userId: (int) $request->user()->id,
            hasilRacikan: $validated['hasil_racikan'] ?? null,
        );

        $ringkasan = collect($result['hasil'])
            ->map(function (array $entry): string {
                $satuan = $entry['obat']->satuan?->nama ?? 'unit';
                $qty = Qty::format($entry['total_keluar']);
                $batches = collect($entry['rincian'])
                    ->map(fn (array $b): string => $b['nomor_batch'].' (-'.Qty::format($b['jumlah']).')')
                    ->implode(', ');

                return "{$entry['obat']->nama_obat} {$qty} {$satuan} [{$batches}]";
            })
            ->implode('; ');

        return redirect()
            ->route('stok.index')
            ->with('success', "Pengeluaran {$result['keterangan']} ({$result['kode_referensi']}) berhasil: {$ringkasan}.");
    }
}
