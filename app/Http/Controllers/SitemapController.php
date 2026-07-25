<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use App\Models\Service;
use App\Models\Product;
use App\Models\CaseStudy;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        $staticPages = [
            ['url' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['url' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => route('services.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => route('products.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => route('pricing.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => route('case-studies.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => route('blog.index'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['url' => route('careers.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => route('faq.index'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['url' => route('contact.index'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        foreach ($staticPages as $page) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . e($page['url']) . '</loc>';
            $sitemap .= '<changefreq>' . $page['changefreq'] . '</changefreq>';
            $sitemap .= '<priority>' . $page['priority'] . '</priority>';
            $sitemap .= '</url>';
        }

        BlogArticle::published()->latest('published_at')->each(function ($article) use (&$sitemap) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . e(route('blog.show', $article->slug)) . '</loc>';
            $sitemap .= '<lastmod>' . $article->updated_at->toIso8601String() . '</lastmod>';
            $sitemap .= '<changefreq>monthly</changefreq>';
            $sitemap .= '<priority>0.6</priority>';
            $sitemap .= '</url>';
        });

        Service::active()->each(function ($service) use (&$sitemap) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . e(route('services.show', $service->slug)) . '</loc>';
            $sitemap .= '<changefreq>monthly</changefreq>';
            $sitemap .= '<priority>0.7</priority>';
            $sitemap .= '</url>';
        });

        Product::active()->each(function ($product) use (&$sitemap) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . e(route('products.show', $product->slug)) . '</loc>';
            $sitemap .= '<changefreq>monthly</changefreq>';
            $sitemap .= '<priority>0.7</priority>';
            $sitemap .= '</url>';
        });

        CaseStudy::published()->each(function ($caseStudy) use (&$sitemap) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . e(route('case-studies.show', $caseStudy->slug)) . '</loc>';
            $sitemap .= '<changefreq>monthly</changefreq>';
            $sitemap .= '<priority>0.6</priority>';
            $sitemap .= '</url>';
        });

        $sitemap .= '</urlset>';

        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
