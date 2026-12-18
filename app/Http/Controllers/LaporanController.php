<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\SatuanObat;
use App\Models\StokMutasi;
use App\Models\StokObat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Halaman menu utama Laporan Sistem (khusus Manager).
     */
    public function index(): View
    {
        $today = now()->toDateString();
        $warningLimit = now()->addDays(30)->toDateString();

        return view('laporan.index', [
            'totalObat' => Obat::query()->count(),
            'totalBatchAktif' => StokObat::query()->aktif()->count(),
            'totalPeringatan' => StokObat::query()->aktif()->whereDate('tanggal_expired', '<=', $warningLimit)->count(),
            'totalMutasi' => StokMutasi::query()->count(),
            'totalExpired' => StokObat::query()->aktif()->whereDate('tanggal_expired', '<=', $today)->count(),
        ]);
    }

    /**
     * Laporan Data Obat (filter kategori & satuan).
     */
    public function obat(Request $request): View
    {
        $data = $this->buildLaporanObatData($request);

        return view('laporan.obat', $data);
    }

    /**
     * Tampilan cetak resmi / PDF Laporan Data Obat.
     */
    public function cetakObat(Request $request): View
    {
        $data = $this->buildLaporanObatData($request);

        return view('laporan.cetak-obat', $data);
    }

    /**
     * Laporan Stok & Status Kedaluwarsa (filter status & kategori).
     */
    public function stok(Request $request): View
    {
        $data = $this->buildLaporanStokData($request);

        return view('laporan.stok', $data);
    }

    /**
     * Tampilan cetak resmi / PDF Laporan Stok & Status Kedaluwarsa.
     */
    public function cetakStok(Request $request): View
    {
        $data = $this->buildLaporanStokData($request);

        return view('laporan.cetak-stok', $data);
    }

    /**
     * Laporan Mutasi Stok Masuk & Keluar (filter tipe & rentang tanggal).
     */
    public function mutasi(Request $request): View
    {
        $data = $this->buildLaporanMutasiData($request);

        return view('laporan.mutasi', $data);
    }

    /**
     * Tampilan cetak resmi / PDF Laporan Mutasi Stok.
     */
    public function cetakMutasi(Request $request): View
    {
        $data = $this->buildLaporanMutasiData($request);

        return view('laporan.cetak-mutasi', $data);
    }

    /**
     * Susun query dan ringkasan untuk Laporan Data Obat.
     *
     * @return array<string, mixed>
     */
    private function buildLaporanObatData(Request $request): array
    {
        $kategoriId = $request->query('kategori_id');
        $satuanId = $request->query('satuan_id');
        $today = now()->toDateString();

        $obatList = Obat::query()
            ->with(['kategori', 'satuan'])
            ->withSum(['stokObat as stok_layak_sum' => fn ($q) => $q->layakPakai()], 'jumlah')
            ->withSum(['stokObat as stok_expired_sum' => fn ($q) => $q->aktif()->whereDate('tanggal_expired', '<=', $today)], 'jumlah')
            ->when($kategoriId !== null && $kategoriId !== '', fn ($q) => $q->where('kategori_id', (int) $kategoriId))
            ->when($satuanId !== null && $satuanId !== '', fn ($q) => $q->where('satuan_id', (int) $satuanId))
            ->orderBy('kode_obat')
            ->get();

        $selectedKategori = $kategoriId ? KategoriObat::find((int) $kategoriId) : null;
        $selectedSatuan = $satuanId ? SatuanObat::find((int) $satuanId) : null;

        return [
            'obatList' => $obatList,
            'kategoriOptions' => KategoriObat::query()->orderBy('nama')->get(),
            'satuanOptions' => SatuanObat::query()->orderBy('nama')->get(),
            'kategoriId' => $kategoriId,
            'satuanId' => $satuanId,
            'selectedKategori' => $selectedKategori,
            'selectedSatuan' => $selectedSatuan,
            'totalStokLayak' => round((float) $obatList->sum('stok_layak_sum'), 2),
            'totalNilaiAset' => round((float) $obatList->sum(fn (Obat $o): float => round((float) ($o->stok_layak_sum ?? 0), 2) * (float) $o->harga), 2),
        ];
    }

    /**
     * Susun query dan ringkasan untuk Laporan Stok & Status Kedaluwarsa.
     *
     * @return array<string, mixed>
     */
    private function buildLaporanStokData(Request $request): array
    {
        $status = (string) $request->query('status', 'semua');
        $kategoriId = $request->query('kategori_id');
        $today = now()->toDateString();
        $thirtyDaysLimit = now()->addDays(30)->toDateString();

        $baseQuery = StokObat::query()
            ->aktif()
            ->when($kategoriId !== null && $kategoriId !== '', function ($q) use ($kategoriId): void {
                $q->whereHas('obat', fn ($obatQ) => $obatQ->where('kategori_id', (int) $kategoriId));
            });

        $ringkasan = [
            'expired_batch' => (clone $baseQuery)->whereDate('tanggal_expired', '<=', $today)->count(),
            'expired_qty' => round((float) (clone $baseQuery)->whereDate('tanggal_expired', '<=', $today)->sum('jumlah'), 2),
            'warning_batch' => (clone $baseQuery)->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $thirtyDaysLimit)->count(),
            'warning_qty' => round((float) (clone $baseQuery)->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $thirtyDaysLimit)->sum('jumlah'), 2),
            'aman_batch' => (clone $baseQuery)->whereDate('tanggal_expired', '>', $thirtyDaysLimit)->count(),
            'aman_qty' => round((float) (clone $baseQuery)->whereDate('tanggal_expired', '>', $thirtyDaysLimit)->sum('jumlah'), 2),
        ];

        $batches = (clone $baseQuery)
            ->with(['obat.kategori', 'obat.satuan'])
            ->when($status === 'expired', fn ($q) => $q->whereDate('tanggal_expired', '<=', $today))
            ->when($status === 'warning', fn ($q) => $q->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $thirtyDaysLimit))
            ->when($status === 'aman', fn ($q) => $q->whereDate('tanggal_expired', '>', $thirtyDaysLimit))
            ->urutanFefo()
            ->get();

        return [
            'batches' => $batches,
            'status' => $status,
            'kategoriId' => $kategoriId,
            'selectedKategori' => $kategoriId ? KategoriObat::find((int) $kategoriId) : null,
            'kategoriOptions' => KategoriObat::query()->orderBy('nama')->get(),
            'ringkasan' => $ringkasan,
        ];
    }

    /**
     * Susun query dan ringkasan untuk Laporan Mutasi Stok (Masuk/Keluar).
     *
     * @return array<string, mixed>
     */
    private function buildLaporanMutasiData(Request $request): array
    {
        $tipe = (string) $request->query('tipe', '');
        $tanggalMulai = (string) $request->query('tanggal_mulai', '');
        $tanggalSelesai = (string) $request->query('tanggal_selesai', '');
        $search = trim((string) $request->query('search', ''));

        $baseQuery = StokMutasi::query()
            ->when(in_array($tipe, ['masuk', 'keluar'], true), fn ($q) => $q->where('tipe', $tipe))
            ->when($tanggalMulai !== '', fn ($q) => $q->whereDate('tanggal', '>=', $tanggalMulai))
            ->when($tanggalSelesai !== '', fn ($q) => $q->whereDate('tanggal', '<=', $tanggalSelesai))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nomor_batch', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('obat', function ($obatQ) use ($search): void {
                            $obatQ->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kode_obat', 'like', "%{$search}%");
                        });
                });
            });

        $totalMasuk = round((float) (clone $baseQuery)->where('tipe', 'masuk')->sum('jumlah'), 2);
        $totalKeluar = round((float) (clone $baseQuery)->where('tipe', 'keluar')->sum('jumlah'), 2);

        $mutasiList = (clone $baseQuery)
            ->with(['obat.satuan', 'user'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return [
            'mutasiList' => $mutasiList,
            'tipe' => $tipe,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'search' => $search,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'selisih' => round($totalMasuk - $totalKeluar, 2),
        ];
    }
}
