<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $layananList = [
            [
                'nama_layanan' => 'Administrasi',
                'slug' => 'administrasi',
                'deskripsi' => 'Pelayanan permohonan surat dan administrasi kependudukan warga secara terpadu.',
                'ikon' => 'fa-regular fa-file-lines',
                'kategori' => 'Layanan Pokok',
                'tautan' => '/layanan',
                'urutan' => 1,
                'is_aktif' => true,
            ],
            [
                'nama_layanan' => 'Jadwal Pelayanan',
                'slug' => 'jadwal-pelayanan',
                'deskripsi' => 'Informasi jam operasional pelayanan tatap muka di kantor dan verifikasi berkas online.',
                'ikon' => 'fa-regular fa-clock',
                'kategori' => 'Informasi',
                'tautan' => '/profil#jadwal',
                'urutan' => 2,
                'is_aktif' => true,
            ],
            [
                'nama_layanan' => 'Potensi Wilayah',
                'slug' => 'potensi-wilayah',
                'deskripsi' => 'Data potensi kebaharian, perkebunan, sentra UMKM, dan destinasi pesisir Mallusetasi.',
                'ikon' => 'fa-solid fa-earth-americas',
                'kategori' => 'Wilayah',
                'tautan' => '/profil#wilayah',
                'urutan' => 3,
                'is_aktif' => true,
            ],
            [
                'nama_layanan' => 'Pengaduan Warga',
                'slug' => 'pengaduan-warga',
                'deskripsi' => 'Kanal resmi penyampaian keluhan fasilitas publik dan aspirasi untuk ditindaklanjuti.',
                'ikon' => 'fa-solid fa-bullhorn',
                'kategori' => 'Aspirasi',
                'tautan' => '/pengaduan',
                'urutan' => 4,
                'is_aktif' => true,
            ],
            [
                'nama_layanan' => 'Berita & Agenda',
                'slug' => 'berita-agenda',
                'deskripsi' => 'Publikasi kegiatan resmi, koordinasi pemerintahan, serta agenda pembangunan wilayah.',
                'ikon' => 'fa-regular fa-newspaper',
                'kategori' => 'Informasi',
                'tautan' => '/berita',
                'urutan' => 5,
                'is_aktif' => true,
            ],
            [
                'nama_layanan' => 'Informasi Publik',
                'slug' => 'informasi-publik',
                'deskripsi' => 'Transparansi dokumen publik, pengumuman, serta tata cara pengurusan perizinan.',
                'ikon' => 'fa-solid fa-circle-info',
                'kategori' => 'Transparansi',
                'tautan' => '/profil',
                'urutan' => 6,
                'is_aktif' => true,
            ],
        ];

        foreach ($layananList as $item) {
            Layanan::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}

