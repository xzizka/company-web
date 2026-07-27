<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use Illuminate\Http\Request;
use App\Traits\HandlesImageUploads;

class LandingPageController extends Controller
{
    use HandlesImageUploads;

    public function index()
    {
        $pages = LandingPage::latest()->paginate(20);
        return view('admin.landing-pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.landing-pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'headline' => 'nullable|string|max:500',
            'subheadline' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'sections' => 'nullable|array',
            'cta_text' => 'nullable|string|max:100',
            'cta_url' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'featured_image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_published' => 'boolean',
            'template' => 'nullable|string|in:default,minimal,split,video',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $this->processUploadedImage(
                $request->file('featured_image'),
                'landing-pages'
            );
        }

        $validated['is_published'] = $request->boolean('is_published');

        LandingPage::create($validated);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page created successfully.');
    }

    public function show(LandingPage $landingPage)
    {
        return view('admin.landing-pages.show', ['page' => $landingPage]);
    }

    public function edit(LandingPage $landingPage)
    {
        return view('admin.landing-pages.edit', ['page' => $landingPage]);
    }

    public function update(Request $request, LandingPage $landingPage)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'headline' => 'nullable|string|max:500',
            'subheadline' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'sections' => 'nullable|array',
            'cta_text' => 'nullable|string|max:100',
            'cta_url' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'featured_image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_published' => 'boolean',
            'template' => 'nullable|string|in:default,minimal,split,video',
        ]);

        if ($request->hasFile('featured_image')) {
            $this->deleteUploadedImage($landingPage->featured_image);
            $validated['featured_image'] = $this->processUploadedImage(
                $request->file('featured_image'),
                'landing-pages'
            );
        }

        $validated['is_published'] = $request->boolean('is_published');
        $landingPage->update($validated);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page updated successfully.');
    }

    public function destroy(LandingPage $landingPage)
    {
        $this->deleteUploadedImage($landingPage->featured_image);
        $landingPage->delete();
        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page deleted.');
    }
}
