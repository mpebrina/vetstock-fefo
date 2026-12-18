<?php

namespace App\Http\Controllers;

use App\Models\StokMutasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StokMutasiController extends Controller
{
    /**
     * Tampilkan log riwayat mutasi stok masuk, keluar, dan racikan (tergabung per kode_referensi).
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
                        ->orWhere('kode_referensi', 'like', "%{$search}%")
                        ->orWhereHas('obat', function ($obatQuery) use ($search): void {
                            $obatQuery->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kode_obat', 'like', "%{$search}%");
                        });
                });
            })
            ->when($tipe === 'masuk', fn ($query) => $query->where('tipe', 'masuk'))
            ->when($tipe === 'keluar', fn ($query) => $query->where('tipe', 'keluar')->whereNull('kode_referensi'))
            ->when($tipe === 'racikan', fn ($query) => $query->whereNotNull('kode_referensi'))
            ->when($tanggalMulai !== '', fn ($query) => $query->whereDate('tanggal', '>=', $tanggalMulai))
            ->when($tanggalSelesai !== '', fn ($query) => $query->whereDate('tanggal', '<=', $tanggalSelesai));

        $totalMasuk = round((float) (clone $baseQuery)->where('tipe', 'masuk')->sum('jumlah'), 2);
        $totalKeluar = round((float) (clone $baseQuery)->where('tipe', 'keluar')->sum('jumlah'), 2);

        // Kelompokkan baris racikan berdasarkan kode_referensi, sementara mutasi biasa tetap 1 baris per id.
        $groupedQuery = (clone $baseQuery)
            ->toBase()
            ->selectRaw('kode_referensi, CASE WHEN kode_referensi IS NULL THEN id ELSE 0 END AS single_id, MAX(tanggal) AS latest_tanggal, MAX(id) AS latest_id')
            ->groupByRaw('kode_referensi, CASE WHEN kode_referensi IS NULL THEN id ELSE 0 END')
            ->orderByDesc('latest_tanggal')
            ->orderByDesc('latest_id');

        $totalTransaksi = DB::query()->fromSub(clone $groupedQuery, 'grouped_mutasi')->count();

        $perPage = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pageGroups = (clone $groupedQuery)->forPage($currentPage, $perPage)->get();

        $singleIds = $pageGroups
            ->filter(fn (object $group): bool => $group->kode_referensi === null)
            ->pluck('single_id')
            ->map(fn ($id): int => (int) $id)
            ->values()
            ->all();

        $racikanCodes = $pageGroups
            ->filter(fn (object $group): bool => $group->kode_referensi !== null)
            ->pluck('kode_referensi')
            ->values()
            ->all();

        $loadedMutasi = collect();
        if (count($singleIds) > 0 || count($racikanCodes) > 0) {
            $loadedMutasi = StokMutasi::query()
                ->with(['obat.satuan', 'user'])
                ->where(function ($query) use ($singleIds, $racikanCodes): void {
                    if (count($singleIds) > 0) {
                        $query->whereIn('id', $singleIds);
                    }
                    if (count($racikanCodes) > 0) {
                        $method = count($singleIds) > 0 ? 'orWhereIn' : 'whereIn';
                        $query->{$method}('kode_referensi', $racikanCodes);
                    }
                })
                ->orderBy('id')
                ->get();
        }

        $singleById = $loadedMutasi
            ->filter(fn (StokMutasi $mutasi): bool => $mutasi->kode_referensi === null)
            ->keyBy('id');

        /** @var Collection<string, Collection<int, StokMutasi>> $racikanByCode */
        $racikanByCode = $loadedMutasi
            ->filter(fn (StokMutasi $mutasi): bool => $mutasi->kode_referensi !== null)
            ->groupBy('kode_referensi');

        $entries = $pageGroups
            ->map(function (object $group) use ($singleById, $racikanByCode): ?array {
                if ($group->kode_referensi === null) {
                    /** @var StokMutasi|null $mutasi */
                    $mutasi = $singleById->get((int) $group->single_id);
                    if ($mutasi === null) {
                        return null;
                    }

                    return [
                        'is_racikan' => false,
                        'mutasi' => $mutasi,
                    ];
                }

                /** @var Collection<int, StokMutasi>|null $items */
                $items = $racikanByCode->get((string) $group->kode_referensi);
                if ($items === null || $items->isEmpty()) {
                    return null;
                }

                /** @var StokMutasi $first */
                $first = $items->first();
                $parsed = $this->parseKeteranganRacikan($first->keterangan);

                return [
                    'is_racikan' => true,
                    'kode_referensi' => (string) $group->kode_referensi,
                    'tanggal' => $first->tanggal,
                    'nama_racikan' => $parsed['nama_racikan'],
                    'hasil_racikan' => $parsed['hasil_racikan'],
                    'keterangan' => $first->keterangan,
                    'jumlah_obat' => $items->pluck('obat_id')->unique()->count(),
                    'jumlah_batch' => $items->count(),
                    'total_jumlah' => round((float) $items->sum('jumlah'), 2),
                    'user_name' => $first->user?->name ?? '-',
                    'items' => $items->values(),
                ];
            })
            ->filter()
            ->values();

        $mutasiList = (new LengthAwarePaginator(
            items: $entries,
            total: $totalTransaksi,
            perPage: $perPage,
            currentPage: $currentPage,
            options: ['path' => $request->url()]
        ))->withQueryString();

        return view('mutasi.index', [
            'mutasiList' => $mutasiList,
            'search' => $search,
            'tipe' => $tipe,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'selisih' => round($totalMasuk - $totalKeluar, 2),
            'totalTransaksi' => $totalTransaksi,
        ]);
    }

    /**
     * Kembalikan JSON berisi 8 aktivitas mutasi stok terbaru beserta relasi user & obat.
     */
    public function aktivitasTerbaru(): JsonResponse
    {
        $items = StokMutasi::query()
            ->with(['obat.satuan', 'user'])
            ->orderByDesc('id')
            ->limit(8)
            ->get()
            ->map(fn (StokMutasi $mutasi): array => [
                'id' => $mutasi->id,
                'kode_referensi' => $mutasi->kode_referensi,
                'tipe' => $mutasi->tipe,
                'jumlah' => $mutasi->jumlah,
                'nomor_batch' => $mutasi->nomor_batch,
                'keterangan' => $mutasi->keterangan,
                'tanggal' => $mutasi->tanggal->format('d M Y'),
                'waktu_relatif' => $mutasi->created_at?->locale('id')->diffForHumans() ?? '-',
                'obat' => [
                    'id' => $mutasi->obat?->id,
                    'kode_obat' => $mutasi->obat?->kode_obat,
                    'nama_obat' => $mutasi->obat?->nama_obat ?? '-',
                    'satuan' => $mutasi->obat?->satuan?->nama ?? 'Unit',
                    'url' => $mutasi->obat ? route('obat.show', $mutasi->obat) : null,
                ],
                'user' => [
                    'id' => $mutasi->user?->id,
                    'name' => $mutasi->user?->name ?? 'Sistem',
                ],
            ])
            ->values();

        return response()->json([
            'latest_id' => $items->first()['id'] ?? 0,
            'items' => $items,
        ]);
    }

    /**
     * Ekstrak nama racikan dan hasil racikan dari format "[Racikan] Nama (Hasil)".
     *
     * @return array{nama_racikan: string, hasil_racikan: ?string}
     */
    private function parseKeteranganRacikan(?string $keterangan): array
    {
        $raw = trim((string) ($keterangan ?? ''));
        $clean = preg_replace('/^\[Racikan\]\s*/i', '', $raw) ?? $raw;

        if ($clean === '') {
            return [
                'nama_racikan' => 'Obat Racikan',
                'hasil_racikan' => null,
            ];
        }

        if (preg_match('/^(.*?)\s*\(([^()]+)\)$/', $clean, $matches) === 1) {
            return [
                'nama_racikan' => trim($matches[1]) !== '' ? trim($matches[1]) : 'Obat Racikan',
                'hasil_racikan' => trim($matches[2]) !== '' ? trim($matches[2]) : null,
            ];
        }

        return [
            'nama_racikan' => $clean,
            'hasil_racikan' => null,
        ];
    }
}
