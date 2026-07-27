<?php

namespace App\Listeners;

use App\Events\BlogArticlePublished;
use App\Jobs\DispatchWebhook;
use App\Models\Webhook;

class DispatchWebhooksOnContentEvent
{
    public const EVENT_MAP = [
        BlogArticlePublished::class => 'blog.article.published',
    ];

    public function handle(object $event): void
    {
        $eventName = static::EVENT_MAP[get_class($event)] ?? null;

        if (! $eventName) {
            return;
        }

        $payload = match (true) {
            $event instanceof BlogArticlePublished => [
                'id' => $event->article->id,
                'title' => $event->article->title,
                'slug' => $event->article->slug,
                'action' => $event->action,
                'url' => route('blog.show', $event->article->slug),
                'published_at' => $event->article->published_at?->toIso8601String(),
            ],
            default => [],
        };

        Webhook::active()->forEvent($eventName)->each(
            fn (Webhook $webhook) => DispatchWebhook::dispatch($webhook, $payload, $eventName)
        );
    }
}
