<?php

namespace App\Http\Controllers\Api;

use App\Models\Faq;
use Illuminate\Http\JsonResponse;

class FaqApiController extends Controller
{
    public function index(): JsonResponse
    {
        $faqs = Faq::active()
            ->get()
            ->groupBy('category');

        return response()->json($faqs);
    }
}
