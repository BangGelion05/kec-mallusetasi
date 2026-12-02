<?php

namespace App\Services;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Village;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SeoContentService
{
    /**
     * Ambil profil kecamatan dengan fallback aman.
     */
    public function getProfile(): Profile
    {
        try {
            return Profile::first() ?? new Profile();
        } catch (\Throwable $e) {
            return new Profile();
        }
    }

    /**
     * Metadata SEO per halaman statis publik.
     */
    public function getStaticPageMeta(string $key): array
    {
        $pages = [
            'home' => [
                'title' => 'Kecamatan Mallusetasi - Membangun Mallusetasi yang Maju, Melayani, dan Menginspirasi',
                'description' => 'Portal resmi Pemerintah Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan. Akses pelayanan surat online ber-TTE, pelacakan status permohonan, pengaduan warga, berita terkini, dan destinasi wisata.',
                'keywords' => 'Kecamatan Mallusetasi, Kabupaten Barru, Portal Pelayanan Publik, Surat Online TTE, Pemerintah Kecamatan Mallusetasi, Palanro, Sulawesi Selatan',
                'url' => route('home'),
                'markdown_url' => route('seo.md.home'),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            'profile' => [
                'title' => 'Profil Kecamatan Mallusetasi - Gambaran Wilayah & Pelayanan',
                'description' => 'Profil resmi Kecamatan Mallusetasi meliputi sambutan Camat, struktur organisasi, visi dan misi, sejarah wilayah, statistik demografi penduduk, serta daftar 3 kelurahan dan 5 desa.',
                'keywords' => 'Profil Kecamatan Mallusetasi, Demografi Mallusetasi, Sejarah Kecamatan Mallusetasi, Camat Mallusetasi, Kelurahan Palanro, Mallawa, Bojo Baru, Desa Cilellang, Nepo, Bojo, Kupa, Manuba',
                'url' => route('profile'),
                'markdown_url' => route('seo.md.profile'),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            'news.index' => [
                'title' => 'Berita & Kegiatan Kecamatan Mallusetasi',
                'description' => 'Kumpulan berita terbaru, pengumuman resmi pemerintah kecamatan, agenda pembangunan, dan liputan kegiatan kemasyarakatan di Kecamatan Mallusetasi, Kabupaten Barru.',
                'keywords' => 'Berita Kecamatan Mallusetasi, Informasi Publik Kabupaten Barru, Kegiatan Pemerintah Kecamatan, Pengumuman Resmi Mallusetasi, Berita Desa Kelurahan',
                'url' => route('news.index'),
                'markdown_url' => route('seo.md.news.index'),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            'tourism.index' => [
                'title' => 'Pariwisata & Destinasi Wisata Unggulan - Kecamatan Mallusetasi',
                'description' => 'Jelajahi katalog destinasi wisata unggulan di Kecamatan Mallusetasi, Kabupaten Barru termasuk Pulau Dutungan, Pantai Kupa, Pantai Labuange, dan pesona alam pesisir Selat Makassar.',
                'keywords' => 'Pariwisata Kecamatan Mallusetasi, Wisata Kabupaten Barru, Pulau Dutungan, Pantai Kupa, Pantai Labuange, Objek Wisata Sulawesi Selatan, Wisata Pesisir',
                'url' => route('tourism.index'),
                'markdown_url' => route('seo.md.tourism.index'),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            'services.index' => [
                'title' => 'Pelayanan Surat Mandiri Online - Kecamatan Mallusetasi',
                'description' => 'Layanan pengajuan surat keterangan mandiri secara daring di Kantor Kecamatan Mallusetasi meliputi Rekomendasi Nikah dan Izin Penggunaan Fasilitas Umum dengan Tanda Tangan Elektronik (TTE).',
                'keywords' => 'Pelayanan Surat Online Mallusetasi, Rekomendasi Nikah Kecamatan, Izin Fasilitas Umum, Tanda Tangan Elektronik, TTE Kecamatan Mallusetasi, Administrasi Kecamatan Barru',
                'url' => route('services.index'),
                'markdown_url' => route('seo.md.services.index'),
                'changefreq' => 'monthly',
                'priority' => '0.9',
            ],
            'services.track' => [
                'title' => 'Lacak Status Permohonan Surat - Kecamatan Mallusetasi',
                'description' => 'Pantau status verifikasi dan progres pengajuan surat online Anda di Kecamatan Mallusetasi secara real-time menggunakan kode pelacakan (tracking code) resmi.',
                'keywords' => 'Lacak Surat Mallusetasi, Cek Status Permohonan Surat, Tracking Code Surat Kecamatan, Unduh Surat TTE Barru',
                'url' => route('services.track'),
                'markdown_url' => route('seo.md.services.track'),
                'changefreq' => 'daily',
                'priority' => '0.7',
            ],
            'complaints.index' => [
                'title' => 'Layanan Pengaduan & Aspirasi Warga - Kecamatan Mallusetasi',
                'description' => 'Kanal resmi pengaduan masyarakat, keluhan pelayanan publik, dan penyampaian aspirasi warga Kecamatan Mallusetasi yang terpantau secara transparan dengan nomor tiket.',
                'keywords' => 'Pengaduan Masyarakat Mallusetasi, Aspirasi Warga Barru, Lapor Kecamatan Mallusetasi, Pelayanan Publik Transparan, Tiket Pengaduan Warga',
                'url' => route('complaints.index'),
                'markdown_url' => route('seo.md.complaints.index'),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
        ];

        return $pages[$key] ?? $pages['home'];
    }

    /**
     * Hasilkan konten robots.txt dinamis.
     */
    public function robotsTxt(): string
    {
        $sitemapUrl = url('/sitemap.xml');
        $llmsUrl = url('/llms.txt');

        $disallowed = [
            '/admin',
            '/admin/',
            '/akun',
            '/akun/',
            '/login',
            '/register',
            '/lupa-kata-sandi',
            '/verifikasi-otp',
            '/atur-kata-sandi',
            '/auth/',
            '/chatbot/',
            '/api/',
            '/layanan/*/edit',
            '/layanan/unduh/',
            '/verify-tte/',
            '/verifikasi-tte/',
        ];

        $disallowLines = implode("\n", array_map(fn (string $path) => "Disallow: {$path}", $disallowed));

        $allowed = [
            '/',
            '/profil',
            '/berita',
            '/pariwisata',
            '/layanan',
            '/layanan/lacak',
            '/pengaduan',
            '/llms.txt',
            '/llms-full.txt',
            '/*.md$',
        ];

        $allowLines = implode("\n", array_map(fn (string $path) => "Allow: {$path}", $allowed));

        $crawlers = [
            'Googlebot',
            'Bingbot',
            'GPTBot',
            'ChatGPT-User',
            'OAI-SearchBot',
            'ClaudeBot',
            'PerplexityBot',
            'Google-Extended',
        ];

        $crawlerSections = [];
        foreach ($crawlers as $bot) {
            $crawlerSections[] = "User-agent: {$bot}\nAllow: /\nDisallow: /admin/\nDisallow: /akun/\nDisallow: /api/";
        }

        return implode("\n\n", [
            "# Robots.txt - Portal Resmi Pemerintah Kecamatan Mallusetasi, Kabupaten Barru\n" .
            "# Panduan konteks AI & LLM: {$llmsUrl}\n\n" .
            "User-agent: *\n{$allowLines}\n{$disallowLines}",
            implode("\n\n", $crawlerSections),
            "Sitemap: {$sitemapUrl}",
        ]) . "\n";
    }

    /**
     * Hasilkan konten sitemap.xml dinamis (halaman statis + berita + wisata + tautan alternatif Markdown).
     */
    public function sitemapXml(): string
    {
        $urls = [];
        $today = Carbon::now('Asia/Makassar')->toAtomString();

        foreach (['home', 'profile', 'news.index', 'tourism.index', 'services.index', 'services.track', 'complaints.index'] as $key) {
            $meta = $this->getStaticPageMeta($key);
            $urls[] = [
                'loc' => $meta['url'],
                'lastmod' => $today,
                'changefreq' => $meta['changefreq'],
                'priority' => $meta['priority'],
                'markdown_url' => $meta['markdown_url'],
            ];
        }

        // Halaman berita terpublikasi dari database
        try {
            $posts = Post::where('is_published', true)
                ->latest('published_at')
                ->latest('created_at')
                ->get();

            foreach ($posts as $post) {
                if (empty($post->slug)) {
                    continue;
                }
                $lastmod = ($post->updated_at ?? $post->published_at ?? $post->created_at ?? now())
                    ->copy()
                    ->setTimezone('Asia/Makassar')
                    ->toAtomString();

                $urls[] = [
                    'loc' => route('news.show', ['slug' => $post->slug]),
                    'lastmod' => $lastmod,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                    'markdown_url' => route('seo.md.news.show', ['slug' => $post->slug]),
                ];
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel belum tersedia
        }

        // Halaman detail pariwisata dari TourismService
        try {
            $destinations = TourismService::getAll();
            foreach ($destinations as $item) {
                if (empty($item['slug'])) {
                    continue;
                }
                $urls[] = [
                    'loc' => route('tourism.show', ['slug' => $item['slug']]),
                    'lastmod' => $today,
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                    'markdown_url' => route('seo.md.tourism.show', ['slug' => $item['slug']]),
                ];
            }
        } catch (\Throwable $e) {
            // Abaikan jika layanan pariwisata gagal dimuat
        }

        // Sertakan pula dokumen Markdown ringkas agar crawler LLM mudah menemukannya
        $urls[] = [
            'loc' => url('/llms.txt'),
            'lastmod' => $today,
            'changefreq' => 'weekly',
            'priority' => '0.6',
            'markdown_url' => null,
        ];
        $urls[] = [
            'loc' => url('/llms-full.txt'),
            'lastmod' => $today,
            'changefreq' => 'weekly',
            'priority' => '0.6',
            'markdown_url' => null,
        ];

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

        foreach ($urls as $entry) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>' . $this->xmlEscape($entry['loc']) . '</loc>';
            $xml[] = '    <lastmod>' . $this->xmlEscape($entry['lastmod']) . '</lastmod>';
            $xml[] = '    <changefreq>' . $this->xmlEscape($entry['changefreq']) . '</changefreq>';
            $xml[] = '    <priority>' . $this->xmlEscape($entry['priority']) . '</priority>';
            if (!empty($entry['markdown_url'])) {
                $xml[] = '    <xhtml:link rel="alternate" type="text/markdown" href="' . $this->xmlEscape($entry['markdown_url']) . '" />';
            }
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return implode("\n", $xml) . "\n";
    }

    /**
     * Hasilkan dokumen standar llms.txt sesuai spesifikasi https://llmstxt.org/.
     */
    public function llmsTxt(): string
    {
        $profil = $this->getProfile();
        $jadwal = $profil->jadwal_pelayanan;
        $officeName = $profil->nama_kantor ?: 'Kantor Kecamatan Mallusetasi';

        $lines = [
            "# {$officeName} — Kabupaten Barru",
            "",
            "> Portal pelayanan publik digital dan pusat informasi resmi Pemerintah Kecamatan Mallusetasi, Kabupaten Barru, Provinsi Sulawesi Selatan.",
            "",
            "- **Alamat Kantor**: {$profil->alamat_kantor}",
            "- **Wilayah Administratif**: {$profil->wilayah_administratif} (3 Kelurahan & 5 Desa)",
            "- **Camat**: {$profil->nama_camat}",
            "- **Telepon**: {$profil->telepon_kantor}",
            "- **Email**: {$profil->email_kantor}",
            "- **Jam Operasional**: Senin–Kamis {$jadwal['senin_kamis']['buka']}–{$jadwal['senin_kamis']['tutup']} WITA; Jumat {$jadwal['jumat']['buka']}–{$jadwal['jumat']['tutup']} WITA",
            "- **Negosiasi Konten**: Setiap halaman publik mendukung header `Accept: text/markdown` dan tautan langsung berakhiran `.md`.",
            "",
            "## Halaman Utama (Versi Markdown)",
            "",
            "- [Beranda Kecamatan Mallusetasi](" . route('seo.md.home') . "): Ringkasan portal layanan publik, jam loket real-time, berita terkini, dan tautan cepat layanan warga.",
            "- [Profil Wilayah & Demografi](" . route('seo.md.profile') . "): Sambutan Camat, struktur pejabat, visi & misi, sejarah, statistik kependudukan, serta daftar 3 kelurahan dan 5 desa.",
            "- [Pelayanan Surat Mandiri Online](" . route('seo.md.services.index') . "): Panduan pengajuan Rekomendasi Nikah dan Izin Penggunaan Fasilitas Umum ber-Tanda Tangan Elektronik (TTE).",
            "- [Lacak Status Permohonan Surat](" . route('seo.md.services.track') . "): Pemantauan progres surat daring menggunakan kode pelacakan resmi.",
            "- [Layanan Pengaduan & Aspirasi Warga](" . route('seo.md.complaints.index') . "): Pelaporan keluhan dan aspirasi pembangunan masyarakat terpadu dengan nomor tiket.",
            "- [Berita & Kegiatan Kecamatan](" . route('seo.md.news.index') . "): Arsip berita resmi, pengumuman pemerintahan, dan dokumentasi kegiatan wilayah.",
            "- [Pariwisata & Destinasi Unggulan](" . route('seo.md.tourism.index') . "): Katalog objek wisata alam dan pesisir Kecamatan Mallusetasi beserta koordinat dan fasilitas.",
            "",
        ];

        // Daftar Berita Terbaru
        try {
            $posts = Post::where('is_published', true)
                ->latest('published_at')
                ->latest('created_at')
                ->take(10)
                ->get();

            if ($posts->isNotEmpty()) {
                $lines[] = "## Berita & Kegiatan Terbaru";
                $lines[] = "";
                foreach ($posts as $post) {
                    if (empty($post->slug)) {
                        continue;
                    }
                    $mdUrl = route('seo.md.news.show', ['slug' => $post->slug]);
                    $summary = Str::limit(preg_replace('/\s+/', ' ', strip_tags($post->ringkasan ?: $post->isi)), 140);
                    $lines[] = "- [{$post->judul}]({$mdUrl}): {$summary}";
                }
                $lines[] = "";
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel belum tersedia
        }

        // Daftar Destinasi Wisata
        try {
            $destinations = TourismService::getAll();
            if (!empty($destinations)) {
                $lines[] = "## Destinasi Pariwisata";
                $lines[] = "";
                foreach ($destinations as $item) {
                    if (empty($item['slug'])) {
                        continue;
                    }
                    $mdUrl = route('seo.md.tourism.show', ['slug' => $item['slug']]);
                    $summary = $item['ringkasan'] ?? ($item['tagline'] ?? '');
                    $lines[] = "- [{$item['nama']}]({$mdUrl}): {$summary}";
                }
                $lines[] = "";
            }
        } catch (\Throwable $e) {
            // Abaikan jika gagal memuat destinasi
        }

        $lines[] = "## Referensi Lengkap";
        $lines[] = "";
        $lines[] = "- [Referensi Pengetahuan Lengkap (llms-full.txt)](" . url('/llms-full.txt') . "): Seluruh konten profil, demografi, daftar desa/kelurahan, FAQ, layanan, wisata, dan berita dalam satu dokumen Markdown terpadu.";
        $lines[] = "- [Peta Situs XML (sitemap.xml)](" . url('/sitemap.xml') . "): Indeks seluruh URL publik beserta tautan alternatif Markdown.";

        return implode("\n", $lines) . "\n";
    }

    /**
     * Hasilkan dokumen llms-full.txt berisi agregasi konten lengkap portal publik.
     */
    public function llmsFullTxt(): string
    {
        $profil = $this->getProfile();
        $jadwal = $profil->jadwal_pelayanan;
        $villages = $this->getVillagesCollection();
        $faqs = $this->getActiveFaqs();
        $destinations = TourismService::getAll();

        $totalPop = (int) $villages->sum('population_count');
        if ($totalPop <= 0) {
            $totalPop = (int) $profil->total_penduduk;
        }

        $sections = [];
        $sections[] = "# {$profil->nama_kantor} — Dokumentasi Konten Lengkap (llms-full.txt)\n\n" .
            "> Dokumen komprehensif seluruh informasi resmi, layanan publik, profil wilayah, demografi, FAQ, destinasi wisata, dan berita Kecamatan Mallusetasi, Kabupaten Barru.\n\n" .
            "- **Situs Web**: " . url('/') . "\n" .
            "- **Indeks LLM**: " . url('/llms.txt') . "\n" .
            "- **Alamat**: {$profil->alamat_kantor}\n" .
            "- **Telepon**: {$profil->telepon_kantor}\n" .
            "- **Email**: {$profil->email_kantor}\n" .
            "- **Jam Operasional**: Senin–Kamis {$jadwal['senin_kamis']['buka']}–{$jadwal['senin_kamis']['tutup']} WITA; Jumat {$jadwal['jumat']['buka']}–{$jadwal['jumat']['tutup']} WITA\n" .
            "- **Diperbarui**: " . Carbon::now('Asia/Makassar')->toIso8601String();

        // Bagian Profil & Kepemimpinan
        $vision = $profil->vision ?? $profil->visi_misi ?? 'Mewujudkan Pelayanan yang Lebih Baik, Transparan, dan Terpercaya';
        $missionLines = collect($profil->misi)->map(fn ($m) => ($m['nomor'] ?? '-') . '. ' . ($m['uraian'] ?? ''))->implode("\n");
        if (empty($missionLines)) {
            $missionLines = "1. Meningkatkan kualitas dan kemudahan pelayanan administrasi bagi seluruh warga.\n" .
                "2. Mengembangkan integrasi sistem informasi digital berbasis Tanda Tangan Elektronik (TTE).\n" .
                "3. Memfasilitasi koordinasi pembangunan wilayah desa dan kelurahan yang merata.\n" .
                "4. Mewadahi aspirasi serta pengaduan masyarakat secara cepat, tanggap, dan solutif.";
        }

        $historyText = trim(strip_tags((string) ($profil->sejarah ?? '')));
        if ($historyText === '') {
            $historyText = 'Kecamatan Mallusetasi merupakan wilayah strategis di bagian utara Kabupaten Barru, Sulawesi Selatan, yang berbatasan langsung dengan Kota Parepare.';
        }

        $sections[] = "## 1. Profil Wilayah, Visi Misi & Kepemimpinan\n\n" .
            "- **Camat Mallusetasi**: {$profil->nama_camat}\n" .
            "- **Sekretaris Camat (Sekcam)**: " . ($profil->sekcam_name ?: '-') . "\n" .
            "- **Total Penduduk**: " . number_format($totalPop, 0, ',', '.') . " jiwa\n" .
            "- **Luas Wilayah**: " . number_format((float) $profil->luas_wilayah, 2, ',', '.') . " km²\n" .
            "- **Jumlah Kepala Keluarga**: " . number_format((int) $profil->total_kk, 0, ',', '.') . " KK\n\n" .
            "### Visi\n\n{$vision}\n\n{$profil->uraian_visi}\n\n" .
            "### Misi\n\n{$missionLines}\n\n" .
            "### Sejarah Wilayah\n\n{$historyText}";

        // Bagian Daftar Kelurahan & Desa
        $villageRows = $villages->map(function ($v) {
            $label = ($v->type === 'Kelurahan' ? 'Kelurahan ' : 'Desa ') . $v->name;
            $head = $v->head_name ?: '-';
            $pop = number_format((int) $v->population_count, 0, ',', '.');
            return "| {$label} | {$v->type} | {$head} | {$pop} jiwa |";
        })->implode("\n");

        if ($villageRows !== '') {
            $sections[] = "## 2. Pembagian Wilayah Administratif (Kelurahan & Desa)\n\n" .
                "| Wilayah | Status | Pimpinan | Jumlah Penduduk |\n" .
                "|---|---|---|---|\n" .
                $villageRows;
        }

        // Bagian Layanan Surat & Pengaduan
        $sections[] = "## 3. Layanan Publik Digital\n\n" .
            "### A. Pelayanan Persuratan Mandiri Online (" . route('services.index') . ")\n" .
            "- **Surat Rekomendasi Nikah**: Pengajuan surat rekomendasi administrasi pernikahan tingkat kecamatan.\n" .
            "- **Izin Penggunaan Fasilitas Umum**: Pengajuan peminjaman/izin pemanfaatan sarana umum kecamatan.\n" .
            "- **Pengesahan Tanda Tangan Elektronik (TTE)**: Dokumen resmi diterbitkan dalam format PDF dilengkapi QR Code verifikasi keabsahan digital.\n" .
            "- **Lacak Status Permohonan** (" . route('services.track') . "): Warga dapat memantau status `Menunggu`, `Diproses`, `Selesai/TTE Terbit`, atau `Ditolak` melalui kode pelacakan.\n\n" .
            "### B. Layanan Pengaduan & Aspirasi Masyarakat (" . route('complaints.index') . ")\n" .
            "Masyarakat dapat menyampaikan pengaduan infrastruktur, pelayanan administrasi, ketertiban, atau aspirasi pembangunan dan memperoleh Nomor Tiket (`ADU-YYYY-XXXX`) untuk memantau tindak lanjut.";

        // Bagian FAQ
        if ($faqs->isNotEmpty()) {
            $faqBlocks = $faqs->map(fn ($f) => "### {$f->pertanyaan}\n\n" . trim(strip_tags((string) $f->jawaban)))->implode("\n\n");
            $sections[] = "## 4. Pertanyaan yang Sering Diajukan (FAQ)\n\n{$faqBlocks}";
        }

        // Bagian Pariwisata
        if (!empty($destinations)) {
            $tourismBlocks = collect($destinations)->map(function ($w) {
                $desc = implode("\n\n", $w['deskripsi_paragraf'] ?? []);
                return "### {$w['nama']}\n\n" .
                    "- **Kategori**: " . ($w['kategori'] ?? '-') . "\n" .
                    "- **Lokasi**: " . ($w['lokasi'] ?? '-') . "\n" .
                    "- **Jam Operasional**: " . ($w['jam_operasional'] ?? '-') . "\n" .
                    "- **Tiket Masuk**: " . ($w['tiket_masuk'] ?? '-') . "\n" .
                    "- **Tautan**: " . route('tourism.show', ['slug' => $w['slug']]) . "\n\n" .
                    ($desc ?: ($w['ringkasan'] ?? ''));
            })->implode("\n\n");

            $sections[] = "## 5. Destinasi Pariwisata Unggulan\n\n{$tourismBlocks}";
        }

        // Bagian Berita Terpublikasi
        try {
            $posts = Post::where('is_published', true)
                ->latest('published_at')
                ->latest('created_at')
                ->take(25)
                ->get();

            if ($posts->isNotEmpty()) {
                $newsBlocks = $posts->map(function ($p) {
                    $date = $p->tanggal_terbit ? $p->tanggal_terbit->format('Y-m-d') : '-';
                    $body = trim(preg_replace("/\n{3,}/", "\n\n", strip_tags((string) $p->isi)));
                    return "### {$p->judul}\n\n" .
                        "- **Tanggal**: {$date}\n" .
                        "- **Kategori**: {$p->kategori}\n" .
                        "- **URL**: " . route('news.show', ['slug' => $p->slug]) . "\n\n" .
                        $body;
                })->implode("\n\n");

                $sections[] = "## 6. Berita & Kegiatan Kecamatan\n\n{$newsBlocks}";
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel belum tersedia
        }

        return implode("\n\n---\n\n", $sections) . "\n";
    }

    /**
     * Render versi Markdown terstruktur untuk halaman publik spesifik.
     */
    public function pageMarkdown(string $pageKey, ?string $slug = null): ?string
    {
        $profil = $this->getProfile();

        switch ($pageKey) {
            case 'home':
                $meta = $this->getStaticPageMeta('home');
                $jadwal = $profil->jadwal_pelayanan;
                $status = $profil->service_status;
                $posts = Post::where('is_published', true)->latest('published_at')->latest('created_at')->take(5)->get();

                $newsList = $posts->isNotEmpty()
                    ? $posts->map(fn ($p) => "- [{$p->judul}](" . route('seo.md.news.show', ['slug' => $p->slug]) . ") (" . ($p->tanggal_terbit?->format('d M Y') ?? '-') . ") — {$p->ringkasan}")->implode("\n")
                    : '- Belum ada berita terpublikasi.';

                $body = "# {$profil->nama_kantor}\n\n" .
                    "> {$profil->tagline_kantor}\n\n" .
                    "## Informasi Utama Kantor\n\n" .
                    "- **Wilayah Administratif**: {$profil->wilayah_administratif}\n" .
                    "- **Alamat Kantor**: {$profil->alamat_kantor}\n" .
                    "- **Telepon**: {$profil->telepon_kantor}\n" .
                    "- **Email**: {$profil->email_kantor}\n" .
                    "- **Status Loket Saat Ini**: {$status['status_label']} ({$status['status_detail']})\n" .
                    "- **Jam Pelayanan**: Senin–Kamis {$jadwal['senin_kamis']['buka']}–{$jadwal['senin_kamis']['tutup']} WITA; Jumat {$jadwal['jumat']['buka']}–{$jadwal['jumat']['tutup']} WITA\n\n" .
                    "## Layanan Unggulan\n\n" .
                    "- [Pelayanan Surat Mandiri Online](" . route('seo.md.services.index') . "): Pengajuan Rekomendasi Nikah dan Izin Fasilitas Umum dengan TTE sah.\n" .
                    "- [Lacak Status Permohonan Surat](" . route('seo.md.services.track') . "): Pantau status pengajuan surat dengan kode tracking.\n" .
                    "- [Pengaduan & Aspirasi Masyarakat](" . route('seo.md.complaints.index') . "): Sampaikan laporan dan aspirasi warga.\n" .
                    "- [Profil & Statistik Wilayah](" . route('seo.md.profile') . "): Informasi demografi, sejarah, visi misi, dan 8 desa/kelurahan.\n" .
                    "- [Pariwisata Mallusetasi](" . route('seo.md.tourism.index') . "): Katalog objek wisata pesisir dan alam.\n\n" .
                    "## Berita & Kegiatan Terbaru\n\n{$newsList}";

                return $this->wrapMarkdownWithFrontmatter($meta, $body);

            case 'profile':
                $meta = $this->getStaticPageMeta('profile');
                $villages = $this->getVillagesCollection();
                $totalPop = (int) $villages->sum('population_count');
                if ($totalPop <= 0) {
                    $totalPop = (int) $profil->total_penduduk;
                }

                $villageLines = $villages->map(function ($v) {
                    $label = ($v->type === 'Kelurahan' ? 'Kelurahan ' : 'Desa ') . $v->name;
                    return "| {$label} | {$v->type} | " . ($v->head_name ?: '-') . " | " . number_format((int) $v->population_count, 0, ',', '.') . " jiwa |";
                })->implode("\n");

                $missionLines = collect($profil->misi)->map(fn ($m) => ($m['nomor'] ?? '-') . '. ' . ($m['uraian'] ?? ''))->implode("\n");
                $faqs = $this->getActiveFaqs();
                $faqText = $faqs->isNotEmpty()
                    ? "\n\n## Pertanyaan yang Sering Diajukan (FAQ)\n\n" . $faqs->map(fn ($f) => "### {$f->pertanyaan}\n\n" . trim(strip_tags((string) $f->jawaban)))->implode("\n\n")
                    : '';

                $history = trim(strip_tags((string) ($profil->sejarah ?? '')));

                $body = "# Profil Kecamatan Mallusetasi\n\n" .
                    "## Pimpinan Wilayah\n\n" .
                    "- **Camat Mallusetasi**: {$profil->nama_camat}\n" .
                    "- **Sekretaris Camat**: " . ($profil->sekcam_name ?: '-') . "\n\n" .
                    "## Visi & Misi\n\n" .
                    "**Visi**: " . ($profil->vision ?? $profil->visi_misi ?? 'Mewujudkan Pelayanan yang Lebih Baik, Transparan, dan Terpercaya') . "\n\n" .
                    "{$profil->uraian_visi}\n\n" .
                    ($missionLines ? "**Misi**:\n\n{$missionLines}\n\n" : '') .
                    ($history ? "## Sejarah Wilayah\n\n{$history}\n\n" : '') .
                    "## Statistik Demografi & Wilayah\n\n" .
                    "- **Total Penduduk**: " . number_format($totalPop, 0, ',', '.') . " jiwa\n" .
                    "- **Penduduk Laki-laki**: " . number_format((int) $profil->jumlah_laki_laki, 0, ',', '.') . " jiwa\n" .
                    "- **Penduduk Perempuan**: " . number_format((int) $profil->jumlah_perempuan, 0, ',', '.') . " jiwa\n" .
                    "- **Jumlah Kepala Keluarga**: " . number_format((int) $profil->total_kk, 0, ',', '.') . " KK\n" .
                    "- **Luas Wilayah**: " . number_format((float) $profil->luas_wilayah, 2, ',', '.') . " km²\n\n" .
                    "## Daftar Kelurahan & Desa\n\n" .
                    "| Nama Wilayah | Status | Pimpinan | Jumlah Penduduk |\n|---|---|---|---|\n{$villageLines}" .
                    $faqText;

                return $this->wrapMarkdownWithFrontmatter($meta, $body);

            case 'news.index':
                $meta = $this->getStaticPageMeta('news.index');
                $posts = Post::where('is_published', true)->latest('published_at')->latest('created_at')->take(30)->get();
                $items = $posts->map(function ($p) {
                    $date = $p->tanggal_terbit ? $p->tanggal_terbit->format('Y-m-d') : '-';
                    return "### [{$p->judul}](" . route('seo.md.news.show', ['slug' => $p->slug]) . ")\n\n" .
                        "- **Kategori**: {$p->kategori} | **Tanggal**: {$date}\n" .
                        "- **URL HTML**: " . route('news.show', ['slug' => $p->slug]) . "\n\n" .
                        "{$p->ringkasan}";
                })->implode("\n\n");

                $body = "# Berita & Kegiatan Kecamatan Mallusetasi\n\n" .
                    "Daftar liputan kegiatan, pengumuman, dan informasi publik terbaru di lingkungan Kecamatan Mallusetasi.\n\n" .
                    ($items ?: '_Belum ada berita yang dipublikasikan._');

                return $this->wrapMarkdownWithFrontmatter($meta, $body);

            case 'news.show':
                $post = Post::where('slug', $slug)->first();
                if (!$post && is_numeric($slug)) {
                    $post = Post::find($slug);
                }
                if (!$post) {
                    return null;
                }

                $meta = [
                    'title' => $post->judul . ' - Berita Kecamatan Mallusetasi',
                    'description' => Str::limit(preg_replace('/\s+/', ' ', strip_tags($post->ringkasan ?: $post->isi)), 160),
                    'keywords' => implode(', ', array_filter([
                        $post->judul,
                        $post->kategori,
                        'Berita Kecamatan Mallusetasi',
                        'Kabupaten Barru',
                        $post->lokasi_kegiatan,
                    ])),
                    'url' => route('news.show', ['slug' => $post->slug]),
                    'markdown_url' => route('seo.md.news.show', ['slug' => $post->slug]),
                ];

                $date = $post->tanggal_terbit ? $post->tanggal_terbit->format('d F Y') : '-';
                $contentText = trim(preg_replace("/\n{3,}/", "\n\n", strip_tags((string) $post->isi)));
                $body = "# {$post->judul}\n\n" .
                    "- **Kategori**: {$post->kategori}\n" .
                    "- **Tanggal Terbit**: {$date}\n" .
                    "- **Penulis**: {$post->author_name}\n" .
                    ($post->lokasi_kegiatan ? "- **Lokasi Kegiatan**: {$post->lokasi_kegiatan}\n" : '') .
                    ($post->penyelenggara ? "- **Penyelenggara**: {$post->penyelenggara}\n" : '') .
                    "\n{$contentText}";

                return $this->wrapMarkdownWithFrontmatter($meta, $body, $post->updated_at?->toIso8601String());

            case 'tourism.index':
                $meta = $this->getStaticPageMeta('tourism.index');
                $destinations = TourismService::getAll();
                $items = collect($destinations)->map(function ($w) {
                    return "### [{$w['nama']}](" . route('seo.md.tourism.show', ['slug' => $w['slug']]) . ")\n\n" .
                        "- **Kategori**: " . ($w['kategori'] ?? '-') . "\n" .
                        "- **Lokasi**: " . ($w['lokasi'] ?? '-') . "\n" .
                        "- **Jam Operasional**: " . ($w['jam_operasional'] ?? '-') . "\n" .
                        "- **Tiket Masuk**: " . ($w['tiket_masuk'] ?? '-') . "\n\n" .
                        ($w['ringkasan'] ?? '');
                })->implode("\n\n");

                $body = "# Pariwisata & Destinasi Wisata Unggulan Kecamatan Mallusetasi\n\n" .
                    "Katalog objek wisata pantai, pulau tropis, dan destinasi alam di Kecamatan Mallusetasi, Kabupaten Barru.\n\n" .
                    $items;

                return $this->wrapMarkdownWithFrontmatter($meta, $body);

            case 'tourism.show':
                $wisata = TourismService::getBySlug((string) $slug);
                if (!$wisata) {
                    return null;
                }

                $meta = [
                    'title' => $wisata['nama'] . ' - Pariwisata Kecamatan Mallusetasi',
                    'description' => Str::limit($wisata['ringkasan'] ?? ($wisata['tagline'] ?? ''), 160),
                    'keywords' => implode(', ', array_filter([
                        $wisata['nama'],
                        $wisata['kategori'] ?? null,
                        $wisata['desa'] ?? null,
                        'Pariwisata Mallusetasi',
                        'Wisata Kabupaten Barru',
                    ])),
                    'url' => route('tourism.show', ['slug' => $wisata['slug']]),
                    'markdown_url' => route('seo.md.tourism.show', ['slug' => $wisata['slug']]),
                ];

                $paragraphs = implode("\n\n", $wisata['deskripsi_paragraf'] ?? []);
                $dayaTarik = collect($wisata['daya_tarik'] ?? [])->map(fn ($i) => "- {$i}")->implode("\n");
                $fasilitas = collect($wisata['fasilitas'] ?? [])->map(fn ($i) => "- {$i}")->implode("\n");
                $tips = collect($wisata['tips_berkunjung'] ?? [])->map(fn ($i) => "- {$i}")->implode("\n");

                $body = "# {$wisata['nama']}\n\n" .
                    "> " . ($wisata['tagline'] ?? '') . "\n\n" .
                    "- **Kategori**: " . ($wisata['kategori'] ?? '-') . "\n" .
                    "- **Wilayah**: " . ($wisata['desa'] ?? '-') . "\n" .
                    "- **Lokasi**: " . ($wisata['lokasi'] ?? '-') . "\n" .
                    "- **Koordinat**: " . ($wisata['latitude'] ?? '-') . ", " . ($wisata['longitude'] ?? '-') . "\n" .
                    "- **Jam Operasional**: " . ($wisata['jam_operasional'] ?? '-') . "\n" .
                    "- **Tiket Masuk**: " . ($wisata['tiket_masuk'] ?? '-') . "\n\n" .
                    "## Deskripsi\n\n{$paragraphs}" .
                    ($dayaTarik ? "\n\n## Daya Tarik Utama\n\n{$dayaTarik}" : '') .
                    ($fasilitas ? "\n\n## Fasilitas Tersedia\n\n{$fasilitas}" : '') .
                    ($tips ? "\n\n## Tips Berkunjung\n\n{$tips}" : '');

                return $this->wrapMarkdownWithFrontmatter($meta, $body);

            case 'services.index':
                $meta = $this->getStaticPageMeta('services.index');
                $body = "# Pelayanan Surat Mandiri Online Kecamatan Mallusetasi\n\n" .
                    "Warga Kecamatan Mallusetasi dapat mengajukan permohonan surat resmi secara daring melalui portal ini.\n\n" .
                    "## Jenis Layanan Tersedia\n\n" .
                    "1. **Surat Rekomendasi Nikah**: Pengantar administrasi pernikahan tingkat kecamatan dengan pengesahan Tanda Tangan Elektronik (TTE).\n" .
                    "2. **Izin Penggunaan Fasilitas Umum**: Pengajuan peminjaman/penggunaan gedung pertemuan, lapangan, atau fasilitas umum kecamatan.\n\n" .
                    "## Persyaratan Umum\n\n" .
                    "- Warga wajib memiliki akun terverifikasi dan profil kependudukan lengkap (NIK, alamat, desa/kelurahan, dan nomor WhatsApp aktif).\n" .
                    "- Dokumen selesai akan dilengkapi Tanda Tangan Elektronik (TTE) dan QR Code validasi resmi.\n\n" .
                    "## Tautan Terkait\n\n" .
                    "- [Lacak Status Permohonan Surat](" . route('seo.md.services.track') . ")";

                return $this->wrapMarkdownWithFrontmatter($meta, $body);

            case 'services.track':
                $meta = $this->getStaticPageMeta('services.track');
                $body = "# Lacak Status Permohonan Surat\n\n" .
                    "Gunakan halaman pelacakan surat (" . route('services.track') . ") untuk memeriksa progres pengajuan Anda dengan memasukkan Kode Pelacakan.\n\n" .
                    "## Tahapan Status Permohonan\n\n" .
                    "- **Menunggu Verifikasi**: Permohonan telah diterima sistem dan menunggu pemeriksaan petugas.\n" .
                    "- **Diproses**: Berkas sedang ditinjau dan diproses oleh bagian pelayanan kecamatan.\n" .
                    "- **Selesai / TTE Terbit**: Surat telah disetujui dan disahkan secara elektronik, siap diunduh dalam format PDF.\n" .
                    "- **Ditolak**: Permohonan memerlukan perbaikan data sesuai catatan petugas.";

                return $this->wrapMarkdownWithFrontmatter($meta, $body);

            case 'complaints.index':
                $meta = $this->getStaticPageMeta('complaints.index');
                $body = "# Layanan Pengaduan & Aspirasi Masyarakat Kecamatan Mallusetasi\n\n" .
                    "Masyarakat dapat menyampaikan pengaduan layanan publik, kerusakan fasilitas, ketertiban umum, atau aspirasi pembangunan melalui formulir resmi di " . route('complaints.index') . ".\n\n" .
                    "## Mekanisme Pelaporan\n\n" .
                    "1. Isi identitas pelapor, pilih desa/kelurahan lokasi kejadian, kategori aduan, dan uraian laporan.\n" .
                    "2. Unggah foto/dokumen bukti pendukung (wajib untuk kategori tertentu).\n" .
                    "3. Sistem menerbitkan Nomor Tiket (`ADU-YYYY-XXXX`) untuk memantau status penindakan laporan.";

                return $this->wrapMarkdownWithFrontmatter($meta, $body);
        }

        return null;
    }

    /**
     * Schema.org JSON-LD global (GovernmentOrganization + WebSite).
     */
    public function globalSchemas(?Profile $profile = null): array
    {
        $profil = $profile ?? $this->getProfile();
        $jadwal = $profil->jadwal_pelayanan;
        $baseUrl = url('/');

        $organization = [
            '@context' => 'https://schema.org',
            '@type' => 'GovernmentOrganization',
            '@id' => $baseUrl . '/#organization',
            'name' => $profil->nama_kantor ?: 'Kantor Kecamatan Mallusetasi',
            'alternateName' => 'Kecamatan Mallusetasi Kabupaten Barru',
            'url' => $baseUrl,
            'logo' => asset('images/logo-barru.png'),
            'image' => asset('images/hero/kantor-camat.jpg'),
            'description' => 'Pemerintah Kecamatan Mallusetasi, Kabupaten Barru, Provinsi Sulawesi Selatan — Pusat pelayanan administrasi kependudukan, persuratan TTE, pengaduan masyarakat, dan informasi wilayah.',
            'telephone' => $profil->telepon_kantor,
            'email' => $profil->email_kantor,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $profil->alamat_kantor,
                'addressLocality' => 'Mallusetasi',
                'addressRegion' => 'Kabupaten Barru, Sulawesi Selatan',
                'postalCode' => '90753',
                'addressCountry' => 'ID',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => -4.1834,
                'longitude' => 119.6272,
            ],
            'areaServed' => [
                '@type' => 'AdministrativeArea',
                'name' => $profil->wilayah_administratif,
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                    'opens' => $jadwal['senin_kamis']['buka'] ?? '08:00',
                    'closes' => $jadwal['senin_kamis']['tutup'] ?? '16:00',
                ],
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Friday'],
                    'opens' => $jadwal['jumat']['buka'] ?? '08:00',
                    'closes' => $jadwal['jumat']['tutup'] ?? '15:30',
                ],
            ],
        ];

        $website = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $baseUrl . '/#website',
            'url' => $baseUrl,
            'name' => $profil->nama_kantor ?: 'Portal Resmi Kecamatan Mallusetasi',
            'inLanguage' => 'id-ID',
            'publisher' => [
                '@id' => $baseUrl . '/#organization',
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('news.index') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];

        return [$organization, $website];
    }

    /**
     * Schema.org BreadcrumbList helper.
     */
    public function breadcrumbSchema(array $items): array
    {
        $listItems = [];
        foreach (array_values($items) as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];
            if (!empty($item['url'])) {
                $entry['item'] = $item['url'];
            }
            $listItems[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems,
        ];
    }

    /**
     * Encode array Schema.org menjadi JSON-LD aman untuk disisipkan di HTML.
     */
    public static function encodeJsonLd(array $schema): string
    {
        return json_encode(
            $schema,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
        ) ?: '{}';
    }

    private function wrapMarkdownWithFrontmatter(array $meta, string $body, ?string $updatedAt = null): string
    {
        $updated = $updatedAt ?: Carbon::now('Asia/Makassar')->toIso8601String();
        $frontmatter = implode("\n", [
            '---',
            'title: "' . $this->yamlEscape($meta['title']) . '"',
            'description: "' . $this->yamlEscape($meta['description']) . '"',
            'keywords: "' . $this->yamlEscape($meta['keywords']) . '"',
            'canonical: "' . $this->yamlEscape($meta['url']) . '"',
            'markdown_url: "' . $this->yamlEscape($meta['markdown_url']) . '"',
            'updated_at: "' . $updated . '"',
            '---',
        ]);

        return $frontmatter . "\n\n" . trim($body) . "\n";
    }

    private function yamlEscape(string $value): string
    {
        return str_replace(['\\', '"', "\r", "\n"], ['\\\\', '\\"', ' ', ' '], trim($value));
    }

    private function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function getVillagesCollection()
    {
        try {
            return Village::orderByRaw("CASE WHEN type = 'Kelurahan' THEN 1 ELSE 2 END")
                ->orderByDesc('population_count')
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    private function getActiveFaqs()
    {
        try {
            return Faq::where('is_aktif', true)->orderBy('urutan')->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
