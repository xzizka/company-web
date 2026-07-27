<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NpsScore;
use Illuminate\Http\Request;

class NpsController extends Controller
{
    public function index()
    {
        $npsScore = NpsScore::getNpsScore();
        $distribution = NpsScore::getScoreDistribution();
        $recentScores = NpsScore::latest()->paginate(20);

        $total = NpsScore::count();
        $promoters = NpsScore::promoters()->count();
        $passives = NpsScore::passives()->count();
        $detractors = NpsScore::detractors()->count();

        return view('admin.nps.index', compact(
            'npsScore', 'distribution', 'recentScores',
            'total', 'promoters', 'passives', 'detractors'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:10',
            'category' => 'nullable|string|max:255',
            'feedback' => 'nullable|string',
            'visitor_name' => 'nullable|string|max:255',
            'visitor_email' => 'nullable|email|max:255',
        ]);

        $validated['session_id'] = $request->session()->getId();
        $validated['source'] = 'admin';

        NpsScore::create($validated);

        return back()->with('success', 'NPS score recorded.');
    }

    public function destroy(NpsScore $npsScore)
    {
        $npsScore->delete();
        return back()->with('success', 'NPS score deleted.');
    }

    public function export()
    {
        $scores = NpsScore::latest()->get();

        $csv = "ID,Score,Category,Feedback,Name,Email,Source,Created At\n";
        foreach ($scores as $score) {
            $csv .= implode(',', [
                $score->id,
                $score->score,
                '"' . str_replace('"', '""', $score->category ?? '') . '"',
                '"' . str_replace('"', '""', $score->feedback ?? '') . '"',
                '"' . str_replace('"', '""', $score->visitor_name ?? '') . '"',
                $score->visitor_email ?? '',
                $score->source,
                $score->created_at->format('Y-m-d H:i:s'),
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="nps-scores.csv"',
        ]);
    }
}
