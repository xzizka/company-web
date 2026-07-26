<?php

namespace App\Http\Controllers\Api;

use App\Models\ContactMessage;
use App\Http\Requests\StoreContactMessageRequest;
use Illuminate\Http\JsonResponse;

class ContactApiController extends Controller
{
    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        ContactMessage::create($request->validated());

        return response()->json([
            'message' => 'Thank you for your message. We will get back to you within 24 hours.',
        ], 201);
    }
}
