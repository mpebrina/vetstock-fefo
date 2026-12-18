<?php

namespace App\Services;

use App\Models\Obat;
use App\Models\StokMutasi;
use App\Models\StokObat;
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
        string $nomorBatch,
        int $jumlah,
        string $tanggalExpired,
        int $userId,
        ?string $keterangan = null,
        ?string $tanggalMasuk = null
    ): array {
        if ($jumlah <= 0) {
            throw ValidationException::withMessages([
                'jumlah' => 'Jumlah masuk harus lebih dari 0.',
            ]);
        }

        $tanggal = $tanggalMasuk ?? now()->toDateString();

        return DB::transaction(function () use ($obatId, $nomorBatch, $jumlah, $tanggalExpired, $userId, $keterangan, $tanggal): array {
            $stokObat = StokObat::create([
                'obat_id' => $obatId,
                'nomor_batch' => $nomorBatch,
                'jumlah' => $jumlah,
                'tanggal_masuk' => $tanggal,
                'tanggal_expired' => $tanggalExpired,
            ]);

            $stokMutasi = StokMutasi::create([
                'obat_id' => $obatId,
                'stok_obat_id' => $stokObat->id,
                'tipe' => 'masuk',
                'jumlah' => $jumlah,
                'nomor_batch' => $nomorBatch,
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
     * Simulasi alokasi pengeluaran FEFO (read-only) untuk preview sebelum konfirmasi.
     *
     * @return array{
     *     obat: array{id: int, kode_obat: string, nama_obat: string, satuan: string},
     *     jumlah_diminta: int,
     *     total_layak_pakai: int,
     *     total_expired: int,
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
     *         stok_tersedia: int,
     *         akan_dipotong: int,
     *         sisa_setelah_potong: int
     *     }>
     * }
     */
    public function simulasiAlokasiFefo(int $obatId, int $jumlahKeluar = 0): array
    {
        $obat = Obat::query()->with('satuan')->findOrFail($obatId);
        $today = now()->toDateString();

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
        $totalExpired = (int) $expiredQuery->sum('jumlah');

        $totalLayak = (int) $eligibleBatches->sum('jumlah');
        $qSisa = max(0, $jumlahKeluar);
        $alokasi = [];
        $batchTerpotongCount = 0;

        foreach ($eligibleBatches as $index => $batch) {
            $akanDipotong = $qSisa > 0 ? min($qSisa, $batch->jumlah) : 0;

            if ($akanDipotong > 0) {
                $batchTerpotongCount++;
            }

            $alokasi[] = [
                'prioritas' => $index + 1,
                'stok_obat_id' => $batch->id,
                'nomor_batch' => $batch->nomor_batch,
                'tanggal_masuk' => $batch->tanggal_masuk->format('d M Y'),
                'tanggal_expired' => $batch->tanggal_expired->format('d M Y'),
                'sisa_hari' => $batch->sisa_hari,
                'status_kedaluwarsa' => $batch->status_kedaluwarsa,
                'stok_tersedia' => $batch->jumlah,
                'akan_dipotong' => $akanDipotong,
                'sisa_setelah_potong' => $batch->jumlah - $akanDipotong,
            ];

            $qSisa -= $akanDipotong;
        }

        return [
            'obat' => [
                'id' => $obat->id,
                'kode_obat' => $obat->kode_obat,
                'nama_obat' => $obat->nama_obat,
                'satuan' => $obat->satuan?->nama ?? 'Unit',
            ],
            'jumlah_diminta' => max(0, $jumlahKeluar),
            'total_layak_pakai' => $totalLayak,
            'total_expired' => $totalExpired,
            'jumlah_batch_expired' => $jumlahBatchExpired,
            'cukup' => $jumlahKeluar <= $totalLayak,
            'split_batch' => $batchTerpotongCount > 1,
            'alokasi' => $alokasi,
        ];
    }

    /**
     * Proses pengeluaran obat menggunakan algoritma FEFO di dalam DB::transaction dengan row locking.
     *
     * @return array{
     *     obat: Obat,
     *     total_keluar: int,
     *     sisa_stok_layak: int,
     *     rincian: array<int, array{
     *         stok_obat_id: int,
     *         nomor_batch: string,
     *         jumlah: int,
     *         sisa_batch: int,
     *         tanggal_expired: string
     *     }>
     * }
     */
    public function keluarkanStokFefo(
        int $obatId,
        int $jumlahKeluar,
        int $userId,
        ?string $keterangan = null
    ): array {
        if ($jumlahKeluar <= 0) {
            throw ValidationException::withMessages([
                'jumlah' => 'Jumlah keluar harus lebih dari 0.',
            ]);
        }

        $today = now()->toDateString();
        $obat = Obat::query()->with('satuan')->findOrFail($obatId);

        return DB::transaction(function () use ($obat, $obatId, $jumlahKeluar, $userId, $keterangan, $today): array {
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

            $totalLayak = (int) $eligibleBatches->sum('jumlah');

            if ($jumlahKeluar > $totalLayak) {
                $satuan = $obat->satuan?->nama ?? 'unit';

                throw ValidationException::withMessages([
                    'jumlah' => "Jumlah keluar ({$jumlahKeluar} {$satuan}) melebihi total stok layak pakai yang tersedia ({$totalLayak} {$satuan}). Batch yang sudah kedaluwarsa tidak dapat digunakan.",
                ]);
            }

            $qSisa = $jumlahKeluar;
            $rincian = [];

            foreach ($eligibleBatches as $batch) {
                if ($qSisa <= 0) {
                    break;
                }

                $diambil = min($qSisa, $batch->jumlah);

                $batch->jumlah -= $diambil;
                $batch->save();

                StokMutasi::create([
                    'obat_id' => $obatId,
                    'stok_obat_id' => $batch->id,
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
                    'sisa_batch' => $batch->jumlah,
                    'tanggal_expired' => $batch->tanggal_expired->format('d M Y'),
                ];

                $qSisa -= $diambil;
            }

            return [
                'obat' => $obat,
                'total_keluar' => $jumlahKeluar,
                'sisa_stok_layak' => $totalLayak - $jumlahKeluar,
                'rincian' => $rincian,
            ];
        });
    }
}
