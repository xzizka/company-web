<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\ContactFormNotification;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function store(StoreContactMessageRequest $request)
    {
        $contactMessage = ContactMessage::create($request->validated());

        Mail::to('admin@nexuscore.io')->queue(new ContactFormNotification($contactMessage));

        return redirect()->route('contact')
            ->with('success', 'Thank you for your message. We will get back to you within 24 hours.');
    }
}
