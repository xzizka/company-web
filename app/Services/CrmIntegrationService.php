<?php

namespace App\Services;

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CrmIntegrationService
{
    public function syncContact(ContactMessage $message): void
    {
        if (config('integrations.hubspot.enabled')) {
            $this->syncToHubSpot($message);
        }

        if (config('integrations.mailchimp.enabled')) {
            $this->syncToMailchimp($message);
        }
    }

    public function syncSubscriber(NewsletterSubscriber $subscriber): void
    {
        if (config('integrations.mailchimp.enabled')) {
            $this->subscribeToMailchimp($subscriber->email, $subscriber->name ?? '');
        }
    }

    protected function syncToHubSpot(ContactMessage $message): void
    {
        $apiKey = config('integrations.hubspot.api_key');

        if (empty($apiKey)) {
            return;
        }

        try {
            Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.hubapi.com/crm/v3/objects/contacts', [
                'properties' => [
                    'email' => $message->email,
                    'firstname' => $message->name,
                    'company' => $message->company ?? '',
                    'phone' => $message->phone ?? '',
                    'message' => $message->message,
                    'hs_lead_status' => 'NEW',
                ],
            ]);

            Log::info('HubSpot contact synced', ['email' => $message->email]);
        } catch (\Exception $e) {
            Log::warning('HubSpot sync failed', ['error' => $e->getMessage()]);
        }
    }

    protected function syncToMailchimp(ContactMessage $message): void
    {
        $this->subscribeToMailchimp($message->email, $message->name);
    }

    protected function subscribeToMailchimp(string $email, string $name = ''): void
    {
        $apiKey = config('integrations.mailchimp.api_key');
        $serverPrefix = config('integrations.mailchimp.server_prefix', 'us1');
        $listId = config('integrations.mailchimp.list_id');

        if (empty($apiKey) || empty($listId)) {
            return;
        }

        try {
            $nameParts = explode(' ', $name, 2);

            Http::withBasicAuth('anystring', $apiKey)
                ->put(
                    "https://{$serverPrefix}.api.mailchimp.com/3.0/lists/{$listId}/members/" . md5(strtolower($email)),
                    [
                        'email_address' => $email,
                        'status' => 'subscribed',
                        'merge_fields' => [
                            'FNAME' => $nameParts[0] ?? '',
                            'LNAME' => $nameParts[1] ?? '',
                        ],
                    ]
                );

            Log::info('Mailchimp subscriber synced', ['email' => $email]);
        } catch (\Exception $e) {
            Log::warning('Mailchimp sync failed', ['error' => $e->getMessage()]);
        }
    }
}
