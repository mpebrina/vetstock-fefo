<?php

namespace App\Http\Controllers;

use App\Models\StokObat;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function __construct(public NotificationService $notificationService) {}

    /**
     * Tampilkan halaman Notifikasi Early Warning dan tandai seluruh peringatan aktif sebagai sudah dibaca.
     */
    public function index(Request $request): View
    {
        if ($request->user() !== null) {
            $this->notificationService->markAllAsReadForUser($request->user());
            $request->attributes->remove('vetstock_notif_data');
        }

        $tab = (string) $request->query('tab', 'semua');
        $search = trim((string) $request->query('search', ''));

        $today = now()->toDateString();
        $sevenDaysLimit = now()->addDays(7)->toDateString();
        $thirtyDaysLimit = now()->addDays(30)->toDateString();

        $baseQuery = StokObat::query()
            ->aktif()
            ->whereDate('tanggal_expired', '<=', $thirtyDaysLimit)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nomor_batch', 'like', "%{$search}%")
                        ->orWhereHas('obat', function ($obatQuery) use ($search): void {
                            $obatQuery->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kode_obat', 'like', "%{$search}%");
                        });
                });
            });

        $counts = [
            'semua' => (clone $baseQuery)->count(),
            'expired' => (clone $baseQuery)->whereDate('tanggal_expired', '<=', $today)->count(),
            'kritis' => (clone $baseQuery)->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $sevenDaysLimit)->count(),
            'warning' => (clone $baseQuery)->whereDate('tanggal_expired', '>', $sevenDaysLimit)->whereDate('tanggal_expired', '<=', $thirtyDaysLimit)->count(),
        ];

        $notifikasiList = (clone $baseQuery)
            ->with(['obat.kategori', 'obat.satuan'])
            ->when($tab === 'expired', fn ($query) => $query->whereDate('tanggal_expired', '<=', $today))
            ->when($tab === 'kritis', fn ($query) => $query->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $sevenDaysLimit))
            ->when($tab === 'warning', fn ($query) => $query->whereDate('tanggal_expired', '>', $sevenDaysLimit)->whereDate('tanggal_expired', '<=', $thirtyDaysLimit))
            ->urutanFefo()
            ->paginate(12)
            ->withQueryString();

        return view('notifikasi.index', [
            'notifikasiList' => $notifikasiList,
            'tab' => $tab,
            'search' => $search,
            'counts' => $counts,
        ]);
    }

    /**
     * Endpoint AJAX untuk menandai seluruh notifikasi aktif saat ini sebagai sudah dibaca oleh user.
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $markedCount = $this->notificationService->markAllAsReadForUser($request->user());

        return response()->json([
            'marked' => $markedCount,
            'unread_count' => 0,
        ]);
    }
}
