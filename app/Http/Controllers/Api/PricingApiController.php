<?php

namespace App\Http\Controllers\Api;

use App\Models\PricingPlan;
use Illuminate\Http\JsonResponse;

class PricingApiController extends Controller
{
    public function index(): JsonResponse
    {
        $plans = PricingPlan::active()->get();

        return response()->json($plans);
    }
}
