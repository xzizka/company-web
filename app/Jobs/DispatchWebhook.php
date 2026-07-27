<?php

namespace App\Jobs;

use App\Models\Webhook;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DispatchWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 30;

    public function __construct(
        public Webhook $webhook,
        public array $payload,
        public string $event,
    ) {}

    public function handle(): void
    {
        $success = $this->webhook->dispatch($this->payload, $this->event);

        if (! $success) {
            Log::warning('Webhook delivery failed', [
                'webhook_id' => $this->webhook->id,
                'url' => $this->webhook->url,
                'event' => $this->event,
            ]);

            if ($this->webhook->failure_count >= 10) {
                $this->webhook->update(['is_active' => false]);
                Log::error('Webhook deactivated after repeated failures', [
                    'webhook_id' => $this->webhook->id,
                ]);
            }

            $this->fail(new \Exception("Webhook delivery failed to {$this->webhook->url}"));
        }
    }
}
