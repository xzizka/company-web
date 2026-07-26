<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CareersController extends Controller
{
    public function index()
    {
        $positions = Career::active()->orderBy('sort_order')->get();
        return view('careers.index', compact('positions'));
    }

    public function show(Request $request, string $slug)
    {
        $position = Career::where('slug', $slug)->active()->firstOrFail();
        return view('careers.show', compact('position'));
    }

    public function apply(Request $request, string $slug)
    {
        $position = Career::where('slug', $slug)->active()->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'cover_letter' => 'nullable|string|max:5000',
        ]);

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('applications', 'public');
            $validated['resume_path'] = $path;
        }

        $validated['career_id'] = $position->id;
        $validated['applied_at'] = now();

        return redirect()->route('careers.show', $slug)
            ->with('success', 'Thank you for your application! We will review it and get back to you within 5 business days.');
    }
}
