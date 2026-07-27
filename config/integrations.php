<?php

return [
    'webhooks' => [
        'url' => env('WEBHOOK_URL', ''),
        'secret' => env('WEBHOOK_SECRET', ''),
        'timeout' => (int) env('WEBHOOK_TIMEOUT', 5),
        'retry_count' => (int) env('WEBHOOK_RETRY_COUNT', 3),
    ],

    'hubspot' => [
        'api_key' => env('HUBSPOT_API_KEY', ''),
        'portal_id' => env('HUBSPOT_PORTAL_ID', ''),
        'enabled' => (bool) env('HUBSPOT_ENABLED', false),
    ],

    'mailchimp' => [
        'api_key' => env('MAILCHIMP_API_KEY', ''),
        'server_prefix' => env('MAILCHIMP_SERVER_PREFIX', 'us1'),
        'list_id' => env('MAILCHIMP_LIST_ID', ''),
        'enabled' => (bool) env('MAILCHIMP_ENABLED', false),
    ],

    'calendly' => [
        'url' => env('CALENDLY_URL', 'https://calendly.com/nexuscore'),
        'enabled' => (bool) env('CALENDLY_ENABLED', false),
    ],

    'statuspage' => [
        'page_id' => env('STATUSPAGE_PAGE_ID', ''),
        'component_id' => env('STATUSPAGE_COMPONENT_ID', ''),
        'enabled' => (bool) env('STATUSPAGE_ENABLED', false),
    ],

    'google_search_console' => [
        'enabled' => (bool) env('GOOGLE_SITEMAP_PING_ENABLED', true),
    ],

    'bing_webmaster' => [
        'enabled' => (bool) env('BING_SITEMAP_PING_ENABLED', true),
    ],
];
