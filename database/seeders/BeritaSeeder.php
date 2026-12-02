<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritaList = [
            [
                'judul' => 'Kegiatan Pelayanan Publik',
                'slug' => 'kegiatan-pelayanan-publik',
                'kategori' => 'Pelayanan',
                'ringkasan' => 'Peningkatan kualitas pelayanan administrasi menjadi bagian penting dalam penyelenggaraan pemerintahan yang responsif, transparan, dan mudah diakses masyarakat.',
                'isi' => "Pelayanan publik yang baik tidak hanya ditentukan oleh kecepatan penyelesaian dokumen, tetapi juga oleh kejelasan informasi, keramahan petugas, dan kemudahan alur pengajuan. Dalam konteks pelayanan kecamatan, warga perlu memperoleh panduan yang sederhana agar dapat mempersiapkan persyaratan dengan tepat sebelum datang ke kantor.\n\nKegiatan pelayanan dapat mencakup penerimaan permohonan, pemeriksaan kelengkapan dokumen, pemberian penjelasan prosedur, serta tindak lanjut terhadap pertanyaan masyarakat. Setiap tahapan sebaiknya dicatat dan dievaluasi agar hambatan yang berulang dapat diminimalisasi lebih dini.\n\nPublikasi kegiatan pelayanan juga menjadi sarana untuk mempermudah komunikasi informasi seperti jam operasional, jenis layanan, dan memfasilitasi masyarakat mengetahui tata cara memperoleh layanan yang tersedia.",
                'gambar' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80',
                'tanggal_kegiatan' => now()->subDays(3)->toDateString(),
                'tanggal_terbit' => now()->subDays(2)->toDateString(),
                'lokasi_kegiatan' => 'Kecamatan Mallusetasi, Kab. Barru',
                'penyelenggara' => 'Kecamatan Mallusetasi',
                'sumber' => 'Berita Kecamatan',
                'sorotan' => [
                    'Penerimaan dan verifikasi berkas',
                    'Informasi, pendampingan, dan tindak lanjut',
                    'Foto loket dan aktivitas pelayanan',
                ],
                'rincian' => [
                    ['komponen' => 'Tahap Layanan', 'keterangan' => 'Penerimaan dan verifikasi berkas'],
                    ['komponen' => 'Fokus Kegiatan', 'keterangan' => 'Informasi, pendampingan, dan tindak lanjut'],
                    ['komponen' => 'Dokumentasi', 'keterangan' => 'Foto loket dan aktivitas pelayanan'],
                    ['komponen' => 'Hasil Kegiatan', 'keterangan' => 'Pelayanan yang jelas dan informatif bagi masyarakat'],
                ],
            ],
            [
                'judul' => 'Koordinasi Pemerintahan',
                'slug' => 'koordinasi-pemerintahan',
                'kategori' => 'Pemerintahan',
                'ringkasan' => 'Forum koordinasi menjadi ruang penting untuk menyelaraskan prioritas pembangunan, pelayanan, serta kebutuhan masyarakat lintas unit kerja.',
                'isi' => "Koordinasi pemerintahan membantu setiap pihak memahami tugas, tantangan, dan prioritas yang perlu ditangani bersama. Melalui pembahasan yang terstruktur, agenda pelayanan dan pembangunan wilayah dapat direncanakan secara lebih terpadu.\n\nPertemuan koordinasi umumnya diawali dengan pemaparan kondisi terkini, dilanjutkan pembahasan persoalan lapangan dan penyusunan langkah tindak lanjut. Hasil pembahasan perlu didokumentasikan agar kepatuhan terhadap hasil rapat dapat dipantau secara konsisten.\n\nTransparansi informasi mengenai tujuan dan tindak lanjut kegiatan dapat memperkuat kepercayaan publik sekaligus membuka ruang partisipasi masyarakat dalam menyampaikan aspirasi.",
                'gambar' => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=800&q=80',
                'tanggal_kegiatan' => now()->subDays(5)->toDateString(),
                'tanggal_terbit' => now()->subDays(4)->toDateString(),
                'lokasi_kegiatan' => 'Kecamatan Mallusetasi, Kab. Barru',
                'penyelenggara' => 'Kecamatan Mallusetasi',
                'sumber' => 'Berita Kecamatan',
                'sorotan' => [
                    'Rapat koordinasi dan evaluasi',
                    'Agenda lintas unit dan prioritas wilayah',
                    'Foto rapat dan notula',
                ],
                'rincian' => [
                    ['komponen' => 'Bentuk Kegiatan', 'keterangan' => 'Rapat koordinasi dan evaluasi'],
                    ['komponen' => 'Fokus Pembahasan', 'keterangan' => 'Agenda lintas unit dan prioritas wilayah'],
                    ['komponen' => 'Dokumentasi', 'keterangan' => 'Foto rapat dan notula'],
                    ['komponen' => 'Keputusan', 'keterangan' => 'Rencana tindak lanjut dan informasi masyarakat'],
                ],
            ],
            [
                'judul' => 'Gotong Royong Lingkungan',
                'slug' => 'gotong-royong-lingkungan',
                'kategori' => 'Masyarakat',
                'ringkasan' => 'Kegiatan partisipasi warga dalam menjaga kebersihan dan kenyamanan lingkungan di kawasan pesisir pantai dan pemukiman.',
                'isi' => "Semangat gotong royong warga Kecamatan Mallusetasi terwujud dalam kegiatan kerja bakti pembersihan saluran drainase dan pesisir pantai. Melalui keterlibatan masyarakat bersama jajaran pemerintah kecamatan dan desa/kelurahan, lingkungan yang bersih dan sehat dapat terus terpelihara.\n\nKegiatan ini dihadiri puluhan perwakilan warga, tokoh pemuda, dan kelompok peduli lingkungan yang secara bersama-sama mengangkut sampah residu dan menata area terbuka publik.",
                'gambar' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80',
                'tanggal_kegiatan' => now()->subDays(7)->toDateString(),
                'tanggal_terbit' => now()->subDays(6)->toDateString(),
                'lokasi_kegiatan' => 'Pesisir Palanro, Mallusetasi',
                'penyelenggara' => 'Kecamatan Mallusetasi & Warga',
                'sumber' => 'Berita Kecamatan',
                'sorotan' => [
                    'Pembersihan kawasan pesisir pantai',
                    'Partisipasi pemuda dan tokoh masyarakat',
                    'Pengelolaan sampah berbasis lingkungan',
                ],
                'rincian' => [
                    ['komponen' => 'Bentuk Kegiatan', 'keterangan' => 'Kerja bakti pembersihan pesisir dan drainase'],
                    ['komponen' => 'Peserta', 'keterangan' => 'Warga, aparat kecamatan, lurah, dan kelompok relawan'],
                    ['komponen' => 'Cakupan', 'keterangan' => 'Area publik sepanjang jalan pesisir Palanro'],
                    ['komponen' => 'Dampak', 'keterangan' => 'Lingkungan bersih dan saluran air berfungsi lancar'],
                ],
            ],
            [
                'judul' => 'Pemberdayaan UMKM Lokal',
                'slug' => 'pemberdayaan-umkm-lokal',
                'kategori' => 'Ekonomi',
                'ringkasan' => 'Sorotan potensi usaha masyarakat serta dukungan perizinan dan pendampingan terhadap ekonomi wilayah.',
                'isi' => "Pemerintah Kecamatan Mallusetasi memberikan fasilitasi Nomor Induk Berusaha (NIB) dan sertifikasi halal bagi para pelaku UMKM lokal olahan hasil laut dan pertanian. Langkah ini diharapkan mampu memperluas jangkauan pasar produk lokal hingga ke tingkat regional Sulawesi Selatan.",
                'gambar' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80',
                'tanggal_kegiatan' => now()->subDays(10)->toDateString(),
                'tanggal_terbit' => now()->subDays(9)->toDateString(),
                'lokasi_kegiatan' => 'Aula Kantor Camat Mallusetasi',
                'penyelenggara' => 'Kecamatan Mallusetasi & Dinas Koperasi',
                'sumber' => 'Berita Kecamatan',
                'sorotan' => [
                    'Pendampingan NIB dan legalitas usaha',
                    'Fasilitasi kemasan dan higienitas produk olahan laut',
                    'Akses permodalan perbankan daerah',
                ],
                'rincian' => [
                    ['komponen' => 'Peserta', 'keterangan' => '40 Pelaku UMKM dari 8 Desa/Kelurahan'],
                    ['komponen' => 'Materi', 'keterangan' => 'Penerbitan legalitas NIB & sertifikasi'],
                    ['komponen' => 'Fasilitator', 'keterangan' => 'Tenaga Pendamping UMKM Kabupaten Barru'],
                    ['komponen' => 'Target', 'keterangan' => 'Semua usaha mikro memiliki izin resmi'],
                ],
            ],
            [
                'judul' => 'Kegiatan Sosial dan Kesehatan',
                'slug' => 'kegiatan-sosial-dan-kesehatan',
                'kategori' => 'Sosial',
                'ringkasan' => 'Informasi kegiatan edukasi kesehatan dan pelayanan sosial bagi masyarakat lansia serta pencegahan stunting.',
                'isi' => "Penyuluhan gizi seimbang dan posyandu integrasi layanan primer dilaksanakan serentak untuk memastikan tumbuh kembang balita terpantau optimal. Pemerintah kecamatan secara aktif mengoordinasikan puskesmas dan kader desa dalam penanganan stunting di wilayah kerja.",
                'gambar' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=800&q=80',
                'tanggal_kegiatan' => now()->subDays(12)->toDateString(),
                'tanggal_terbit' => now()->subDays(11)->toDateString(),
                'lokasi_kegiatan' => 'Puskesmas Bojo Baru & Posyandu Terpadu',
                'penyelenggara' => 'Kecamatan Mallusetasi & Puskesmas',
                'sumber' => 'Berita Kecamatan',
                'sorotan' => [
                    'Pemeriksaan kesehatan gratis lansia',
                    'Distribusi makanan tambahan bergizi untuk balita',
                    'Penyuluhan sanitasi air bersih keluarga',
                ],
                'rincian' => [
                    ['komponen' => 'Sektor Layanan', 'keterangan' => 'Kesehatan Masyarakat & Pencegahan Stunting'],
                    ['komponen' => 'Sasaran', 'keterangan' => 'Ibu hamil, balita, dan lansia produktif'],
                    ['komponen' => 'Tempat', 'keterangan' => 'Posyandu Terpadu Desa Cilellang & Bojo Baru'],
                    ['komponen' => 'Hasil', 'keterangan' => '120 warga terlayani dengan rujukan terkontrol'],
                ],
            ],
            [
                'judul' => 'Informasi dan Agenda Kecamatan',
                'slug' => 'informasi-dan-agenda-kecamatan',
                'kategori' => 'Informasi',
                'ringkasan' => 'Rangkuman pengumuman, jadwal kegiatan, serta informasi pelayanan untuk warga masyarakat Kecamatan Mallusetasi.',
                'isi' => "Pemerintah Kecamatan Mallusetasi merilis jadwal operasional pelayanan administrasi terpadu serta agenda verifikasi lapangan berkas pertanahan dan perizinan non-usaha. Warga diimbau memanfaatkan portal layanan online sebelum melakukan verifikasi tatap muka di kantor kecamatan.",
                'gambar' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=800&q=80',
                'tanggal_kegiatan' => now()->subDays(15)->toDateString(),
                'tanggal_terbit' => now()->subDays(14)->toDateString(),
                'lokasi_kegiatan' => 'Kantor Kecamatan Mallusetasi',
                'penyelenggara' => 'Kecamatan Mallusetasi',
                'sumber' => 'Berita Kecamatan',
                'sorotan' => [
                    'Pembaruan jam buka loket pelayanan administrasi',
                    'SOP pengurusan surat keterangan nikah dan domisili',
                    'Akses kanal pengaduan langsung 24 jam',
                ],
                'rincian' => [
                    ['komponen' => 'Layanan Utama', 'keterangan' => 'Pelayanan Surat Mandiri & Pengaduan Warga'],
                    ['komponen' => 'Waktu Pelayanan', 'keterangan' => 'Senin - Jumat, pukul 08.00 - 15.30 WITA'],
                    ['komponen' => 'Media Layanan', 'keterangan' => 'Tatap Muka & Portal Digital Online'],
                    ['komponen' => 'Keterangan', 'keterangan' => 'Gratis dan bebas pungutan liar'],
                ],
            ],
        ];

        $authorId = DB::table('users')->where('role', 'admin')->value('id_user') ?? DB::table('users')->value('id_user');

        foreach ($beritaList as $item) {
            Berita::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );

            Post::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['judul'],
                    'slug' => $item['slug'],
                    'category' => $item['kategori'],
                    'ringkasan' => $item['ringkasan'],
                    'content' => $item['isi'],
                    'thumbnail' => $item['gambar'],
                    'tanggal_kegiatan' => $item['tanggal_kegiatan'],
                    'lokasi_kegiatan' => $item['lokasi_kegiatan'],
                    'penyelenggara' => $item['penyelenggara'],
                    'sumber' => $item['sumber'],
                    'sorotan' => $item['sorotan'],
                    'rincian' => $item['rincian'],
                    'is_published' => true,
                    'author_id' => $authorId,
                    'published_at' => $item['tanggal_terbit'] ?? now(),
                ]
            );
        }
    }
}

