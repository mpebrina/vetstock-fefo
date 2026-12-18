<?php

namespace App\Http\Controllers;

use App\Http\Requests\StokKeluarRequest;
use App\Http\Requests\StokMasukRequest;
use App\Models\Obat;
use App\Models\StokObat;
use App\Services\FefoService;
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
        $totalStokLayak = (int) StokObat::query()->layakPakai()->sum('jumlah');
        $totalStokExpired = (int) StokObat::query()->aktif()->whereDate('tanggal_expired', '<=', $today)->sum('jumlah');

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

        $result = $this->fefoService->catatStokMasuk(
            obatId: (int) $validated['obat_id'],
            nomorBatch: $validated['nomor_batch'],
            jumlah: (int) $validated['jumlah'],
            tanggalExpired: $validated['tanggal_expired'],
            userId: (int) $request->user()->id,
            keterangan: $validated['keterangan'] ?? null,
            tanggalMasuk: $validated['tanggal_masuk'] ?? null,
        );

        $obat = Obat::query()->with('satuan')->findOrFail((int) $validated['obat_id']);
        $satuan = $obat->satuan?->nama ?? 'unit';

        return redirect()
            ->route('stok.index')
            ->with(
                'success',
                "Stok masuk berhasil dicatat: +{$validated['jumlah']} {$satuan} {$obat->nama_obat} (Batch {$result['stok_obat']->nomor_batch})."
            );
    }

    /**
     * Tampilkan form pencatatan stok keluar dengan preview algoritma FEFO.
     */
    public function createKeluar(Request $request): View
    {
        $obatOptions = Obat::query()
            ->with('satuan')
            ->withSum(['stokObat as stok_layak_sum' => fn ($query) => $query->layakPakai()], 'jumlah')
            ->orderBy('nama_obat')
            ->get();

        $selectedObatId = old('obat_id', $request->query('obat_id'));
        $initialJumlah = (int) old('jumlah', 0);
        $initialPreview = null;

        if ($selectedObatId !== null && $selectedObatId !== '' && Obat::query()->whereKey((int) $selectedObatId)->exists()) {
            $initialPreview = $this->fefoService->simulasiAlokasiFefo((int) $selectedObatId, $initialJumlah);
        }

        return view('stok.keluar', [
            'obatOptions' => $obatOptions,
            'selectedObatId' => $selectedObatId,
            'initialPreview' => $initialPreview,
        ]);
    }

    /**
     * Endpoint JSON preview alokasi batch FEFO sebelum konfirmasi stok keluar.
     */
    public function previewFefo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'obat_id' => ['required', 'integer', 'exists:obat,id'],
            'jumlah' => ['nullable', 'integer', 'min:0'],
        ]);

        $preview = $this->fefoService->simulasiAlokasiFefo(
            obatId: (int) $validated['obat_id'],
            jumlahKeluar: (int) ($validated['jumlah'] ?? 0),
        );

        return response()->json($preview);
    }

    /**
     * Proses pengeluaran stok menggunakan algoritma FEFO.
     */
    public function storeKeluar(StokKeluarRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $result = $this->fefoService->keluarkanStokFefo(
            obatId: (int) $validated['obat_id'],
            jumlahKeluar: (int) $validated['jumlah'],
            userId: (int) $request->user()->id,
            keterangan: $validated['keterangan'] ?? null,
        );

        $satuan = $result['obat']->satuan?->nama ?? 'unit';
        $detailBatch = collect($result['rincian'])
            ->map(fn (array $item): string => "Batch {$item['nomor_batch']} (-{$item['jumlah']})")
            ->implode(', ');

        return redirect()
            ->route('stok.index')
            ->with(
                'success',
                "Pengeluaran FEFO berhasil: {$result['total_keluar']} {$satuan} {$result['obat']->nama_obat} dipotong dari {$detailBatch}."
            );
    }
}
