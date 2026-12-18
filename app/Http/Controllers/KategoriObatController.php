<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriObatRequest;
use App\Models\KategoriObat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriObatController extends Controller
{
    /**
     * Tampilkan daftar kategori obat dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $kategoriList = KategoriObat::query()
            ->withCount('obat')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('kategori.index', [
            'kategoriList' => $kategoriList,
            'search' => $search,
        ]);
    }

    /**
     * Tampilkan form tambah kategori obat.
     */
    public function create(): View
    {
        return view('kategori.create');
    }

    /**
     * Simpan kategori obat baru.
     */
    public function store(KategoriObatRequest $request): RedirectResponse
    {
        $kategori = KategoriObat::create($request->validated());

        return redirect()
            ->route('kategori.index')
            ->with('success', "Kategori \"{$kategori->nama}\" berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail kategori obat beserta daftar obat terkait.
     */
    public function show(KategoriObat $kategori): View
    {
        $obatList = $kategori->obat()
            ->with('satuan')
            ->withSum(['stokObat as stok_layak_sum' => fn ($query) => $query->layakPakai()], 'jumlah')
            ->orderBy('nama_obat')
            ->paginate(10);

        return view('kategori.show', [
            'kategori' => $kategori,
            'obatList' => $obatList,
        ]);
    }

    /**
     * Tampilkan form edit kategori obat.
     */
    public function edit(KategoriObat $kategori): View
    {
        return view('kategori.edit', [
            'kategori' => $kategori,
        ]);
    }

    /**
     * Perbarui kategori obat.
     */
    public function update(KategoriObatRequest $request, KategoriObat $kategori): RedirectResponse
    {
        $kategori->update($request->validated());

        return redirect()
            ->route('kategori.index')
            ->with('success', "Kategori \"{$kategori->nama}\" berhasil diperbarui.");
    }

    /**
     * Hapus kategori obat jika tidak lagi digunakan oleh data obat.
     */
    public function destroy(KategoriObat $kategori): RedirectResponse
    {
        $jumlahObat = $kategori->obat()->count();

        if ($jumlahObat > 0) {
            return redirect()
                ->route('kategori.index')
                ->with('error', "Kategori \"{$kategori->nama}\" tidak dapat dihapus karena masih digunakan oleh {$jumlahObat} data obat.");
        }

        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}
