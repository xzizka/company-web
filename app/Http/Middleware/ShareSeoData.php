<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareSeoData
{
    public function handle(Request $request, Closure $next): Response
    {
        View::share('seo', [
            'title' => config('seo.default_title', 'NexusCore Technologies'),
            'description' => config('seo.default_description', 'Innovative technology solutions for modern businesses.'),
            'site_name' => config('seo.site_name', 'NexusCore Technologies'),
            'site_url' => config('seo.site_url', 'https://nexuscore.io'),
            'default_image' => config('seo.default_image', '/images/og-default.png'),
            'twitter_handle' => config('seo.twitter_handle', '@nexuscoretech'),
            'facebook_handle' => config('seo.facebook_handle', 'nexuscoretech'),
            'linkedin_handle' => config('seo.linkedin_handle', 'nexuscore-technologies'),
        ]);

        return $next($request);
    }
}
