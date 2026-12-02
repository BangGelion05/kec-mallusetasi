<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Masyarakat;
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
        // 1. Akun Admin (Administrator, Camat, & Staf Operator)
        $this->call(AdminSeeder::class);

        // 2. Akun Masyarakat Contoh
        $wargaList = [
            [
                'nama' => 'Andi Mappanyompa',
                'email' => 'andi.mappanyompa@gmail.com',
                'nik' => '7311021234560001',
                'no_wa' => '082345678901',
                'desa_kelurahan' => 'Palanro',
                'alamat' => 'Jl. Poros Barru - Parepare No. 45, Lingkungan Palanro',
                'status_verifikasi' => 'terverifikasi',
                'pekerjaan' => 'Pegawai Swasta',
            ],
            [
                'nama' => 'Faisal Baharuddin',
                'email' => 'warga@mallusetasi.go.id',
                'nik' => '7311021204980001',
                'no_wa' => '082155667788',
                'desa_kelurahan' => 'Mallawa',
                'alamat' => 'Dusun Labuange, Kelurahan Mallawa',
                'status_verifikasi' => 'terverifikasi',
                'pekerjaan' => 'Wiraswasta',
            ],
            [
                'nama' => 'Siti Rahma',
                'email' => 'siti.rahma@gmail.com',
                'nik' => '7311026509970002',
                'no_wa' => '082188776655',
                'desa_kelurahan' => 'Palanro',
                'alamat' => 'Jl. Pahlawan RT 01 / RW 02, Palanro',
                'status_verifikasi' => 'perlu_validasi',
                'pekerjaan' => 'Guru Honorer',
            ],
            [
                'nama' => 'Nurhasanah',
                'email' => 'nurhasanah@gmail.com',
                'nik' => '7311025501950003',
                'no_wa' => '085242113344',
                'desa_kelurahan' => 'Kupa',
                'alamat' => 'Dusun Kupa Barat, RT 03, Desa Kupa',
                'status_verifikasi' => 'terverifikasi',
                'pekerjaan' => 'Petani / Pekebun',
            ],
            [
                'nama' => 'Muhammad Rusdi',
                'email' => 'muh.rusdi@gmail.com',
                'nik' => '7311021408920004',
                'no_wa' => '081399887766',
                'desa_kelurahan' => 'Bojo Baru',
                'alamat' => 'Pesisir Bojo Baru No. 12',
                'status_verifikasi' => 'perlu_validasi',
                'pekerjaan' => 'Nelayan',
            ],
            [
                'nama' => 'Hasmawati',
                'email' => 'hasmawati@yahoo.com',
                'nik' => '7311024203990005',
                'no_wa' => '087811223344',
                'desa_kelurahan' => 'Cilellang',
                'alamat' => 'Kampung Baru Cilellang, RT 02',
                'status_verifikasi' => 'terverifikasi',
                'pekerjaan' => 'Pedagang',
            ],
            [
                'nama' => 'Syamsul Alam',
                'email' => 'syamsul.alam@gmail.com',
                'nik' => '7311021811880006',
                'no_wa' => '082233445566',
                'desa_kelurahan' => 'Nepo',
                'alamat' => 'Dusun Nepo Timur, Kelurahan Nepo',
                'status_verifikasi' => 'terverifikasi',
                'pekerjaan' => 'Peternak',
            ],
            [
                'nama' => 'Rosdiana',
                'email' => 'rosdiana.manuba@gmail.com',
                'nik' => '7311025007960007',
                'no_wa' => '085344556677',
                'desa_kelurahan' => 'Manuba',
                'alamat' => 'Jl. Desa Manuba Tengah RT 01',
                'status_verifikasi' => 'perlu_validasi',
                'pekerjaan' => 'Mengurus Rumah Tangga',
            ],
        ];

        foreach ($wargaList as $warga) {
            $user = User::updateOrCreate(
                ['email' => $warga['email']],
                [
                    'nama' => $warga['nama'],
                    'name' => $warga['nama'],
                    'alamat_email' => $warga['email'],
                    'password' => Hash::make('password'),
                    'role' => 'masyarakat',
                    'no_wa' => $warga['no_wa'],
                    'alamat' => $warga['alamat'],
                    'desa_kelurahan' => $warga['desa_kelurahan'],
                    'pekerjaan' => $warga['pekerjaan'],
                ]
            );

            Masyarakat::updateOrCreate(
                ['user_id' => $user->id_user],
                [
                    'nik' => $warga['nik'],
                    'foto_ktp' => null,
                    'status_verifikasi' => $warga['status_verifikasi'],
                    'verified_at' => $warga['status_verifikasi'] === 'terverifikasi' ? now() : null,
                ]
            );
        }

        // 3. Jalankan Seeders Tampilan & Master Data
        $this->call([
            ProfilKecamatanSeeder::class,
            DesaKelurahanSeeder::class,
            LayananSeeder::class,
            BeritaSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
