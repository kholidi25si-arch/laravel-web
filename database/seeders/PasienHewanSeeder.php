<?php

namespace Database\Seeders;

use App\Models\PasienHewan;
use Illuminate\Database\Seeder;

class PasienHewanSeeder extends Seeder
{
    /**
     * Data contoh pasien hewan (12 data) untuk menguji search, filter, dan pagination.
     * Aman dijalankan berulang: dicari berdasarkan nama hewan + nama pemilik.
     * Seeder memakai Model langsung, jadi email Rawat Inap tidak ikut terkirim.
     */
    public function run(): void
    {
        $data = [
            ['Acill',   'Kucing',  'Anggora',   'Jantan', '2026-10-14', 'Kia',    '081234568941', null,                   'Rawat Jalan'],
            ['dodi',    'Anjing',  'Buldog',    'Jantan', '2026-10-17', 'Aryak',  '081234568941', null,                   'Rawat Inap'],
            ['Mimi',    'Kucing',  'Persia',    'Betina', '2025-03-02', 'Sari',   '081200000001', 'sari@example.com',     'Rawat Jalan'],
            ['Bobi',    'Anjing',  'Golden',    'Jantan', '2024-07-21', 'Budi',   '081200000002', 'budi@example.com',     'Rawat Inap'],
            ['Luna',    'Kucing',  'Domestik',  'Betina', '2025-11-09', 'Rina',   '081200000003', null,                   'Rawat Jalan'],
            ['Coco',    'Kelinci', 'Holland',   'Betina', '2025-05-15', 'Dewi',   '081200000004', 'dewi@example.com',     'Rawat Jalan'],
            ['Rocky',   'Anjing',  'Husky',     'Jantan', '2023-12-01', 'Andi',   '081200000005', 'andi@example.com',     'Rawat Inap'],
            ['Kiki',    'Burung',  'Lovebird',  'Betina', '2026-01-18', 'Maya',   '081200000006', null,                   'Rawat Jalan'],
            ['Tom',     'Kucing',  'Bengal',    'Jantan', '2024-09-30', 'Fajar',  '081200000007', 'fajar@example.com',    'Rawat Jalan'],
            ['Snowy',   'Hamster', 'Syrian',    'Betina', '2026-02-11', 'Putri',  '081200000008', null,                   'Rawat Jalan'],
            ['Max',     'Anjing',  'Pomeranian','Jantan', '2025-08-25', 'Dimas',  '081200000009', 'dimas@example.com',    'Rawat Inap'],
            ['Oyen',    'Kucing',  'Domestik',  'Jantan', '2025-04-04', 'Lestari','081200000010', null,                   'Rawat Jalan'],
        ];

        foreach ($data as [$nama, $jenis, $ras, $kelamin, $lahir, $pemilik, $hp, $email, $status]) {
            PasienHewan::updateOrCreate(
                ['nama_hewan' => $nama, 'nama_pemilik' => $pemilik],
                [
                    'jenis_hewan'   => $jenis,
                    'ras'           => $ras,
                    'jenis_kelamin' => $kelamin,
                    'tanggal_lahir' => $lahir,
                    'no_hp_pemilik' => $hp,
                    'email_pemilik' => $email,
                    'status'        => $status,
                ]
            );
        }
    }
}
