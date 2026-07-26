<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class DetectLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('api/*') || $request->is('admin/*') || $request->is('storage/*')) {
            return $next($request);
        }

        $locale = $request->cookies->get('locale');

        if ($locale && in_array($locale, ['en', 'ga'])) {
            App::setLocale($locale);
        } else {
            $browserLocale = $request->getPreferredLanguage(['en', 'ga', 'en-IE']);
            $locale = str_starts_with($browserLocale, 'ga') ? 'ga' : 'en';
            App::setLocale($locale);
        }

        view()->share('currentLocale', App::getLocale());

        return $next($request);
    }
}
