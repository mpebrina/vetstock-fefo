<?php

namespace App\Services;

use App\Models\Obat;
use App\Models\StokMutasi;
use App\Models\StokObat;
use App\Support\Qty;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FefoService
{
    /**
     * Catat stok masuk sebagai batch baru di stok_obat dan log di stok_mutasi (tipe = masuk).
     *
     * @return array{stok_obat: StokObat, stok_mutasi: StokMutasi}
     */
    public function catatStokMasuk(
        int $obatId,
        ?string $nomorBatch,
        float $jumlah,
        string $tanggalExpired,
        int $userId,
        ?string $keterangan = null,
        ?string $tanggalMasuk = null
    ): array {
        $jumlah = round($jumlah, 2);

        if ($jumlah < 0.01) {
            throw ValidationException::withMessages([
                'jumlah' => 'Jumlah masuk minimal 0.01.',
            ]);
        }

        $tanggal = $tanggalMasuk ?? now()->toDateString();
        $batchInput = trim((string) ($nomorBatch ?? ''));

        return DB::transaction(function () use ($obatId, $batchInput, $jumlah, $tanggalExpired, $userId, $keterangan, $tanggal): array {
            $resolvedBatch = $batchInput !== '' ? $batchInput : $this->generateNomorBatchOtomatis();

            $stokObat = StokObat::create([
                'obat_id' => $obatId,
                'nomor_batch' => $resolvedBatch,
                'jumlah' => $jumlah,
                'tanggal_masuk' => $tanggal,
                'tanggal_expired' => $tanggalExpired,
            ]);

            $stokMutasi = StokMutasi::create([
                'obat_id' => $obatId,
                'stok_obat_id' => $stokObat->id,
                'tipe' => 'masuk',
                'jumlah' => $jumlah,
                'nomor_batch' => $resolvedBatch,
                'tanggal_expired' => $tanggalExpired,
                'keterangan' => $keterangan,
                'user_id' => $userId,
                'tanggal' => $tanggal,
            ]);

            return [
                'stok_obat' => $stokObat,
                'stok_mutasi' => $stokMutasi,
            ];
        });
    }

    /**
     * Generate nomor batch internal unik harian berformat AUTO-YYYYMMDD-XXX.
     */
    private function generateNomorBatchOtomatis(): string
    {
        $prefix = 'AUTO-'.now()->format('Ymd').'-';

        $lastStokBatch = StokObat::query()
            ->where('nomor_batch', 'like', "{$prefix}%")
            ->orderByDesc('nomor_batch')
            ->lockForUpdate()
            ->value('nomor_batch');

        $lastMutasiBatch = StokMutasi::query()
            ->where('nomor_batch', 'like', "{$prefix}%")
            ->orderByDesc('nomor_batch')
            ->lockForUpdate()
            ->value('nomor_batch');

        $maxNumber = 0;
        foreach ([$lastStokBatch, $lastMutasiBatch] as $candidate) {
            if (is_string($candidate) && str_starts_with($candidate, $prefix)) {
                $suffix = substr($candidate, strlen($prefix));
                if (ctype_digit($suffix)) {
                    $maxNumber = max($maxNumber, (int) $suffix);
                }
            }
        }

        return $prefix.str_pad((string) ($maxNumber + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Simulasi alokasi pengeluaran FEFO (read-only) untuk 1 obat sebelum konfirmasi.
     *
     * @return array{
     *     obat: array{id: int, kode_obat: string, nama_obat: string, satuan: string},
     *     jumlah_diminta: float,
     *     total_layak_pakai: float,
     *     total_expired: float,
     *     jumlah_batch_expired: int,
     *     cukup: bool,
     *     split_batch: bool,
     *     alokasi: array<int, array{
     *         prioritas: int,
     *         stok_obat_id: int,
     *         nomor_batch: string,
     *         tanggal_masuk: string,
     *         tanggal_expired: string,
     *         sisa_hari: int,
     *         status_kedaluwarsa: string,
     *         stok_tersedia: float,
     *         akan_dipotong: float,
     *         sisa_setelah_potong: float
     *     }>
     * }
     */
    public function simulasiAlokasiFefo(int $obatId, float $jumlahKeluar = 0.0): array
    {
        $obat = Obat::query()->with('satuan')->findOrFail($obatId);
        $today = now()->toDateString();
        $jumlahKeluar = round(max(0.0, $jumlahKeluar), 2);

        $eligibleBatches = StokObat::query()
            ->where('obat_id', $obatId)
            ->where('jumlah', '>', 0)
            ->whereDate('tanggal_expired', '>', $today)
            ->orderBy('tanggal_expired', 'asc')
            ->orderBy('tanggal_masuk', 'asc')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $expiredQuery = StokObat::query()
            ->where('obat_id', $obatId)
            ->where('jumlah', '>', 0)
            ->whereDate('tanggal_expired', '<=', $today);

        $jumlahBatchExpired = (clone $expiredQuery)->count();
        $totalExpired = round((float) $expiredQuery->sum('jumlah'), 2);

        $totalLayak = round((float) $eligibleBatches->sum('jumlah'), 2);
        $qSisa = $jumlahKeluar;
        $alokasi = [];
        $batchTerpotongCount = 0;

        foreach ($eligibleBatches as $index => $batch) {
            $stokTersedia = round((float) $batch->jumlah, 2);
            $akanDipotong = $qSisa > 0 ? round(min($qSisa, $stokTersedia), 2) : 0.0;

            if ($akanDipotong > 0) {
                $batchTerpotongCount++;
            }

            $sisaSetelahPotong = round($stokTersedia - $akanDipotong, 2);

            $alokasi[] = [
                'prioritas' => $index + 1,
                'stok_obat_id' => $batch->id,
                'nomor_batch' => $batch->nomor_batch,
                'tanggal_masuk' => $batch->tanggal_masuk->format('d M Y'),
                'tanggal_expired' => $batch->tanggal_expired->format('d M Y'),
                'sisa_hari' => $batch->sisa_hari,
                'status_kedaluwarsa' => $batch->status_kedaluwarsa,
                'stok_tersedia' => $stokTersedia,
                'akan_dipotong' => $akanDipotong,
                'sisa_setelah_potong' => $sisaSetelahPotong,
            ];

            $qSisa = round($qSisa - $akanDipotong, 2);
        }

        return [
            'obat' => [
                'id' => $obat->id,
                'kode_obat' => $obat->kode_obat,
                'nama_obat' => $obat->nama_obat,
                'satuan' => $obat->satuan?->nama ?? 'Unit',
            ],
            'jumlah_diminta' => $jumlahKeluar,
            'total_layak_pakai' => $totalLayak,
            'total_expired' => $totalExpired,
            'jumlah_batch_expired' => $jumlahBatchExpired,
            'cukup' => $jumlahKeluar <= $totalLayak,
            'split_batch' => $batchTerpotongCount > 1,
            'alokasi' => $alokasi,
        ];
    }

    /**
     * Simulasi alokasi FEFO (read-only) untuk daftar komposisi obat racikan.
     *
     * @param  array<int, array{obat_id: int, jumlah: float}>  $items
     * @return array{
     *     has_duplicate: bool,
     *     semua_cukup: bool,
     *     items: array<int, array<string, mixed>>
     * }
     */
    public function simulasiAlokasiRacikanFefo(array $items): array
    {
        $seenObatIds = [];
        $hasDuplicate = false;
        $semuaCukup = true;
        $results = [];

        foreach ($items as $item) {
            $obatId = (int) ($item['obat_id'] ?? 0);
            $jumlah = round((float) ($item['jumlah'] ?? 0), 2);

            if ($obatId <= 0) {
                continue;
            }

            $isDuplicate = isset($seenObatIds[$obatId]);
            $seenObatIds[$obatId] = true;

            if ($isDuplicate) {
                $hasDuplicate = true;
            }

            $simulasi = $this->simulasiAlokasiFefo($obatId, $jumlah);
            $simulasi['is_duplicate'] = $isDuplicate;

            if (! $simulasi['cukup'] || $simulasi['total_layak_pakai'] <= 0) {
                $semuaCukup = false;
            }

            $results[] = $simulasi;
        }

        return [
            'has_duplicate' => $hasDuplicate,
            'semua_cukup' => $semuaCukup && ! $hasDuplicate && count($results) > 0,
            'items' => $results,
        ];
    }

    /**
     * Proses pengeluaran 1 obat menggunakan algoritma FEFO di dalam DB::transaction dengan row locking.
     *
     * @return array{
     *     obat: Obat,
     *     total_keluar: float,
     *     sisa_stok_layak: float,
     *     rincian: array<int, array{
     *         stok_obat_id: int,
     *         nomor_batch: string,
     *         jumlah: float,
     *         sisa_batch: float,
     *         tanggal_expired: string
     *     }>
     * }
     */
    public function keluarkanStokFefo(
        int $obatId,
        float $jumlahKeluar,
        int $userId,
        ?string $keterangan = null
    ): array {
        $jumlahKeluar = round($jumlahKeluar, 2);

        if ($jumlahKeluar < 0.01) {
            throw ValidationException::withMessages([
                'jumlah' => 'Jumlah keluar minimal 0.01.',
            ]);
        }

        $today = now()->toDateString();

        return DB::transaction(fn (): array => $this->prosesPotongFefoDalamTransaksi(
            obatId: $obatId,
            jumlahKeluar: $jumlahKeluar,
            userId: $userId,
            keterangan: $keterangan,
            today: $today,
            errorKey: 'jumlah'
        ));
    }

    /**
     * Proses pengeluaran multi-obat racikan secara atomik dalam satu DB::transaction.
     *
     * @param  array<int, array{obat_id: int, jumlah: float}>  $items
     * @return array{
     *     kode_referensi: string,
     *     keterangan: string,
     *     hasil: array<int, array{
     *         obat: Obat,
     *         total_keluar: float,
     *         sisa_stok_layak: float,
     *         rincian: array<int, array{
     *             stok_obat_id: int,
     *             nomor_batch: string,
     *             jumlah: float,
     *             sisa_batch: float,
     *             tanggal_expired: string
     *         }>
     *     }>
     * }
     */
    public function keluarkanStokRacikanFefo(
        string $namaRacikan,
        array $items,
        int $userId,
        ?string $hasilRacikan = null
    ): array {
        if (count($items) === 0) {
            throw ValidationException::withMessages([
                'items' => 'Minimal pilih 1 obat penyusun racikan.',
            ]);
        }

        $seen = [];
        foreach ($items as $index => $item) {
            $obatId = (int) ($item['obat_id'] ?? 0);
            if (isset($seen[$obatId])) {
                throw ValidationException::withMessages([
                    "items.{$index}.obat_id" => 'Obat yang sama tidak boleh dipilih lebih dari satu kali dalam satu racikan.',
                ]);
            }
            $seen[$obatId] = true;
        }

        $namaBersih = trim($namaRacikan);
        $hasilBersih = trim((string) ($hasilRacikan ?? ''));
        $keteranganMutasi = $hasilBersih !== ''
            ? "[Racikan] {$namaBersih} ({$hasilBersih})"
            : "[Racikan] {$namaBersih}";

        $today = now()->toDateString();

        return DB::transaction(function () use ($items, $userId, $keteranganMutasi, $today): array {
            $kodeReferensi = $this->generateKodeReferensiRacikan();
            $hasil = [];

            foreach ($items as $index => $item) {
                $obatId = (int) $item['obat_id'];
                $jumlahKeluar = round((float) $item['jumlah'], 2);

                if ($jumlahKeluar < 0.01) {
                    throw ValidationException::withMessages([
                        "items.{$index}.jumlah" => 'Jumlah keluar minimal 0.01.',
                    ]);
                }

                $hasil[] = $this->prosesPotongFefoDalamTransaksi(
                    obatId: $obatId,
                    jumlahKeluar: $jumlahKeluar,
                    userId: $userId,
                    keterangan: $keteranganMutasi,
                    today: $today,
                    errorKey: "items.{$index}.jumlah",
                    kodeReferensi: $kodeReferensi
                );
            }

            return [
                'kode_referensi' => $kodeReferensi,
                'keterangan' => $keteranganMutasi,
                'hasil' => $hasil,
            ];
        });
    }

    /**
     * Generate kode referensi unik racikan harian berformat RCK-YYYYMMDD-XXX.
     */
    private function generateKodeReferensiRacikan(): string
    {
        $prefix = 'RCK-'.now()->format('Ymd').'-';

        $lastKode = StokMutasi::query()
            ->where('kode_referensi', 'like', "{$prefix}%")
            ->orderByDesc('kode_referensi')
            ->lockForUpdate()
            ->value('kode_referensi');

        $nextNumber = 1;
        if (is_string($lastKode) && str_starts_with($lastKode, $prefix)) {
            $suffix = substr($lastKode, strlen($prefix));
            if (ctype_digit($suffix)) {
                $nextNumber = ((int) $suffix) + 1;
            }
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Eksekusi pemotongan batch FEFO untuk 1 obat (harus dipanggil di dalam DB::transaction aktif).
     *
     * @return array{
     *     obat: Obat,
     *     total_keluar: float,
     *     sisa_stok_layak: float,
     *     rincian: array<int, array{
     *         stok_obat_id: int,
     *         nomor_batch: string,
     *         jumlah: float,
     *         sisa_batch: float,
     *         tanggal_expired: string
     *     }>
     * }
     */
    private function prosesPotongFefoDalamTransaksi(
        int $obatId,
        float $jumlahKeluar,
        int $userId,
        ?string $keterangan,
        string $today,
        string $errorKey,
        ?string $kodeReferensi = null
    ): array {
        $obat = Obat::query()->with('satuan')->findOrFail($obatId);

        $eligibleBatches = StokObat::query()
            ->where('obat_id', $obatId)
            ->where('jumlah', '>', 0)
            ->whereDate('tanggal_expired', '>', $today)
            ->orderBy('tanggal_expired', 'asc')
            ->orderBy('tanggal_masuk', 'asc')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->lockForUpdate()
            ->get();

        $totalLayak = round((float) $eligibleBatches->sum('jumlah'), 2);

        if ($jumlahKeluar > $totalLayak) {
            $satuan = $obat->satuan?->nama ?? 'unit';
            $dimintaStr = Qty::format($jumlahKeluar);
            $layakStr = Qty::format($totalLayak);

            throw ValidationException::withMessages([
                $errorKey => "Stok layak {$obat->nama_obat} tidak cukup: diminta {$dimintaStr} {$satuan}, tersedia {$layakStr} {$satuan} (batch expired dilewati).",
            ]);
        }

        $qSisa = $jumlahKeluar;
        $rincian = [];

        foreach ($eligibleBatches as $batch) {
            if ($qSisa <= 0) {
                break;
            }

            $stokBatch = round((float) $batch->jumlah, 2);
            $diambil = round(min($qSisa, $stokBatch), 2);
            $sisaBatch = round($stokBatch - $diambil, 2);

            $batch->jumlah = $sisaBatch;
            $batch->save();

            StokMutasi::create([
                'obat_id' => $obatId,
                'stok_obat_id' => $batch->id,
                'kode_referensi' => $kodeReferensi,
                'tipe' => 'keluar',
                'jumlah' => $diambil,
                'nomor_batch' => $batch->nomor_batch,
                'tanggal_expired' => $batch->tanggal_expired->toDateString(),
                'keterangan' => $keterangan,
                'user_id' => $userId,
                'tanggal' => $today,
            ]);

            $rincian[] = [
                'stok_obat_id' => $batch->id,
                'nomor_batch' => $batch->nomor_batch,
                'jumlah' => $diambil,
                'sisa_batch' => $sisaBatch,
                'tanggal_expired' => $batch->tanggal_expired->format('d M Y'),
            ];

            $qSisa = round($qSisa - $diambil, 2);
        }

        return [
            'obat' => $obat,
            'total_keluar' => $jumlahKeluar,
            'sisa_stok_layak' => round($totalLayak - $jumlahKeluar, 2),
            'rincian' => $rincian,
        ];
    }
}
