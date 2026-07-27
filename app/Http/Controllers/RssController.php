<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;

class RssController extends Controller
{
    public function index()
    {
        $articles = BlogArticle::published()->with(['category', 'author'])->latest('published_at')->limit(20)->get();
        $siteUrl = config('seo.site_url', 'https://nexuscore.io');

        $rss = '<?xml version="1.0" encoding="UTF-8"?>';
        $rss .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">';
        $rss .= '<channel>';
        $rss .= '<title>NexusCore Technologies Blog</title>';
        $rss .= '<link>' . e($siteUrl) . '</link>';
        $rss .= '<description>Insights and analysis from NexusCore Technologies on cloud infrastructure, AI, and enterprise technology.</description>';
        $rss .= '<language>en-us</language>';
        $rss .= '<lastBuildDate>' . $articles->first()?->updated_at->toRfc2822String() ?? now()->toRfc2822String() . '</lastBuildDate>';
        $rss .= '<atom:link href="' . e(route('rss')) . '" rel="self" type="application/rss+xml"/>';

        foreach ($articles as $article) {
            $rss .= '<item>';
            $rss .= '<title>' . e($article->title) . '</title>';
            $rss .= '<link>' . e(route('blog.show', $article->slug)) . '</link>';
            $rss .= '<guid isPermaLink="true">' . e(route('blog.show', $article->slug)) . '</guid>';
            $rss .= '<pubDate>' . $article->published_at->toRfc2822String() . '</pubDate>';
            $rss .= '<description>' . e($article->excerpt ?? strip_tags(Str::limit($article->content, 300))) . '</description>';
            if ($article->category) {
                $rss .= '<category>' . e($article->category->name) . '</category>';
            }
            if ($article->author) {
                $rss .= '<author>' . e($article->author->email ?? $article->author->name) . '</author>';
            }
            $rss .= '</item>';
        }

        $rss .= '</channel>';
        $rss .= '</rss>';

        return response($rss, 200)
            ->header('Content-Type', 'application/rss+xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
