<?php

namespace Database\Seeders;

use App\Models\ProfilKecamatan;
use Illuminate\Database\Seeder;

class ProfilKecamatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProfilKecamatan::updateOrCreate(
            ['nama_camat' => 'Nama Camat Mallusetasi'],
            [
                'nip_camat' => '19740510 199903 1 004',
                'foto_camat' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
                'sambutan_camat' => 'Kecamatan Mallusetasi terus berbenah menghadirkan pelayanan publik yang cepat, transparan, dan inklusif. Melalui platform digital ini, kami berharap warga dapat mengakses informasi dan layanan administrasi dengan mudah dari mana saja.',
                'sejarah' => 'Kecamatan Mallusetasi merupakan salah satu wilayah strategis di bagian utara Kabupaten Barru, Sulawesi Selatan. Terletak di perlintasan jalur utama Makassar - Parepare dan berbatasan langsung dengan perairan Selat Makassar di sisi barat. Mallusetasi memiliki kekayaan sejarah kebaharian, keramahan tradisi Bugis, serta komitmen pembangunan yang mengedepankan sinergi antara pemerintah wilayah dengan seluruh elemen masyarakat di 5 kelurahan dan 3 desa.',
                'visi_misi' => 'Mewujudkan Pelayanan yang Lebih Baik, Transparan, dan Terpercaya',
                'misi' => [
                    [
                        'nomor' => '01',
                        'uraian' => 'Meningkatkan kualitas dan kemudahan pelayanan administrasi bagi seluruh warga.',
                    ],
                    [
                        'nomor' => '02',
                        'uraian' => 'Mengembangkan integrasi sistem informasi digital berbasis Tanda Tangan Elektronik (TTE).',
                    ],
                    [
                        'nomor' => '03',
                        'uraian' => 'Memfasilitasi koordinasi pembangunan wilayah desa dan kelurahan yang merata.',
                    ],
                    [
                        'nomor' => '04',
                        'uraian' => 'Mewadahi aspirasi serta pengaduan masyarakat secara cepat, tanggap, dan solutif.',
                    ],
                ],
                'total_penduduk' => 25670,
                'total_kk' => 7420,
                'jumlah_laki_laki' => 12890,
                'jumlah_perempuan' => 12780,
                'luas_wilayah' => 165.20,
                'jumlah_desa_kelurahan' => 8,
                'alamat' => 'Palanro, Mallusetasi, Kabupaten Barru, Sulawesi Selatan 90753',
                'kontak' => '(0427) 21102 / 0812-4233-4455',
                'email' => 'kecamatan.mallusetasi@barrukab.go.id',
                'jam_pelayanan' => 'Senin - Jumat (08.00 - 15.30 WITA)',
            ]
        );
    }
}

