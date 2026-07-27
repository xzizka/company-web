<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Http\Requests\StoreContactMessageRequest;
use App\Jobs\SendEmailNotification;
use App\Events\ContactMessageReceived;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function store(StoreContactMessageRequest $request)
    {
        $contactMessage = ContactMessage::create($request->validated());

        ContactMessageReceived::dispatch($contactMessage);

        SendEmailNotification::dispatch(
            'contact',
            'admin@nexuscore.io',
            ['subject' => $contactMessage->subject]
        )->delay(now()->addSeconds(5));

        return redirect()->route('contact')
            ->with('success', 'Thank you for your message. We will get back to you within 24 hours.');
    }
}
