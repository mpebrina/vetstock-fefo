<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\StokMutasi;
use App\Models\StokObat;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman Dashboard utama VetStock.
     */
    public function index(): View
    {
        $today = now()->toDateString();
        $warningLimit = now()->addDays(30)->toDateString();

        $totalJenisObat = Obat::query()->count();

        $totalStokTersedia = round((float) StokObat::query()
            ->layakPakai()
            ->sum('jumlah'), 2);

        $totalStokExpired = round((float) StokObat::query()
            ->aktif()
            ->whereDate('tanggal_expired', '<=', $today)
            ->sum('jumlah'), 2);

        $batchWarningCount = StokObat::query()
            ->aktif()
            ->whereDate('tanggal_expired', '>', $today)
            ->whereDate('tanggal_expired', '<=', $warningLimit)
            ->count();

        $batchWarningQty = round((float) StokObat::query()
            ->aktif()
            ->whereDate('tanggal_expired', '>', $today)
            ->whereDate('tanggal_expired', '<=', $warningLimit)
            ->sum('jumlah'), 2);

        $batchExpiredCount = StokObat::query()
            ->aktif()
            ->whereDate('tanggal_expired', '<=', $today)
            ->count();

        $earlyWarningBatches = StokObat::query()
            ->with(['obat.kategori', 'obat.satuan'])
            ->aktif()
            ->urutanFefo()
            ->limit(10)
            ->get();

        $recentMutasi = StokMutasi::query()
            ->with(['obat.satuan', 'user'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $totalMutasiMasuk = round((float) StokMutasi::query()->where('tipe', 'masuk')->sum('jumlah'), 2);
        $totalMutasiKeluar = round((float) StokMutasi::query()->where('tipe', 'keluar')->sum('jumlah'), 2);

        $startMonth = now()->startOfMonth()->subMonths(5);
        $mutasiPeriode = StokMutasi::query()
            ->whereDate('tanggal', '>=', $startMonth->toDateString())
            ->get(['tipe', 'jumlah', 'tanggal']);

        $bulanMap = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $chartLabels = [];
        $chartMasuk = [];
        $chartKeluar = [];

        for ($i = 0; $i < 6; $i++) {
            $bulan = $startMonth->copy()->addMonths($i);
            $ym = $bulan->format('Y-m');

            $chartLabels[] = $bulanMap[(int) $bulan->format('n')].' '.$bulan->format('Y');
            $chartMasuk[] = round((float) $mutasiPeriode
                ->filter(fn (StokMutasi $m): bool => $m->tipe === 'masuk' && $m->tanggal->format('Y-m') === $ym)
                ->sum('jumlah'), 2);
            $chartKeluar[] = round((float) $mutasiPeriode
                ->filter(fn (StokMutasi $m): bool => $m->tipe === 'keluar' && $m->tanggal->format('Y-m') === $ym)
                ->sum('jumlah'), 2);
        }

        return view('dashboard', [
            'totalJenisObat' => $totalJenisObat,
            'totalStokTersedia' => $totalStokTersedia,
            'totalStokExpired' => $totalStokExpired,
            'batchWarningCount' => $batchWarningCount,
            'batchWarningQty' => $batchWarningQty,
            'batchExpiredCount' => $batchExpiredCount,
            'earlyWarningBatches' => $earlyWarningBatches,
            'recentMutasi' => $recentMutasi,
            'totalMutasiMasuk' => $totalMutasiMasuk,
            'totalMutasiKeluar' => $totalMutasiKeluar,
            'chartLabels' => $chartLabels,
            'chartMasuk' => $chartMasuk,
            'chartKeluar' => $chartKeluar,
        ]);
    }
}
