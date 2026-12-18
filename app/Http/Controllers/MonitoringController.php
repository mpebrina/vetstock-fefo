<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use App\Models\StokObat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    /**
     * Tampilkan halaman Monitoring Kedaluwarsa seluruh batch aktif (jumlah > 0) terurut FEFO.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $kategoriId = $request->query('kategori_id');
        $search = trim((string) $request->query('search', ''));

        $today = now()->toDateString();
        $sevenDaysLimit = now()->addDays(7)->toDateString();
        $thirtyDaysLimit = now()->addDays(30)->toDateString();

        $baseQuery = StokObat::query()
            ->aktif()
            ->when($kategoriId !== null && $kategoriId !== '', function ($query) use ($kategoriId): void {
                $query->whereHas('obat', fn ($obatQuery) => $obatQuery->where('kategori_id', (int) $kategoriId));
            })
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
            'warning' => (clone $baseQuery)->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $thirtyDaysLimit)->count(),
            'aman' => (clone $baseQuery)->whereDate('tanggal_expired', '>', $thirtyDaysLimit)->count(),
        ];

        $qtyLayakPakai = round((float) (clone $baseQuery)->whereDate('tanggal_expired', '>', $today)->sum('jumlah'), 2);
        $qtyExpired = round((float) (clone $baseQuery)->whereDate('tanggal_expired', '<=', $today)->sum('jumlah'), 2);
        $qtyWarning = round((float) (clone $baseQuery)->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $thirtyDaysLimit)->sum('jumlah'), 2);
        $qtyAman = round((float) (clone $baseQuery)->whereDate('tanggal_expired', '>', $thirtyDaysLimit)->sum('jumlah'), 2);

        $batches = (clone $baseQuery)
            ->with(['obat.kategori', 'obat.satuan'])
            ->when($status === 'expired', fn ($query) => $query->whereDate('tanggal_expired', '<=', $today))
            ->when($status === 'kritis', fn ($query) => $query->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $sevenDaysLimit))
            ->when($status === 'warning', fn ($query) => $query->whereDate('tanggal_expired', '>', $today)->whereDate('tanggal_expired', '<=', $thirtyDaysLimit))
            ->when($status === 'aman', fn ($query) => $query->whereDate('tanggal_expired', '>', $thirtyDaysLimit))
            ->urutanFefo()
            ->paginate(12)
            ->withQueryString();

        return view('monitoring.index', [
            'batches' => $batches,
            'status' => $status,
            'kategoriId' => $kategoriId,
            'search' => $search,
            'kategoriOptions' => KategoriObat::query()->orderBy('nama')->get(),
            'counts' => $counts,
            'qtyLayakPakai' => $qtyLayakPakai,
            'qtyExpired' => $qtyExpired,
            'qtyWarning' => $qtyWarning,
            'qtyAman' => $qtyAman,
        ]);
    }
}
