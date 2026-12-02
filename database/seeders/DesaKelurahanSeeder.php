<?php

namespace Database\Seeders;

use App\Models\DesaKelurahan;
use Illuminate\Database\Seeder;

class DesaKelurahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $desaKelurahanList = [
            [
                'nama' => 'Mallawa',
                'status_administratif' => 'Kelurahan',
                'estimasi_penduduk' => 3850,
                'jumlah_kk' => 920,
                'nama_pimpinan' => 'Lurah Mallawa',
                'luas_wilayah' => 18.40,
                'urutan' => 1,
            ],
            [
                'nama' => 'Palanro',
                'status_administratif' => 'Kelurahan',
                'estimasi_penduduk' => 4120,
                'jumlah_kk' => 1150,
                'nama_pimpinan' => 'Lurah Palanro',
                'luas_wilayah' => 22.10,
                'urutan' => 2,
            ],
            [
                'nama' => 'Bojo Baru',
                'status_administratif' => 'Kelurahan',
                'estimasi_penduduk' => 3400,
                'jumlah_kk' => 980,
                'nama_pimpinan' => 'Lurah Bojo Baru',
                'luas_wilayah' => 19.50,
                'urutan' => 3,
            ],
            [
                'nama' => 'Cilellang',
                'status_administratif' => 'Kelurahan',
                'estimasi_penduduk' => 3250,
                'jumlah_kk' => 910,
                'nama_pimpinan' => 'Lurah Cilellang',
                'luas_wilayah' => 21.00,
                'urutan' => 4,
            ],
            [
                'nama' => 'Nepo',
                'status_administratif' => 'Kelurahan',
                'estimasi_penduduk' => 2980,
                'jumlah_kk' => 860,
                'nama_pimpinan' => 'Lurah Nepo',
                'luas_wilayah' => 24.80,
                'urutan' => 5,
            ],
            [
                'nama' => 'Bojo',
                'status_administratif' => 'Desa',
                'estimasi_penduduk' => 2870,
                'jumlah_kk' => 820,
                'nama_pimpinan' => 'Kepala Desa Bojo',
                'luas_wilayah' => 20.30,
                'urutan' => 6,
            ],
            [
                'nama' => 'Kupa',
                'status_administratif' => 'Desa',
                'estimasi_penduduk' => 2650,
                'jumlah_kk' => 780,
                'nama_pimpinan' => 'Kepala Desa Kupa',
                'luas_wilayah' => 19.80,
                'urutan' => 7,
            ],
            [
                'nama' => 'Manuba',
                'status_administratif' => 'Desa',
                'estimasi_penduduk' => 2550,
                'jumlah_kk' => 750,
                'nama_pimpinan' => 'Kepala Desa Manuba',
                'luas_wilayah' => 19.30,
                'urutan' => 8,
            ],
        ];

        foreach ($desaKelurahanList as $item) {
            DesaKelurahan::updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}

