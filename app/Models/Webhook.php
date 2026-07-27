<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class Webhook extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'url',
        'secret',
        'events',
        'is_active',
        'description',
        'last_triggered_at',
        'failure_count',
    ];

    protected function casts(): array
    {
        return [
            'events' => 'array',
            'is_active' => 'boolean',
            'last_triggered_at' => 'datetime',
            'failure_count' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForEvent($query, string $event)
    {
        return $query->whereJsonContains('events', $event);
    }

    public function signPayload(array $payload): string
    {
        return hash_hmac('sha256', json_encode($payload), $this->secret);
    }

    public function dispatch(array $payload, string $event): bool
    {
        $body = [
            'event' => $event,
            'timestamp' => now()->toIso8601String(),
            'data' => $payload,
        ];

        $signature = $this->signPayload($body);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-Webhook-Signature' => 'sha256=' . $signature,
                'X-Webhook-Event' => $event,
                'X-Webhook-Delivery' => Str::uuid()->toString(),
            ])
                ->timeout(config('integrations.webhooks.timeout', 5))
                ->post($this->url, $body);

            $this->update([
                'last_triggered_at' => now(),
                'failure_count' => $response->successful() ? 0 : $this->failure_count + 1,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            $this->update([
                'last_triggered_at' => now(),
                'failure_count' => $this->failure_count + 1,
            ]);

            return false;
        }
    }

    public function getEventsAttribute(): array
    {
        return $this->attributes['events'] ?? [];
    }
}
