<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;

class AdminCaseStudyController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $caseStudies = CaseStudy::query()
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.case-studies.index', compact('caseStudies'));
    }

    public function create()
    {
        return view('admin.case-studies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:case_studies,slug',
            'client_name' => 'nullable|string|max:255',
            'client_logo' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'industry' => 'nullable|string|max:255',
            'challenge' => 'nullable|string',
            'solution' => 'nullable|string',
            'results' => 'nullable|string',
            'excerpt' => 'nullable|string|max:1000',
            'featured_image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'technologies' => 'nullable|array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
            'sort_order' => 'integer|min:0',
        ]);

        if ($request->hasFile('client_logo')) {
            $validated['client_logo'] = $this->processUploadedImage(
                $request->file('client_logo'),
                'case-studies/logos',
                400
            );
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $this->processUploadedImage(
                $request->file('featured_image'),
                'case-studies'
            );
        }

        CaseStudy::create($validated);

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Case study created successfully.');
    }

    public function show(CaseStudy $caseStudy)
    {
        return view('admin.case-studies.show', compact('caseStudy'));
    }

    public function edit(CaseStudy $caseStudy)
    {
        return view('admin.case-studies.edit', compact('caseStudy'));
    }

    public function update(Request $request, CaseStudy $caseStudy)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:case_studies,slug,' . $caseStudy->id,
            'client_name' => 'nullable|string|max:255',
            'client_logo' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'industry' => 'nullable|string|max:255',
            'challenge' => 'nullable|string',
            'solution' => 'nullable|string',
            'results' => 'nullable|string',
            'excerpt' => 'nullable|string|max:1000',
            'featured_image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'technologies' => 'nullable|array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
            'sort_order' => 'integer|min:0',
        ]);

        if ($request->hasFile('client_logo')) {
            $this->deleteUploadedImage($caseStudy->client_logo);
            $validated['client_logo'] = $this->processUploadedImage(
                $request->file('client_logo'),
                'case-studies/logos',
                400
            );
        }

        if ($request->hasFile('featured_image')) {
            $this->deleteUploadedImage($caseStudy->featured_image);
            $validated['featured_image'] = $this->processUploadedImage(
                $request->file('featured_image'),
                'case-studies'
            );
        }

        $caseStudy->update($validated);

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Case study updated successfully.');
    }

    public function destroy(CaseStudy $caseStudy)
    {
        $this->deleteUploadedImage($caseStudy->client_logo);
        $this->deleteUploadedImage($caseStudy->featured_image);
        $caseStudy->delete();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Case study deleted successfully.');
    }
}
