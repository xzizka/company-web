<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWebhookRequest;
use App\Models\Webhook;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebhookController extends Controller
{
    public function index()
    {
        $webhooks = Webhook::latest()->paginate(20);
        return view('admin.webhooks.index', compact('webhooks'));
    }

    public function create()
    {
        return view('admin.webhooks.create');
    }

    public function store(StoreWebhookRequest $request)
    {
        $validated = $request->validated();
        $validated['secret'] = Str::random(40);
        $validated['is_active'] = true;

        Webhook::create($validated);

        return redirect()->route('admin.webhooks.index')
            ->with('success', 'Webhook created successfully.');
    }

    public function show(Webhook $webhook)
    {
        return view('admin.webhooks.show', compact('webhook'));
    }

    public function edit(Webhook $webhook)
    {
        return view('admin.webhooks.edit', compact('webhook'));
    }

    public function update(StoreWebhookRequest $request, Webhook $webhook)
    {
        $validated = $request->validated();
        unset($validated['secret']);

        $webhook->update($validated);

        return redirect()->route('admin.webhooks.index')
            ->with('success', 'Webhook updated successfully.');
    }

    public function destroy(Webhook $webhook)
    {
        $webhook->delete();
        return redirect()->route('admin.webhooks.index')
            ->with('success', 'Webhook deleted successfully.');
    }

    public function test(Webhook $webhook)
    {
        $webhook->dispatch([
            'id' => 0,
            'title' => 'Test webhook',
            'action' => 'test',
            'timestamp' => now()->toIso8601String(),
        ], 'webhook.test');

        return back()->with('success', 'Test webhook dispatched.');
    }
}
