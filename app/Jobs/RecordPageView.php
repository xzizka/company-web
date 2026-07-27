<?php

namespace App\Jobs;

use App\Models\PageView;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class RecordPageView implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 10;

    public string $url;

    public ?string $pageTitle;

    public ?string $ipAddress;

    public ?string $userAgent;

    public ?string $referrer;

    public ?string $sessionId;

    public ?int $userId;

    public ?string $deviceType;

    public bool $isUnique;

    public function __construct(array $data)
    {
        $this->url = $data['url'];
        $this->pageTitle = $data['page_title'] ?? null;
        $this->ipAddress = $data['ip_address'] ?? null;
        $this->userAgent = $data['user_agent'] ?? null;
        $this->referrer = $data['referrer'] ?? null;
        $this->sessionId = $data['session_id'] ?? null;
        $this->userId = $data['user_id'] ?? null;
        $this->deviceType = $data['device_type'] ?? 'unknown';
        $this->isUnique = $data['is_unique'] ?? true;
    }

    public function handle(): void
    {
        PageView::create([
            'url' => $this->url,
            'page_title' => $this->pageTitle,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'referrer' => $this->referrer,
            'session_id' => $this->sessionId,
            'user_id' => $this->userId,
            'device_type' => $this->deviceType,
            'is_unique' => $this->isUnique,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        \Log::error("Failed to record page view for {$this->url}: " . $exception->getMessage());
    }
}
