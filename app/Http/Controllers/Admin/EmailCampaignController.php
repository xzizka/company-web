<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailCampaign;
use App\Models\NewsletterSubscriber;
use App\Jobs\SendEmailNotification;
use Illuminate\Http\Request;

class EmailCampaignController extends Controller
{
    public function index()
    {
        $campaigns = EmailCampaign::latest()->paginate(20);
        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('admin.campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'from_name' => 'nullable|string|max:255',
            'from_email' => 'nullable|email|max:255',
            'html_content' => 'required|string',
            'text_content' => 'nullable|string',
            'campaign_type' => 'nullable|string|in:newsletter,promotional,transactional',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $validated['recipients_count'] = NewsletterSubscriber::count();
        $validated['status'] = $request->filled('scheduled_at') ? 'scheduled' : 'draft';

        EmailCampaign::create($validated);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Email campaign created successfully.');
    }

    public function show(EmailCampaign $campaign)
    {
        return view('admin.campaigns.show', ['campaign' => $campaign]);
    }

    public function edit(EmailCampaign $campaign)
    {
        return view('admin.campaigns.edit', ['campaign' => $campaign]);
    }

    public function update(Request $request, EmailCampaign $campaign)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'from_name' => 'nullable|string|max:255',
            'from_email' => 'nullable|email|max:255',
            'html_content' => 'required|string',
            'text_content' => 'nullable|string',
            'campaign_type' => 'nullable|string|in:newsletter,promotional,transactional',
            'scheduled_at' => 'nullable|date|after:now',
            'status' => 'nullable|string|in:draft,scheduled,sent',
        ]);

        $campaign->update($validated);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Email campaign updated successfully.');
    }

    public function destroy(EmailCampaign $campaign)
    {
        $campaign->delete();
        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Email campaign deleted.');
    }

    public function send(EmailCampaign $campaign)
    {
        if ($campaign->status === 'sent') {
            return back()->with('error', 'Campaign already sent.');
        }

        $subscribers = NewsletterSubscriber::all();

        foreach ($subscribers as $subscriber) {
            SendEmailNotification::dispatch(
                'campaign',
                $subscriber->email,
                [
                    'subject' => $campaign->subject,
                    'content' => $campaign->html_content,
                    'campaign_id' => $campaign->id,
                ]
            )->delay(now()->addSeconds(5));
        }

        $campaign->update([
            'status' => 'sent',
            'sent_at' => now(),
            'sent_count' => $subscribers->count(),
        ]);

        return back()->with('success', "Campaign sent to {$subscribers->count()} subscribers.");
    }
}
