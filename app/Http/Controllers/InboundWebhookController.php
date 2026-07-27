<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InboundWebhookController extends Controller
{
    public function handle(Request $request, string $provider)
    {
        $signature = $request->header('X-Webhook-Signature', '');
        $event = $request->header('X-Webhook-Event', 'unknown');

        Log::info('Inbound webhook received', [
            'provider' => $provider,
            'event' => $event,
            'signature_present' => ! empty($signature),
        ]);

        return match ($provider) {
            'stripe' => $this->handleStripe($request),
            'github' => $this->handleGithub($request),
            default => response()->json(['status' => 'unknown_provider'], 400),
        };
    }

    protected function handleStripe(Request $request)
    {
        $payload = $request->all();
        $type = $payload['type'] ?? 'unknown';

        Log::info('Stripe webhook processed', ['type' => $type]);

        return response()->json(['status' => 'ok']);
    }

    protected function handleGithub(Request $request)
    {
        $event = $request->header('X-GitHub-Event', 'unknown');
        $payload = $request->all();

        Log::info('GitHub webhook processed', ['event' => $event]);

        return response()->json(['status' => 'ok']);
    }
}
