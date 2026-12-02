<?php

namespace App\Http\Middleware;

use App\Services\SeoContentService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ServeMarkdownWhenRequested
{
    public function __construct(private readonly SeoContentService $seo)
    {
    }

    /**
     * Sajikan versi Markdown halaman secara otomatis jika klien mengirim header Accept: text/markdown.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->isMethod('GET') || !$this->prefersMarkdown($request)) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        $slug = $request->route('slug');

        $supportedRoutes = [
            'home',
            'profile',
            'news.index',
            'news.show',
            'tourism.index',
            'tourism.show',
            'services.index',
            'services.track',
            'complaints.index',
        ];

        if ($routeName && in_array($routeName, $supportedRoutes, true)) {
            $markdown = $this->seo->pageMarkdown($routeName, is_string($slug) ? $slug : null);
            if ($markdown !== null) {
                return response($markdown, 200, [
                    'Content-Type' => 'text/markdown; charset=UTF-8',
                    'Vary' => 'Accept',
                ]);
            }
        }

        return $next($request);
    }

    private function prefersMarkdown(Request $request): bool
    {
        $acceptHeader = strtolower((string) $request->header('Accept', ''));
        if (!str_contains($acceptHeader, 'text/markdown') && !str_contains($acceptHeader, 'text/x-markdown')) {
            return false;
        }

        $acceptable = $request->getAcceptableContentTypes();
        foreach ($acceptable as $type) {
            $type = strtolower($type);
            if ($type === 'text/markdown' || $type === 'text/x-markdown') {
                return true;
            }
            if ($type === 'text/html' || $type === 'application/xhtml+xml') {
                return false;
            }
        }

        return false;
    }
}
