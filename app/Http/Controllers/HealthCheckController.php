<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;

class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $checks = [];
        $healthy = true;

        try {
            DB::connection()->getPdo();
            $checks['database'] = ['status' => 'ok', 'latency_ms' => $this->measureDbLatency()];
        } catch (\Throwable $e) {
            $checks['database'] = ['status' => 'error', 'message' => $e->getMessage()];
            $healthy = false;
        }

        try {
            Cache::store(config('cache.default'))->put('health_check', true, 10);
            $checks['cache'] = ['status' => 'ok'];
        } catch (\Throwable $e) {
            $checks['cache'] = ['status' => 'error', 'message' => $e->getMessage()];
            $healthy = false;
        }

        try {
            $queueDriver = config('queue.default');
            $checks['queue'] = ['status' => 'ok', 'driver' => $queueDriver];
        } catch (\Throwable $e) {
            $checks['queue'] = ['status' => 'error', 'message' => $e->getMessage()];
        }

        $checks['php'] = [
            'version' => PHP_VERSION,
            'memory_limit' => ini_get('memory_limit'),
            'memory_used_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
        ];

        $checks['laravel'] = [
            'version' => app()->version(),
            'environment' => app()->environment(),
            'maintenance' => app()->isDownForMaintenance(),
        ];

        $checks['disk'] = [
            'free_mb' => round(disk_free_space(storage_path()) / 1024 / 1024, 2),
            'total_mb' => round(disk_total_space(storage_path()) / 1024 / 1024, 2),
        ];

        $statusCode = $healthy ? 200 : 503;

        return response()->json([
            'status' => $healthy ? 'healthy' : 'unhealthy',
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], $statusCode)->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    private function measureDbLatency(): float
    {
        $start = microtime(true);
        DB::select('SELECT 1');
        return round((microtime(true) - $start) * 1000, 2);
    }
}
