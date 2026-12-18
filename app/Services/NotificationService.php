<?php

namespace App\Services;

use App\Models\NotificationRead;
use App\Models\StokObat;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class NotificationService
{
    /**
     * Ambil ringkasan notifikasi aktif serta jumlah peringatan yang belum dibaca oleh user.
     *
     * @return array{
     *     notifExpiredCount: int,
     *     notifWarningCount: int,
     *     notifikasiCount: int,
     *     unreadNotifikasiCount: int,
     *     notifTopItems: Collection<int, StokObat>
     * }
     */
    public function getSummaryForUser(?User $user): array
    {
        $today = now()->toDateString();
        $warningLimit = now()->addDays(30)->toDateString();

        $urgentBatches = StokObat::query()
            ->aktif()
            ->whereDate('tanggal_expired', '<=', $warningLimit)
            ->get(['id', 'tanggal_expired']);

        $notifExpiredCount = 0;
        $notifWarningCount = 0;
        $unreadNotifikasiCount = 0;

        $readMap = [];

        if ($user !== null && $urgentBatches->isNotEmpty()) {
            $reads = NotificationRead::query()
                ->where('user_id', $user->id)
                ->whereIn('stok_obat_id', $urgentBatches->pluck('id'))
                ->get(['stok_obat_id', 'status_snapshot']);

            foreach ($reads as $read) {
                $readMap["{$read->stok_obat_id}:{$read->status_snapshot}"] = true;
            }
        }

        foreach ($urgentBatches as $batch) {
            $statusSnapshot = $batch->tanggal_expired->toDateString() <= $today ? 'expired' : 'warning';

            if ($statusSnapshot === 'expired') {
                $notifExpiredCount++;
            } else {
                $notifWarningCount++;
            }

            if ($user !== null && ! isset($readMap["{$batch->id}:{$statusSnapshot}"])) {
                $unreadNotifikasiCount++;
            }
        }

        $notifTopItems = StokObat::query()
            ->with(['obat.satuan'])
            ->aktif()
            ->whereDate('tanggal_expired', '<=', $warningLimit)
            ->urutanFefo()
            ->limit(5)
            ->get();

        return [
            'notifExpiredCount' => $notifExpiredCount,
            'notifWarningCount' => $notifWarningCount,
            'notifikasiCount' => $notifExpiredCount + $notifWarningCount,
            'unreadNotifikasiCount' => $unreadNotifikasiCount,
            'notifTopItems' => $notifTopItems,
        ];
    }

    /**
     * Tandai seluruh batch peringatan aktif (Warning & Expired) saat ini sebagai sudah dibaca oleh user.
     */
    public function markAllAsReadForUser(User $user): int
    {
        $today = now()->toDateString();
        $warningLimit = now()->addDays(30)->toDateString();

        $urgentBatches = StokObat::query()
            ->aktif()
            ->whereDate('tanggal_expired', '<=', $warningLimit)
            ->get(['id', 'tanggal_expired']);

        if ($urgentBatches->isEmpty()) {
            return 0;
        }

        $now = now();
        $rows = [];

        foreach ($urgentBatches as $batch) {
            $statusSnapshot = $batch->tanggal_expired->toDateString() <= $today ? 'expired' : 'warning';

            $rows[] = [
                'user_id' => $user->id,
                'stok_obat_id' => $batch->id,
                'status_snapshot' => $statusSnapshot,
                'read_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        NotificationRead::query()->upsert(
            $rows,
            ['user_id', 'stok_obat_id', 'status_snapshot'],
            ['read_at', 'updated_at']
        );

        return count($rows);
    }
}
