<?php

namespace Tests\Unit\Services;

use App\Services\SeoService;
use Tests\TestCase;

class SeoServiceTest extends TestCase
{
    public function test_meta_generates_correct_html(): void
    {
        $html = SeoService::meta('My Page', 'This is a description', 'laravel, php');

        $this->assertStringContainsString('<title>My Page | NexusCore Technologies</title>', $html);
        $this->assertStringContainsString('<meta name="description" content="This is a description">', $html);
        $this->assertStringContainsString('<meta name="keywords" content="laravel, php">', $html);
    }

    public function test_meta_without_keywords_omits_keywords_tag(): void
    {
        $html = SeoService::meta('My Page', 'Description');

        $this->assertStringNotContainsString('keywords', $html);
    }

    public function test_open_graph_generates_correct_tags(): void
    {
        $html = SeoService::openGraph('Blog Post', 'Read this post', 'https://example.com/blog', 'https://example.com/image.jpg');

        $this->assertStringContainsString('<meta property="og:type" content="website">', $html);
        $this->assertStringContainsString('<meta property="og:title" content="Blog Post | NexusCore Technologies">', $html);
        $this->assertStringContainsString('<meta property="og:description" content="Read this post">', $html);
        $this->assertStringContainsString('<meta property="og:url" content="https://example.com/blog">', $html);
        $this->assertStringContainsString('<meta property="og:site_name" content="NexusCore Technologies">', $html);
        $this->assertStringContainsString('<meta property="og:image" content="https://example.com/image.jpg">', $html);
    }

    public function test_open_graph_uses_default_image_when_not_provided(): void
    {
        $html = SeoService::openGraph('Page', 'Desc', 'https://example.com');

        $this->assertStringContainsString('/images/og-default.png', $html);
    }

    public function test_twitter_card_generates_correct_tags(): void
    {
        $html = SeoService::twitterCard('Tweet Title', 'Tweet desc', 'https://example.com', 'https://example.com/img.jpg');

        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);
        $this->assertStringContainsString('<meta name="twitter:title" content="Tweet Title | NexusCore Technologies">', $html);
        $this->assertStringContainsString('<meta name="twitter:description" content="Tweet desc">', $html);
        $this->assertStringContainsString('<meta name="twitter:image" content="https://example.com/img.jpg">', $html);
        $this->assertStringContainsString('<meta name="twitter:site" content="@nexuscoretech">', $html);
    }

    public function test_schema_generates_valid_json_ld(): void
    {
        $html = SeoService::schema('Organization', [
            'name' => 'NexusCore',
            'url' => 'https://nexuscore.io',
        ]);

        $this->assertStringContainsString('<script type="application/ld+json">', $html);
        $this->assertStringContainsString('@context', $html);
        $this->assertStringContainsString('@type', $html);

        preg_match('/<script type="application\/ld\+json">(.+)<\/script>/', $html, $matches);
        $json = json_decode($matches[1], true);

        $this->assertNotNull($json);
        $this->assertEquals('https://schema.org', $json['@context']);
        $this->assertEquals('Organization', $json['@type']);
        $this->assertEquals('NexusCore', $json['name']);
        $this->assertEquals('https://nexuscore.io', $json['url']);
    }

    public function test_canonical_generates_link_tag(): void
    {
        $html = SeoService::canonical('https://nexuscore.io/about');

        $this->assertEquals('<link rel="canonical" href="https://nexuscore.io/about">', $html);
    }

    public function test_breadcrumb_generates_correct_data(): void
    {
        $items = [
            ['name' => 'Home', 'url' => 'https://nexuscore.io'],
            ['name' => 'Blog', 'url' => 'https://nexuscore.io/blog'],
            ['name' => 'My Post'],
        ];

        $html = SeoService::breadcrumb($items);

        $this->assertStringContainsString('<script type="application/ld+json">', $html);
        $this->assertStringContainsString('BreadcrumbList', $html);

        preg_match('/<script type="application\/ld\+json">(.+)<\/script>/', $html, $matches);
        $json = json_decode($matches[1], true);

        $this->assertNotNull($json);
        $this->assertEquals('BreadcrumbList', $json['@type']);
        $this->assertCount(3, $json['itemListElement']);

        $this->assertEquals('Home', $json['itemListElement'][0]['name']);
        $this->assertEquals(1, $json['itemListElement'][0]['position']);
        $this->assertEquals('https://nexuscore.io', $json['itemListElement'][0]['item']);

        $this->assertEquals('Blog', $json['itemListElement'][1]['name']);
        $this->assertEquals(2, $json['itemListElement'][1]['position']);

        $this->assertEquals('My Post', $json['itemListElement'][2]['name']);
        $this->assertEquals(3, $json['itemListElement'][2]['position']);
        $this->assertArrayNotHasKey('item', $json['itemListElement'][2]);
    }
}
