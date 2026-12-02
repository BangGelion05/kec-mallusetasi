<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndMarkdownTest extends TestCase
{
    use RefreshDatabase;

    private Post $publishedPost;

    protected function setUp(): void
    {
        parent::setUp();

        Profile::create([
            'office_name' => 'Kantor Kecamatan Mallusetasi',
            'office_tagline' => 'Melayani dengan Sepenuh Hati',
            'administrative_area' => 'Kecamatan Mallusetasi, Kabupaten Barru',
            'office_address' => 'Jl. Poros Palanro, Kec. Mallusetasi, Kab. Barru',
            'office_phone' => '(0421) 91234',
            'office_email' => 'info@mallusetasi.go.id',
            'history' => 'Sejarah panjang wilayah Kecamatan Mallusetasi.',
            'vision' => 'Mallusetasi Maju dan Melayani',
            'mission' => "1. Pelayanan cepat\n2. Transparan",
            'total_population' => 28485,
            'male_population' => 14123,
            'female_population' => 14362,
            'total_families' => 9732,
            'area_size' => 216.35,
            'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
            'camat_nip' => '19720512 199803 1 005',
            'sekcam_name' => 'Drs. Muhammad Rizal',
        ]);

        Village::create([
            'code' => '7311051001',
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 4500,
            'head_name' => 'Lurah Palanro',
        ]);

        Faq::create([
            'pertanyaan' => 'Bagaimana cara mengurus surat online?',
            'jawaban' => 'Masuk ke menu Pelayanan Surat lalu isi formulir.',
            'kategori' => 'Pelayanan',
            'urutan' => 1,
            'is_aktif' => true,
        ]);

        $author = User::create([
            'name' => 'Admin Mallusetasi',
            'nama' => 'Admin Mallusetasi',
            'email' => 'admin.seo@mallusetasi.go.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->publishedPost = Post::create([
            'title' => 'Musrenbang Kecamatan Mallusetasi 2026',
            'slug' => 'musrenbang-kecamatan-mallusetasi-2026',
            'category' => 'Pemerintahan',
            'ringkasan' => 'Pembahasan prioritas pembangunan desa dan kelurahan.',
            'content' => '<p>Kegiatan Musrenbang resmi dibuka oleh Camat Mallusetasi.</p>',
            'lokasi_kegiatan' => 'Aula Kantor Camat Mallusetasi',
            'is_published' => true,
            'author_id' => $author->id_user,
            'published_at' => now(),
        ]);
    }

    public function test_robots_txt_endpoint_is_accessible_and_configured(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));
        $response->assertSee('User-agent: *', false);
        $response->assertSee('Allow: /', false);
        $response->assertSee('Allow: /*.md$', false);
        $response->assertSee('Disallow: /admin/', false);
        $response->assertSee('Disallow: /akun/', false);
        $response->assertSee('Sitemap: ' . url('/sitemap.xml'), false);
    }

    public function test_sitemap_xml_contains_static_dynamic_news_and_tourism_urls(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'sitemap.xml harus berupa XML yang valid.');

        $content = $response->getContent();
        $this->assertStringContainsString(route('home'), $content);
        $this->assertStringContainsString(route('profile'), $content);
        $this->assertStringContainsString(route('news.show', ['slug' => $this->publishedPost->slug]), $content);
        $this->assertStringContainsString(route('tourism.show', ['slug' => 'pulau-dutungan']), $content);
        $this->assertStringContainsString('type="text/markdown"', $content);
    }

    public function test_llms_txt_and_llms_full_txt_contain_structured_information(): void
    {
        $llmsResponse = $this->get('/llms.txt');
        $llmsResponse->assertStatus(200);
        $this->assertStringContainsString('text/plain', (string) $llmsResponse->headers->get('Content-Type'));
        $llmsResponse->assertSee('Kantor Kecamatan Mallusetasi', false);
        $llmsResponse->assertSee(route('seo.md.profile'), false);
        $llmsResponse->assertSee($this->publishedPost->judul, false);
        $llmsResponse->assertSee(url('/llms-full.txt'), false);

        $fullResponse = $this->get('/llms-full.txt');
        $fullResponse->assertStatus(200);
        $this->assertStringContainsString('text/plain', (string) $fullResponse->headers->get('Content-Type'));
        $fullResponse->assertSee('Kelurahan Palanro', false);
        $fullResponse->assertSee('Bagaimana cara mengurus surat online?', false);
        $fullResponse->assertSee('Pulau Dutungan', false);
        $fullResponse->assertSee('Kegiatan Musrenbang resmi dibuka oleh Camat Mallusetasi.', false);
    }

    public function test_markdown_page_routes_return_valid_markdown_with_frontmatter(): void
    {
        $routes = [
            '/index.md' => 'Kantor Kecamatan Mallusetasi',
            '/profil.md' => 'Kelurahan Palanro',
            '/berita.md' => $this->publishedPost->judul,
            '/berita/' . $this->publishedPost->slug . '.md' => 'Kegiatan Musrenbang resmi dibuka oleh Camat Mallusetasi.',
            '/pariwisata.md' => 'Pulau Dutungan',
            '/pariwisata/pulau-dutungan.md' => 'Pulau Dutungan',
            '/layanan.md' => 'Surat Rekomendasi Nikah',
            '/layanan/lacak.md' => 'Lacak Status Permohonan Surat',
            '/pengaduan.md' => 'Nomor Tiket',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $this->assertStringContainsString('text/markdown', (string) $response->headers->get('Content-Type'));
            $response->assertSee('title:', false);
            $response->assertSee('description:', false);
            $response->assertSee('keywords:', false);
            $response->assertSee($expectedText, false);
        }

        $this->get('/berita/slug-tidak-ada.md')->assertStatus(404);
        $this->get('/pariwisata/wisata-tidak-ada.md')->assertStatus(404);
    }

    public function test_accept_text_markdown_content_negotiation_works_on_public_pages(): void
    {
        $mdResponse = $this->withHeaders([
            'Accept' => 'text/markdown',
        ])->get('/profil');

        $mdResponse->assertStatus(200);
        $this->assertStringContainsString('text/markdown', (string) $mdResponse->headers->get('Content-Type'));
        $mdResponse->assertSee('# Profil Kecamatan Mallusetasi', false);

        $htmlResponse = $this->withHeaders([
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
        ])->get('/profil');

        $htmlResponse->assertStatus(200);
        $this->assertStringContainsString('text/html', (string) $htmlResponse->headers->get('Content-Type'));
    }

    public function test_public_html_pages_include_custom_meta_tags_and_valid_json_ld(): void
    {
        $dutungan = \App\Services\TourismService::getBySlug('pulau-dutungan');
        $dutunganDesc = \Illuminate\Support\Str::limit($dutungan['ringkasan'] ?? ($dutungan['tagline'] ?? ''), 100, '');
        $dutunganName = $dutungan['nama'] ?? 'Pulau Dutungan';

        $pages = [
            '/' => [
                'description' => 'Portal resmi Pemerintah Kecamatan Mallusetasi',
                'keywords' => 'Kecamatan Mallusetasi',
                'markdown' => route('seo.md.home'),
                'schemaType' => 'GovernmentOrganization',
            ],
            '/profil' => [
                'description' => 'Profil resmi Kecamatan Mallusetasi',
                'keywords' => 'Demografi Mallusetasi',
                'markdown' => route('seo.md.profile'),
                'schemaType' => 'FAQPage',
            ],
            '/berita' => [
                'description' => 'Kumpulan berita terbaru',
                'keywords' => 'Berita Kecamatan Mallusetasi',
                'markdown' => route('seo.md.news.index'),
                'schemaType' => 'CollectionPage',
            ],
            '/berita/' . $this->publishedPost->slug => [
                'description' => 'Pembahasan prioritas pembangunan desa dan kelurahan.',
                'keywords' => 'Musrenbang Kecamatan Mallusetasi 2026',
                'markdown' => route('seo.md.news.show', ['slug' => $this->publishedPost->slug]),
                'schemaType' => 'NewsArticle',
            ],
            '/pariwisata' => [
                'description' => 'Jelajahi katalog destinasi wisata unggulan',
                'keywords' => 'Pulau Dutungan',
                'markdown' => route('seo.md.tourism.index'),
                'schemaType' => 'CollectionPage',
            ],
            '/pariwisata/pulau-dutungan' => [
                'description' => $dutunganDesc,
                'keywords' => $dutunganName,
                'markdown' => route('seo.md.tourism.show', ['slug' => 'pulau-dutungan']),
                'schemaType' => 'TouristAttraction',
            ],
            '/layanan' => [
                'description' => 'Layanan pengajuan surat keterangan mandiri',
                'keywords' => 'Rekomendasi Nikah Kecamatan',
                'markdown' => route('seo.md.services.index'),
                'schemaType' => 'GovernmentService',
            ],
            '/layanan/lacak' => [
                'description' => 'Pantau status verifikasi dan progres pengajuan surat',
                'keywords' => 'Lacak Surat Mallusetasi',
                'markdown' => route('seo.md.services.track'),
                'schemaType' => 'BreadcrumbList',
            ],
            '/pengaduan' => [
                'description' => 'Kanal resmi pengaduan masyarakat',
                'keywords' => 'Pengaduan Masyarakat Mallusetasi',
                'markdown' => route('seo.md.complaints.index'),
                'schemaType' => 'GovernmentService',
            ],
        ];

        foreach ($pages as $uri => $expected) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $html = $response->getContent();

            $this->assertStringContainsString('<meta name="description"', $html);
            $this->assertStringContainsString($expected['description'], $html);
            $this->assertStringContainsString('<meta name="keywords"', $html);
            $this->assertStringContainsString($expected['keywords'], $html);
            $this->assertStringContainsString('<link rel="canonical"', $html);
            $this->assertStringContainsString($expected['markdown'], $html);
            $this->assertStringContainsString('<script type="application/ld+json">', $html);

            preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
            $this->assertNotEmpty($matches[1], "Halaman {$uri} harus memiliki blok JSON-LD.");

            $foundExpectedType = false;
            foreach ($matches[1] as $jsonRaw) {
                $decoded = json_decode($jsonRaw, true);
                $this->assertIsArray($decoded, "JSON-LD pada {$uri} harus berupa JSON yang valid.");
                if (($decoded['@type'] ?? null) === $expected['schemaType']) {
                    $foundExpectedType = true;
                }
            }
            $this->assertTrue($foundExpectedType, "Schema.org @type={$expected['schemaType']} harus ditemukan pada {$uri}.");
        }
    }
}
