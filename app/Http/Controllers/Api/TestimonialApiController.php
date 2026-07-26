<?php

namespace App\Http\Controllers\Api;

use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class TestimonialApiController extends Controller
{
    public function index(): JsonResponse
    {
        $testimonials = Testimonial::active()
            ->featured()
            ->get();

        return response()->json($testimonials);
    }
}
