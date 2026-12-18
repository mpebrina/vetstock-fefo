<?php

namespace App\Http\Controllers;

use App\Http\Requests\SatuanObatRequest;
use App\Models\SatuanObat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SatuanObatController extends Controller
{
    /**
     * Tampilkan daftar satuan obat dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $satuanList = SatuanObat::query()
            ->withCount('obat')
            ->when($search !== '', fn ($query) => $query->where('nama', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('satuan.index', [
            'satuanList' => $satuanList,
            'search' => $search,
        ]);
    }

    /**
     * Tampilkan form tambah satuan obat.
     */
    public function create(): View
    {
        return view('satuan.create');
    }

    /**
     * Simpan satuan obat baru.
     */
    public function store(SatuanObatRequest $request): RedirectResponse
    {
        $satuan = SatuanObat::create($request->validated());

        return redirect()
            ->route('satuan.index')
            ->with('success', "Satuan \"{$satuan->nama}\" berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail satuan obat beserta daftar obat terkait.
     */
    public function show(SatuanObat $satuan): View
    {
        $obatList = $satuan->obat()
            ->with('kategori')
            ->withSum(['stokObat as stok_layak_sum' => fn ($query) => $query->layakPakai()], 'jumlah')
            ->orderBy('nama_obat')
            ->paginate(10);

        return view('satuan.show', [
            'satuan' => $satuan,
            'obatList' => $obatList,
        ]);
    }

    /**
     * Tampilkan form edit satuan obat.
     */
    public function edit(SatuanObat $satuan): View
    {
        return view('satuan.edit', [
            'satuan' => $satuan,
        ]);
    }

    /**
     * Perbarui satuan obat.
     */
    public function update(SatuanObatRequest $request, SatuanObat $satuan): RedirectResponse
    {
        $satuan->update($request->validated());

        return redirect()
            ->route('satuan.index')
            ->with('success', "Satuan \"{$satuan->nama}\" berhasil diperbarui.");
    }

    /**
     * Hapus satuan obat jika tidak lagi digunakan oleh data obat.
     */
    public function destroy(SatuanObat $satuan): RedirectResponse
    {
        $jumlahObat = $satuan->obat()->count();

        if ($jumlahObat > 0) {
            return redirect()
                ->route('satuan.index')
                ->with('error', "Satuan \"{$satuan->nama}\" tidak dapat dihapus karena masih digunakan oleh {$jumlahObat} data obat.");
        }

        $nama = $satuan->nama;
        $satuan->delete();

        return redirect()
            ->route('satuan.index')
            ->with('success', "Satuan \"{$nama}\" berhasil dihapus.");
    }
}
