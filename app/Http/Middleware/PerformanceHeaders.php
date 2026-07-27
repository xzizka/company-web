<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PerformanceHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $response->headers->set('X-Request-Id', $request->header('X-Request-Id', Str::uuid()->toString()));
        $response->headers->set('X-Response-Time', round((microtime(true) - LARAVEL_START) * 1000, 2) . 'ms');

        if ($request->is('css/*') || $request->is('js/*') || $request->is('images/*') || $request->is('build/*')) {
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
            $response->headers->set('ETag', md5($response->getContent()));
        } elseif ($request->is('api/*')) {
            $response->headers->set('Cache-Control', 'private, max-age=0, must-revalidate');
        } elseif (!$request->is('admin/*') && $response->getStatusCode() === 200) {
            $response->headers->set('Cache-Control', 'public, max-age=300, stale-while-revalidate=600');
            $response->headers->set('Vary', 'Accept-Encoding');
        }

        return $response;
    }
}
