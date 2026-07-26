<?php

namespace App\Http\Controllers\Api;

use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceApiController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::active()->get();

        return response()->json($services);
    }

    public function show(Service $service): JsonResponse
    {
        return response()->json($service);
    }
}
