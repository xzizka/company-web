<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TrackPageViews
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            $this->recordView($request);
        }

        return $response;
    }

    protected function shouldTrack(Request $request, Response $response): bool
    {
        if ($request->is('admin*') || $request->is('api/*') || $request->is('up')) {
            return false;
        }

        if ($request->is('storage/*') || $request->is('build/*')) {
            return false;
        }

        if ($response->getStatusCode() !== 200) {
            return false;
        }

        if ($this->isBot($request)) {
            return false;
        }

        return true;
    }

    protected function recordView(Request $request): void
    {
        try {
            $sessionId = $request->session()->getId();
        } catch (\RuntimeException $e) {
            $sessionId = $request->fingerprint();
        }
        $url = $request->path();
        $cacheKey = "pageview:{$sessionId}:{$url}";

        $isUnique = !Cache::has($cacheKey);

        if ($isUnique) {
            Cache::put($cacheKey, true, 60 * 24); // 24 minutes
        }

        $userAgent = $request->userAgent();
        $deviceType = $this->detectDeviceType($userAgent);

        PageView::create([
            'url' => '/' . $url,
            'page_title' => $this->getPageTitle($request),
            'ip_address' => $request->ip(),
            'user_agent' => $userAgent,
            'referrer' => $request->headers->get('referer'),
            'session_id' => $sessionId,
            'user_id' => $request->user()?->id,
            'device_type' => $deviceType,
            'is_unique' => $isUnique,
        ]);
    }

    protected function isBot(Request $request): bool
    {
        $userAgent = strtolower($request->userAgent() ?? '');
        $bots = ['bot', 'crawl', 'spider', 'slurp', 'mediapartners', 'facebookexternalhit', 'baiduspider', 'yandex', 'sogou'];

        foreach ($bots as $bot) {
            if (str_contains($userAgent, $bot)) {
                return true;
            }
        }

        return false;
    }

    protected function detectDeviceType(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'unknown';
        }

        $ua = strtolower($userAgent);

        if (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/', $ua)) {
            return 'mobile';
        }

        if (preg_match('/ipad|tablet|kindle|silk/', $ua)) {
            return 'tablet';
        }

        return 'desktop';
    }

    protected function getPageTitle(Request $request): ?string
    {
        return $request->route()?->getName();
    }
}
