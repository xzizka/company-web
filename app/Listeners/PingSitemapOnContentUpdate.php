<?php

namespace App\Listeners;

use App\Events\BlogArticlePublished;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PingSitemapOnContentUpdate
{
    public function handle(BlogArticlePublished $event): void
    {
        $sitemapUrl = config('seo.site_url', 'https://nexuscore.io') . '/sitemap.xml';

        if (config('integrations.google_search_console.enabled', true)) {
            try {
                Http::timeout(5)->get(
                    'https://www.google.com/ping',
                    ['sitemap' => $sitemapUrl]
                );
                Log::info('Google sitemap ping sent', ['url' => $sitemapUrl]);
            } catch (\Exception $e) {
                Log::warning('Google sitemap ping failed', ['error' => $e->getMessage()]);
            }
        }

        if (config('integrations.bing_webmaster.enabled', true)) {
            try {
                Http::timeout(5)->get(
                    'https://www.bing.com/indexnow',
                    ['url' => $sitemapUrl]
                );
                Log::info('Bing sitemap ping sent', ['url' => $sitemapUrl]);
            } catch (\Exception $e) {
                Log::warning('Bing sitemap ping failed', ['error' => $e->getMessage()]);
            }
        }
    }
}
