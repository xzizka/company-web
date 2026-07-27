<?php

namespace App\Providers;

use App\Events\BlogArticlePublished;
use App\Events\ContactMessageReceived;
use App\Listeners\DispatchWebhooksOnContentEvent;
use App\Listeners\PingSitemapOnContentUpdate;
use App\Listeners\SendCrmNotificationOnContact;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        BlogArticlePublished::class => [
            PingSitemapOnContentUpdate::class,
            DispatchWebhooksOnContentEvent::class,
        ],
        ContactMessageReceived::class => [
            SendCrmNotificationOnContact::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }
}
