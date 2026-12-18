<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObatRequest;
use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\SatuanObat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatController extends Controller
{
    /**
     * Tampilkan daftar data obat dengan pencarian, filter kategori & satuan, dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $kategoriId = $request->query('kategori_id');
        $satuanId = $request->query('satuan_id');
        $today = now()->toDateString();

        $obatList = Obat::query()
            ->with(['kategori', 'satuan'])
            ->withSum(['stokObat as stok_layak_sum' => fn ($query) => $query->layakPakai()], 'jumlah')
            ->withSum(
                ['stokObat as stok_expired_sum' => fn ($query) => $query->aktif()->whereDate('tanggal_expired', '<=', $today)],
                'jumlah'
            )
            ->withCount(['stokObat', 'stokMutasi'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('kode_obat', 'like', "%{$search}%")
                        ->orWhere('nama_obat', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId !== null && $kategoriId !== '', fn ($query) => $query->where('kategori_id', (int) $kategoriId))
            ->when($satuanId !== null && $satuanId !== '', fn ($query) => $query->where('satuan_id', (int) $satuanId))
            ->orderBy('kode_obat')
            ->paginate(10)
            ->withQueryString();

        return view('obat.index', [
            'obatList' => $obatList,
            'kategoriOptions' => KategoriObat::query()->orderBy('nama')->get(),
            'satuanOptions' => SatuanObat::query()->orderBy('nama')->get(),
            'search' => $search,
            'kategoriId' => $kategoriId,
            'satuanId' => $satuanId,
        ]);
    }

    /**
     * Tampilkan form tambah data obat baru.
     */
    public function create(): View
    {
        $nextNumber = ((int) Obat::query()->max('id')) + 1;
        $suggestedKode = 'OBT-'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('obat.create', [
            'kategoriOptions' => KategoriObat::query()->orderBy('nama')->get(),
            'satuanOptions' => SatuanObat::query()->orderBy('nama')->get(),
            'suggestedKode' => $suggestedKode,
        ]);
    }

    /**
     * Simpan data obat baru.
     */
    public function store(ObatRequest $request): RedirectResponse
    {
        $obat = Obat::create($request->validated());

        return redirect()
            ->route('obat.index')
            ->with('success', "Data obat \"{$obat->nama_obat}\" ({$obat->kode_obat}) berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail obat beserta daftar batch FEFO dan riwayat mutasi terakhir.
     */
    public function show(Obat $obat): View
    {
        $obat->load(['kategori', 'satuan']);

        $batches = $obat->stokObat()
            ->urutanFefo()
            ->get();

        $totalStokLayak = round((float) $batches
            ->filter(fn ($batch): bool => $batch->jumlah > 0 && $batch->sisa_hari > 0)
            ->sum('jumlah'), 2);

        $totalStokExpired = round((float) $batches
            ->filter(fn ($batch): bool => $batch->jumlah > 0 && $batch->sisa_hari <= 0)
            ->sum('jumlah'), 2);

        $riwayatMutasi = $obat->stokMutasi()
            ->with('user')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('obat.show', [
            'obat' => $obat,
            'batches' => $batches,
            'totalStokLayak' => $totalStokLayak,
            'totalStokExpired' => $totalStokExpired,
            'riwayatMutasi' => $riwayatMutasi,
        ]);
    }

    /**
     * Tampilkan form edit data obat.
     */
    public function edit(Obat $obat): View
    {
        return view('obat.edit', [
            'obat' => $obat,
            'kategoriOptions' => KategoriObat::query()->orderBy('nama')->get(),
            'satuanOptions' => SatuanObat::query()->orderBy('nama')->get(),
        ]);
    }

    /**
     * Perbarui data obat.
     */
    public function update(ObatRequest $request, Obat $obat): RedirectResponse
    {
        $obat->update($request->validated());

        return redirect()
            ->route('obat.index')
            ->with('success', "Data obat \"{$obat->nama_obat}\" berhasil diperbarui.");
    }

    /**
     * Hapus data obat hanya jika tidak masih dipakai di stok atau riwayat mutasi.
     */
    public function destroy(Obat $obat): RedirectResponse
    {
        $hasStok = $obat->stokObat()->exists();
        $hasMutasi = $obat->stokMutasi()->exists();

        if ($hasStok || $hasMutasi) {
            return redirect()
                ->route('obat.index')
                ->with('error', "Obat \"{$obat->nama_obat}\" tidak dapat dihapus karena masih memiliki data batch stok atau riwayat mutasi.");
        }

        $nama = $obat->nama_obat;
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('success', "Data obat \"{$nama}\" berhasil dihapus.");
    }
}
