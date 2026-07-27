<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeedbackSurvey;
use App\Models\FeedbackResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $surveys = FeedbackSurvey::latest()->paginate(20);
        return view('admin.feedback.index', compact('surveys'));
    }

    public function create()
    {
        return view('admin.feedback.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string',
            'questions.*.type' => 'required|string|in:nps,star,text,choice',
            'questions.*.options' => 'nullable|array',
            'type' => 'nullable|string|in:nps,satisfaction,custom',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        FeedbackSurvey::create($validated);

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback survey created successfully.');
    }

    public function show(FeedbackSurvey $survey)
    {
        $responses = $survey->responses()->latest()->paginate(20);
        $stats = [
            'total' => $survey->responses_count,
            'average_score' => $survey->average_score,
            'distribution' => $survey->score_distribution,
        ];

        return view('admin.feedback.show', ['survey' => $survey, 'responses' => $responses, 'stats' => $stats]);
    }

    public function edit(FeedbackSurvey $survey)
    {
        return view('admin.feedback.edit', ['survey' => $survey]);
    }

    public function update(Request $request, FeedbackSurvey $survey)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'questions' => 'required|array|min:1',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $survey->update($validated);

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback survey updated successfully.');
    }

    public function destroy(FeedbackSurvey $survey)
    {
        $survey->delete();
        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback survey deleted.');
    }

    public function export(FeedbackSurvey $survey)
    {
        $responses = $survey->responses()->get();

        $csv = "ID,Score,Comment,Name,Email,Created At\n";
        foreach ($responses as $response) {
            $csv .= implode(',', [
                $response->id,
                $response->score ?? '',
                '"' . str_replace('"', '""', $response->comment ?? '') . '"',
                '"' . str_replace('"', '""', $response->visitor_name ?? '') . '"',
                $response->visitor_email ?? '',
                $response->created_at->format('Y-m-d H:i:s'),
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"survey-{$survey->id}-responses.csv\"",
        ]);
    }
}
