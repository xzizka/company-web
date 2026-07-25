<?php

namespace App\Services;

use Illuminate\Support\Facades\View;

class SeoService
{
    public static function meta(string $title, string $description, string $keywords = ''): string
    {
        $metaTitle = $title
            ? $title . ' | ' . config('seo.site_name', 'NexusCore Technologies')
            : config('seo.default_title', 'NexusCore Technologies');

        $lines = [];
        $lines[] = '<title>' . e($metaTitle) . '</title>';
        $lines[] = '<meta name="description" content="' . e($description) . '">';

        if ($keywords) {
            $lines[] = '<meta name="keywords" content="' . e($keywords) . '">';
        }

        return implode("\n", $lines);
    }

    public static function openGraph(
        string $title,
        string $description,
        string $url,
        ?string $image = null
    ): string {
        $siteName = config('seo.site_name', 'NexusCore Technologies');
        $fullTitle = $title
            ? $title . ' | ' . $siteName
            : $siteName;

        $imageUrl = $image
            ? $image
            : config('seo.default_image', '/images/og-default.png');

        $lines = [];
        $lines[] = '<meta property="og:type" content="website">';
        $lines[] = '<meta property="og:title" content="' . e($fullTitle) . '">';
        $lines[] = '<meta property="og:description" content="' . e($description) . '">';
        $lines[] = '<meta property="og:url" content="' . e($url) . '">';
        $lines[] = '<meta property="og:site_name" content="' . e($siteName) . '">';
        $lines[] = '<meta property="og:image" content="' . e($imageUrl) . '">';

        return implode("\n", $lines);
    }

    public static function twitterCard(
        string $title,
        string $description,
        string $url,
        ?string $image = null
    ): string {
        $siteName = config('seo.site_name', 'NexusCore Technologies');
        $fullTitle = $title
            ? $title . ' | ' . $siteName
            : $siteName;

        $imageUrl = $image
            ? $image
            : config('seo.default_image', '/images/og-default.png');

        $lines = [];
        $lines[] = '<meta name="twitter:card" content="summary_large_image">';
        $lines[] = '<meta name="twitter:title" content="' . e($fullTitle) . '">';
        $lines[] = '<meta name="twitter:description" content="' . e($description) . '">';

        $twitterHandle = config('seo.twitter_handle');
        if ($twitterHandle) {
            $lines[] = '<meta name="twitter:site" content="' . e($twitterHandle) . '">';
        }

        $lines[] = '<meta name="twitter:image" content="' . e($imageUrl) . '">';

        return implode("\n", $lines);
    }

    public static function schema(string $type, array $data): string
    {
        $schema = array_merge([
            '@context' => 'https://schema.org',
            '@type' => $type,
        ], $data);

        return '<script type="application/ld+json">' . e(json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) . '</script>';
    }

    public static function canonical(string $url): string
    {
        return '<link rel="canonical" href="' . e($url) . '">';
    }

    public static function breadcrumb(array $items): string
    {
        $listItems = [];

        foreach ($items as $index => $item) {
            $listItem = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];

            if (isset($item['url'])) {
                $listItem['item'] = $item['url'];
            }

            $listItems[] = $listItem;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems,
        ];

        return '<script type="application/ld+json">' . e(json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) . '</script>';
    }
}
