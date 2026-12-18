<?php

namespace App\Http\Controllers;

use App\Models\StokMutasi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokMutasiController extends Controller
{
    /**
     * Tampilkan log riwayat mutasi stok masuk & keluar dengan filter lengkap dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $tipe = (string) $request->query('tipe', '');
        $tanggalMulai = (string) $request->query('tanggal_mulai', '');
        $tanggalSelesai = (string) $request->query('tanggal_selesai', '');

        $baseQuery = StokMutasi::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nomor_batch', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('obat', function ($obatQuery) use ($search): void {
                            $obatQuery->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kode_obat', 'like', "%{$search}%");
                        });
                });
            })
            ->when(in_array($tipe, ['masuk', 'keluar'], true), fn ($query) => $query->where('tipe', $tipe))
            ->when($tanggalMulai !== '', fn ($query) => $query->whereDate('tanggal', '>=', $tanggalMulai))
            ->when($tanggalSelesai !== '', fn ($query) => $query->whereDate('tanggal', '<=', $tanggalSelesai));

        $totalMasuk = (int) (clone $baseQuery)->where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar = (int) (clone $baseQuery)->where('tipe', 'keluar')->sum('jumlah');
        $totalTransaksi = (clone $baseQuery)->count();

        $mutasiList = (clone $baseQuery)
            ->with(['obat.satuan', 'user'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('mutasi.index', [
            'mutasiList' => $mutasiList,
            'search' => $search,
            'tipe' => $tipe,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'selisih' => $totalMasuk - $totalKeluar,
            'totalTransaksi' => $totalTransaksi,
        ]);
    }
}
