<?php

namespace App\Listeners;

use App\Events\ContactMessageReceived;
use App\Services\CrmIntegrationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendCrmNotificationOnContact implements ShouldQueue
{
    public function __construct(
        public CrmIntegrationService $crm,
    ) {}

    public function handle(ContactMessageReceived $event): void
    {
        try {
            $this->crm->syncContact($event->message);
        } catch (\Exception $e) {
            Log::warning('CRM sync failed for contact message', [
                'contact_id' => $event->message->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
