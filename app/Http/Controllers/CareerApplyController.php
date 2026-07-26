<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Jobs\SendEmailNotification;
use Illuminate\Http\Request;

class CareerApplyController extends Controller
{
    public function store(Request $request, Career $career)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'cover_letter' => 'nullable|string|max:5000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('applications', 'public');
        }

        SendEmailNotification::dispatch(
            'job_application',
            'hr@nexuscore.io',
            [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'position' => $career->title,
                'resume_path' => $resumePath,
            ]
        )->delay(now()->addSeconds(5));

        return redirect()->route('careers.show', $career->slug)
            ->with('success', 'Your application has been submitted. We will review it and get back to you within 5 business days.');
    }
}
