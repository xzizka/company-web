<?php

namespace App\Http\Controllers\Api;

use App\Models\CaseStudy;
use Illuminate\Http\JsonResponse;

class CaseStudyApiController extends Controller
{
    public function index(): JsonResponse
    {
        $caseStudies = CaseStudy::published()
            ->latest('published_at')
            ->get();

        return response()->json($caseStudies);
    }

    public function show(CaseStudy $caseStudy): JsonResponse
    {
        return response()->json($caseStudy);
    }
}
