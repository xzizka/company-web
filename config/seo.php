<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default SEO Meta Tags
    |--------------------------------------------------------------------------
    */

    'default_title' => env('SEO_DEFAULT_TITLE', 'NexusCore Technologies'),

    'default_description' => env(
        'SEO_DEFAULT_DESCRIPTION',
        'Innovative technology solutions for modern businesses. NexusCore delivers cutting-edge software development, cloud architecture, and digital transformation services.'
    ),

    'default_keywords' => env(
        'SEO_DEFAULT_KEYWORDS',
        'technology, software development, cloud solutions, digital transformation, IT consulting, NexusCore'
    ),

    'default_image' => env('SEO_DEFAULT_IMAGE', '/images/og-default.png'),

    /*
    |--------------------------------------------------------------------------
    | Site Information
    |--------------------------------------------------------------------------
    */

    'site_name' => env('SEO_SITE_NAME', 'NexusCore Technologies'),

    'site_url' => env('SEO_SITE_URL', 'https://nexuscore.io'),

    'locale' => env('SEO_LOCALE', 'en_IE'),

    /*
    |--------------------------------------------------------------------------
    | Social Media Handles
    |--------------------------------------------------------------------------
    */

    'twitter_handle' => env('SEO_TWITTER_HANDLE', '@nexuscoretech'),

    'facebook_handle' => env('SEO_FACEBOOK_HANDLE', 'nexuscoretech'),

    'linkedin_handle' => env('SEO_LINKEDIN_HANDLE', 'nexuscore-technologies'),

    'github_handle' => env('SEO_GITHUB_HANDLE', 'nexuscore-tech'),

    /*
    |--------------------------------------------------------------------------
    | Sitemap Settings
    |--------------------------------------------------------------------------
    */

    'sitemap_cache_ttl' => env('SEO_SITEMAP_CACHE_TTL', 3600),

    /*
    |--------------------------------------------------------------------------
    | Schema.org Default Organization Data
    |--------------------------------------------------------------------------
    */

    'schema_organization' => [
        '@type' => 'Organization',
        'name' => 'NexusCore Technologies',
        'url' => 'https://nexuscore.io',
        'logo' => 'https://nexuscore.io/images/logo.png',
        'sameAs' => [
            'https://twitter.com/nexuscoretech',
            'https://www.linkedin.com/company/nexuscore-technologies',
            'https://github.com/nexuscore-tech',
        ],
    ],

];
