<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use Illuminate\Http\Request;

class CaseStudiesController extends Controller
{
    public function index()
    {
        $caseStudies = CaseStudy::published()->latest()->paginate(9);
        return view('case-studies.index', compact('caseStudies'));
    }

    public function show(Request $request, string $slug)
    {
        $caseStudy = CaseStudy::where('slug', $slug)->published()->firstOrFail();
        $relatedStudies = CaseStudy::published()->where('id', '!=', $caseStudy->id)->limit(2)->get();

        return view('case-studies.show', compact('caseStudy', 'relatedStudies'));
    }
}
