<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'email' => 'admin@mallusetasi.go.id',
                'name' => 'admin',
                'nama' => 'Administrator Kecamatan Mallusetasi',
                'password' => 'password',
                'role' => 'admin',
                'no_wa' => '081242334455',
                'alamat' => 'Kantor Kecamatan Mallusetasi, Jl. Sultan Hasanuddin No. 10, Palanro',
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1985-05-15',
                'agama' => 'Islam',
                'pekerjaan' => 'Administrator Sistem & IT',
                'desa_kelurahan' => 'Palanro',
                'foto' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'email' => 'camat@mallusetasi.go.id',
                'name' => 'camat',
                'nama' => 'Andi Sandy Mulaputra, S.E., M.M.',
                'password' => 'password',
                'role' => 'admin',
                'no_wa' => '081144223344',
                'alamat' => 'Rumah Jabatan Camat, Jl. Sultan Hasanuddin No. 10, Palanro',
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1981-05-14',
                'agama' => 'Islam',
                'pekerjaan' => 'Camat Mallusetasi (Pembina Tk. I)',
                'desa_kelurahan' => 'Palanro',
                'foto' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'email' => 'operator@mallusetasi.go.id',
                'name' => 'operator',
                'nama' => 'Staf Pelayanan & Persuratan',
                'password' => 'password',
                'role' => 'admin',
                'no_wa' => '082155443322',
                'alamat' => 'Kantor Kecamatan Mallusetasi, Jl. Sultan Hasanuddin No. 10, Palanro',
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1992-08-20',
                'agama' => 'Islam',
                'pekerjaan' => 'Petugas Pelayanan Terpadu',
                'desa_kelurahan' => 'Palanro',
                'foto' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        foreach ($admins as $item) {
            $user = User::where('email', $item['email'])
                ->orWhere('alamat_email', $item['email'])
                ->first();

            if (! $user) {
                $user = new User();
                $user->id_user = (string) Str::uuid();
            }

            $user->fill([
                'email' => $item['email'],
                'alamat_email' => $item['email'],
                'nama' => $item['nama'],
                'name' => $item['name'],
                'password' => Hash::make($item['password']),
                'role' => $item['role'],
                'no_wa' => $item['no_wa'],
                'alamat' => $item['alamat'],
                'tempat_lahir' => $item['tempat_lahir'],
                'tanggal_lahir' => $item['tanggal_lahir'],
                'agama' => $item['agama'],
                'pekerjaan' => $item['pekerjaan'],
                'desa_kelurahan' => $item['desa_kelurahan'],
            ]);
            $user->save();

            Admin::updateOrCreate(
                ['user_id' => $user->id_user],
                [
                    'foto' => $item['foto'],
                ]
            );
        }

        $this->command?->info('Seeder Admin berhasil dieksekusi. 3 akun admin siap digunakan.');
    }
}
