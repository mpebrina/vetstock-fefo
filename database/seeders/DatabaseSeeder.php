<?php

namespace Database\Seeders;

use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\SatuanObat;
use App\Models\StokMutasi;
use App\Models\StokObat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $manager = User::create([
            'name' => 'Manager VetStock',
            'email' => 'manager@vetstock.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'manager',
            'is_active' => true,
        ]);

        $staffAdmin = User::create([
            'name' => 'Staff Admin VetStock',
            'email' => 'admin@vetstock.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'staff_admin',
            'is_active' => true,
        ]);

        $kategoriData = [
            ['nama' => 'Antibiotik', 'deskripsi' => 'Obat untuk mengatasi infeksi bakteri pada hewan.'],
            ['nama' => 'Antiparasit', 'deskripsi' => 'Obat untuk membasmi parasit internal (cacing) dan eksternal (kutu/tungau).'],
            ['nama' => 'Vaksin', 'deskripsi' => 'Preparat biologis untuk meningkatkan kekebalan tubuh hewan terhadap penyakit.'],
            ['nama' => 'Antijamur', 'deskripsi' => 'Obat untuk mengatasi infeksi jamur kulit maupun sistemik pada hewan.'],
            ['nama' => 'Analgesik', 'deskripsi' => 'Obat pereda nyeri dan antiinflamasi untuk hewan.'],
            ['nama' => 'Vitamin & Suplemen', 'deskripsi' => 'Nutrisi tambahan untuk menjaga daya tahan tubuh dan pertumbuhan hewan.'],
            ['nama' => 'Antiseptik', 'deskripsi' => 'Larutan pembersih luka dan desinfektan untuk mencegah infeksi.'],
            ['nama' => 'Hormon', 'deskripsi' => 'Preparat hormonal untuk penanganan reproduksi dan metabolisme hewan.'],
        ];

        $kategoriMap = [];
        foreach ($kategoriData as $item) {
            $kategori = KategoriObat::create($item);
            $kategoriMap[$kategori->nama] = $kategori->id;
        }

        $satuanList = ['Tablet', 'Kapsul', 'Botol', 'Ampul', 'Vial', 'Tube'];
        $satuanMap = [];
        foreach ($satuanList as $namaSatuan) {
            $satuan = SatuanObat::create(['nama' => $namaSatuan]);
            $satuanMap[$satuan->nama] = $satuan->id;
        }

        $today = now()->startOfDay();

        $daftarObat = [
            [
                'kode_obat' => 'OBT-001',
                'nama_obat' => 'Anthel Cat',
                'kategori' => 'Antiparasit',
                'satuan' => 'Tablet',
                'deskripsi' => 'Obat cacing spektrum luas khusus kucing untuk membasmi cacing gelang, cacing pita, dan cacing tambang.',
                'harga' => 15000,
                'stok_minimum' => 20,
                'batches' => [
                    [
                        'nomor_batch' => 'AC-2025-001',
                        'jumlah_awal' => 15,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(240),
                        'tanggal_expired' => $today->copy()->subDays(15),
                        'keterangan_masuk' => 'Stok awal batch lama (simulasi batch expired)',
                    ],
                    [
                        'nomor_batch' => 'AC-2026-002',
                        'jumlah_awal' => 20,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(45),
                        'tanggal_expired' => $today->copy()->addDays(12),
                        'keterangan_masuk' => 'Pengadaan batch FEFO A (expired sama, masuk lebih awal)',
                    ],
                    [
                        'nomor_batch' => 'AC-2026-003',
                        'jumlah_awal' => 25,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(20),
                        'tanggal_expired' => $today->copy()->addDays(12),
                        'keterangan_masuk' => 'Pengadaan batch FEFO B (expired sama, masuk lebih baru)',
                    ],
                    [
                        'nomor_batch' => 'AC-2026-004',
                        'jumlah_awal' => 50,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(5),
                        'tanggal_expired' => $today->copy()->addDays(180),
                        'keterangan_masuk' => 'Pengadaan reguler PT Royal Purple Indonesia (batch aman > 30 hari)',
                    ],
                ],
            ],
            [
                'kode_obat' => 'OBT-002',
                'nama_obat' => 'Amoxicillin Vet 500mg',
                'kategori' => 'Antibiotik',
                'satuan' => 'Kapsul',
                'deskripsi' => 'Antibiotik beta-laktam spektrum luas untuk infeksi saluran pernapasan dan pencernaan hewan.',
                'harga' => 12000,
                'stok_minimum' => 30,
                'batches' => [
                    [
                        'nomor_batch' => 'AMX-2026-001',
                        'jumlah_awal' => 40,
                        'jumlah_keluar' => 15,
                        'tanggal_masuk' => $today->copy()->subDays(60),
                        'tanggal_expired' => $today->copy()->addDays(5),
                        'keterangan_masuk' => 'Penerimaan gudang utama',
                        'keterangan_keluar' => 'Pengeluaran resep klinik hewan',
                    ],
                    [
                        'nomor_batch' => 'AMX-2026-002',
                        'jumlah_awal' => 80,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(10),
                        'tanggal_expired' => $today->copy()->addDays(150),
                        'keterangan_masuk' => 'Restock antibiotik bulanan',
                    ],
                ],
            ],
            [
                'kode_obat' => 'OBT-003',
                'nama_obat' => 'Vaksin Rabies Nobivac',
                'kategori' => 'Vaksin',
                'satuan' => 'Vial',
                'deskripsi' => 'Vaksin inaktif untuk pencegahan penyakit rabies pada anjing dan kucing.',
                'harga' => 95000,
                'stok_minimum' => 10,
                'batches' => [
                    [
                        'nomor_batch' => 'VRB-2026-001',
                        'jumlah_awal' => 15,
                        'jumlah_keluar' => 5,
                        'tanggal_masuk' => $today->copy()->subDays(50),
                        'tanggal_expired' => $today->copy()->addDays(20),
                        'keterangan_masuk' => 'Penerimaan cold-chain vaksin',
                        'keterangan_keluar' => 'Program vaksinasi rabies klinik',
                    ],
                    [
                        'nomor_batch' => 'VRB-2026-002',
                        'jumlah_awal' => 30,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(7),
                        'tanggal_expired' => $today->copy()->addDays(240),
                        'keterangan_masuk' => 'Pengadaan vaksin triwulan',
                    ],
                ],
            ],
            [
                'kode_obat' => 'OBT-004',
                'nama_obat' => 'Ketoconazole Cream Vet',
                'kategori' => 'Antijamur',
                'satuan' => 'Tube',
                'deskripsi' => 'Salep antijamur topikal untuk mengatasi dermatofitosis dan infeksi jamur kulit hewan.',
                'harga' => 35000,
                'stok_minimum' => 15,
                'batches' => [
                    [
                        'nomor_batch' => 'KTC-2025-001',
                        'jumlah_awal' => 8,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(200),
                        'tanggal_expired' => $today->copy()->subDays(5),
                        'keterangan_masuk' => 'Stok awal antijamur',
                    ],
                    [
                        'nomor_batch' => 'KTC-2026-002',
                        'jumlah_awal' => 35,
                        'jumlah_keluar' => 5,
                        'tanggal_masuk' => $today->copy()->subDays(18),
                        'tanggal_expired' => $today->copy()->addDays(120),
                        'keterangan_masuk' => 'Pengadaan antijamur baru',
                        'keterangan_keluar' => 'Distribusi poli kulit hewan',
                    ],
                ],
            ],
            [
                'kode_obat' => 'OBT-005',
                'nama_obat' => 'Meloxicam Injection 5mg/ml',
                'kategori' => 'Analgesik',
                'satuan' => 'Ampul',
                'deskripsi' => 'Analgesik dan antiinflamasi nonsteroid (NSAID) injeksi untuk pascaoperasi hewan.',
                'harga' => 45000,
                'stok_minimum' => 15,
                'batches' => [
                    [
                        'nomor_batch' => 'MLX-2026-001',
                        'jumlah_awal' => 18,
                        'jumlah_keluar' => 6,
                        'tanggal_masuk' => $today->copy()->subDays(40),
                        'tanggal_expired' => $today->copy()->addDays(4),
                        'keterangan_masuk' => 'Penerimaan analgesik injeksi',
                        'keterangan_keluar' => 'Pemakaian ruang bedah',
                    ],
                    [
                        'nomor_batch' => 'MLX-2026-002',
                        'jumlah_awal' => 40,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(8),
                        'tanggal_expired' => $today->copy()->addDays(210),
                        'keterangan_masuk' => 'Restock analgesik injeksi',
                    ],
                ],
            ],
            [
                'kode_obat' => 'OBT-006',
                'nama_obat' => 'B-Complex Vet Drops',
                'kategori' => 'Vitamin & Suplemen',
                'satuan' => 'Botol',
                'deskripsi' => 'Suplemen vitamin B kompleks cair untuk meningkatkan nafsu makan dan stamina hewan.',
                'harga' => 28000,
                'stok_minimum' => 20,
                'batches' => [
                    [
                        'nomor_batch' => 'BCX-2026-001',
                        'jumlah_awal' => 60,
                        'jumlah_keluar' => 15,
                        'tanggal_masuk' => $today->copy()->subDays(25),
                        'tanggal_expired' => $today->copy()->addDays(300),
                        'keterangan_masuk' => 'Pengadaan suplemen vitamin',
                        'keterangan_keluar' => 'Penjualan & pemberian pasien rawat jalan',
                    ],
                ],
            ],
            [
                'kode_obat' => 'OBT-007',
                'nama_obat' => 'Povidone Iodine Vet 10%',
                'kategori' => 'Antiseptik',
                'satuan' => 'Botol',
                'deskripsi' => 'Larutan antiseptik untuk sterilisasi area operasi dan perawatan luka luar hewan.',
                'harga' => 22000,
                'stok_minimum' => 15,
                'batches' => [
                    [
                        'nomor_batch' => 'PVI-2026-001',
                        'jumlah_awal' => 45,
                        'jumlah_keluar' => 10,
                        'tanggal_masuk' => $today->copy()->subDays(14),
                        'tanggal_expired' => $today->copy()->addDays(270),
                        'keterangan_masuk' => 'Pengadaan antiseptik klinik',
                        'keterangan_keluar' => 'Pemakaian ruang tindakan',
                    ],
                ],
            ],
            [
                'kode_obat' => 'OBT-008',
                'nama_obat' => 'Oxytocin Vet 10 IU',
                'kategori' => 'Hormon',
                'satuan' => 'Ampul',
                'deskripsi' => 'Preparat hormon oksitosin untuk membantu kontraksi uterus pada penanganan persalinan hewan.',
                'harga' => 55000,
                'stok_minimum' => 10,
                'batches' => [
                    [
                        'nomor_batch' => 'OXY-2026-001',
                        'jumlah_awal' => 12,
                        'jumlah_keluar' => 2,
                        'tanggal_masuk' => $today->copy()->subDays(35),
                        'tanggal_expired' => $today->copy()->addDays(18),
                        'keterangan_masuk' => 'Penerimaan hormon reproduksi',
                        'keterangan_keluar' => 'Tindakan kebidanan hewan',
                    ],
                    [
                        'nomor_batch' => 'OXY-2026-002',
                        'jumlah_awal' => 25,
                        'jumlah_keluar' => 0,
                        'tanggal_masuk' => $today->copy()->subDays(6),
                        'tanggal_expired' => $today->copy()->addDays(190),
                        'keterangan_masuk' => 'Restock hormon reproduksi',
                    ],
                ],
            ],
        ];

        foreach ($daftarObat as $data) {
            $obat = Obat::create([
                'kode_obat' => $data['kode_obat'],
                'nama_obat' => $data['nama_obat'],
                'kategori_id' => $kategoriMap[$data['kategori']],
                'satuan_id' => $satuanMap[$data['satuan']],
                'deskripsi' => $data['deskripsi'],
                'harga' => $data['harga'],
                'stok_minimum' => $data['stok_minimum'],
            ]);

            foreach ($data['batches'] as $batchData) {
                $sisaJumlah = $batchData['jumlah_awal'] - $batchData['jumlah_keluar'];

                $stokObat = StokObat::create([
                    'obat_id' => $obat->id,
                    'nomor_batch' => $batchData['nomor_batch'],
                    'jumlah' => $sisaJumlah,
                    'tanggal_masuk' => $batchData['tanggal_masuk']->toDateString(),
                    'tanggal_expired' => $batchData['tanggal_expired']->toDateString(),
                ]);

                StokMutasi::create([
                    'obat_id' => $obat->id,
                    'stok_obat_id' => $stokObat->id,
                    'tipe' => 'masuk',
                    'jumlah' => $batchData['jumlah_awal'],
                    'nomor_batch' => $stokObat->nomor_batch,
                    'tanggal_expired' => $batchData['tanggal_expired']->toDateString(),
                    'keterangan' => $batchData['keterangan_masuk'],
                    'user_id' => $staffAdmin->id,
                    'tanggal' => $batchData['tanggal_masuk']->toDateString(),
                ]);

                if ($batchData['jumlah_keluar'] > 0) {
                    $tanggalKeluar = $batchData['tanggal_masuk']->copy()->addDays(3);
                    if ($tanggalKeluar->greaterThan($today)) {
                        $tanggalKeluar = $today->copy();
                    }

                    StokMutasi::create([
                        'obat_id' => $obat->id,
                        'stok_obat_id' => $stokObat->id,
                        'tipe' => 'keluar',
                        'jumlah' => $batchData['jumlah_keluar'],
                        'nomor_batch' => $stokObat->nomor_batch,
                        'tanggal_expired' => $batchData['tanggal_expired']->toDateString(),
                        'keterangan' => $batchData['keterangan_keluar'] ?? 'Pengeluaran obat sesuai prosedur FEFO',
                        'user_id' => $manager->id,
                        'tanggal' => $tanggalKeluar->toDateString(),
                    ]);
                }
            }
        }
    }
}
