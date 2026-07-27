<?php

namespace App\Http\Controllers;

use App\Models\AbTest;
use App\Models\ConversionEvent;
use App\Models\FeedbackSurvey;
use App\Models\NpsScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarketingController extends Controller
{
    public function assignVariant(Request $request, string $testSlug): JsonResponse
    {
        $test = AbTest::where('slug', $testSlug)->active()->firstOrFail();
        $sessionId = $request->session()->getId();
        $variantId = $test->assignVariant($sessionId);
        $variant = $test->getVariantData($variantId);

        return response()->json([
            'variant_id' => $variantId,
            'variant' => $variant,
        ]);
    }

    public function recordConversion(Request $request, string $testSlug): JsonResponse
    {
        $test = AbTest::where('slug', $testSlug)->firstOrFail();
        $sessionId = $request->session()->getId();

        $request->validate([
            'event' => 'required|string',
            'value' => 'nullable|numeric|min:0',
        ]);

        $test->recordConversion($sessionId, $request->event, $request->value);

        return response()->json(['status' => 'recorded']);
    }

    public function trackConversion(Request $request): JsonResponse
    {
        $request->validate([
            'event_name' => 'required|string|max:255',
            'event_category' => 'nullable|string|max:255',
            'value' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'target_model' => 'nullable|string',
            'target_id' => 'nullable|integer',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
        ]);

        ConversionEvent::create([
            'event_name' => $request->event_name,
            'event_category' => $request->event_category ?? 'general',
            'value' => $request->value,
            'currency' => $request->currency ?? 'EUR',
            'target_model' => $request->target_model,
            'target_id' => $request->target_id,
            'session_id' => $request->session()->getId(),
            'visitor_id' => $request->cookie('visitor_id'),
            'referrer' => $request->header('referer'),
            'utm_source' => $request->utm_source,
            'utm_medium' => $request->utm_medium,
            'utm_campaign' => $request->utm_campaign,
        ]);

        return response()->json(['status' => 'tracked']);
    }

    public function submitFeedback(Request $request): JsonResponse
    {
        $survey = FeedbackSurvey::active()->findOrFail($request->survey_id);

        $validated = $request->validate([
            'survey_id' => 'required|exists:feedback_surveys,id',
            'score' => 'nullable|integer|min:0|max:10',
            'comment' => 'nullable|string|max:1000',
            'answers' => 'nullable|array',
            'visitor_name' => 'nullable|string|max:255',
            'visitor_email' => 'nullable|email|max:255',
        ]);

        $survey->responses()->create([
            'session_id' => $request->session()->getId(),
            'visitor_name' => $validated['visitor_name'] ?? null,
            'visitor_email' => $validated['visitor_email'] ?? null,
            'answers' => $validated['answers'] ?? [],
            'score' => $validated['score'] ?? null,
            'comment' => $validated['comment'] ?? null,
        ]);

        $survey->increment('responses_count');

        return response()->json(['status' => 'submitted']);
    }

    public function submitNps(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:10',
            'category' => 'nullable|string|max:255',
            'feedback' => 'nullable|string|max:1000',
            'visitor_name' => 'nullable|string|max:255',
            'visitor_email' => 'nullable|email|max:255',
        ]);

        NpsScore::create([
            ...$validated,
            'session_id' => $request->session()->getId(),
            'source' => 'website',
        ]);

        return response()->json(['status' => 'submitted']);
    }

    public function storeCookieConsent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'necessary' => 'required|boolean',
            'analytics' => 'required|boolean',
            'marketing' => 'required|boolean',
        ]);

        $response = response()->json(['status' => 'saved']);
        $response->withCookie(cookie('cookie_consent', json_encode($validated), 60 * 24 * 365));

        return $response;
    }
}
