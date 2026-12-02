<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SeoContentService;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function __construct(private readonly SeoContentService $seo)
    {
    }

    public function robots(): Response
    {
        return response($this->seo->robotsTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function sitemap(): Response
    {
        return response($this->seo->sitemapXml(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function llms(): Response
    {
        return response($this->seo->llmsTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function llmsFull(): Response
    {
        return response($this->seo->llmsFullTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function markdownHome(): Response
    {
        return $this->markdownResponse('home');
    }

    public function markdownProfile(): Response
    {
        return $this->markdownResponse('profile');
    }

    public function markdownNewsIndex(): Response
    {
        return $this->markdownResponse('news.index');
    }

    public function markdownNewsShow(string $slug): Response
    {
        return $this->markdownResponse('news.show', $slug);
    }

    public function markdownTourismIndex(): Response
    {
        return $this->markdownResponse('tourism.index');
    }

    public function markdownTourismShow(string $slug): Response
    {
        return $this->markdownResponse('tourism.show', $slug);
    }

    public function markdownServices(): Response
    {
        return $this->markdownResponse('services.index');
    }

    public function markdownTrack(): Response
    {
        return $this->markdownResponse('services.track');
    }

    public function markdownComplaints(): Response
    {
        return $this->markdownResponse('complaints.index');
    }

    private function markdownResponse(string $pageKey, ?string $slug = null): Response
    {
        $markdown = $this->seo->pageMarkdown($pageKey, $slug);

        if ($markdown === null) {
            abort(404, 'Halaman versi Markdown tidak ditemukan.');
        }

        return response($markdown, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Vary' => 'Accept',
        ]);
    }
}
