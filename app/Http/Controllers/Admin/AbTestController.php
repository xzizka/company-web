<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbTest;
use Illuminate\Http\Request;

class AbTestController extends Controller
{
    public function index()
    {
        $tests = AbTest::latest()->paginate(20);
        return view('admin.ab-tests.index', compact('tests'));
    }

    public function create()
    {
        return view('admin.ab-tests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'variants' => 'required|array|min:2',
            'variants.*.name' => 'required|string',
            'variants.*.content' => 'nullable|string',
            'traffic_percentage' => 'required|integer|min:1|max:100',
        ]);

        AbTest::create($validated);

        return redirect()->route('admin.ab-tests.index')
            ->with('success', 'A/B test created successfully.');
    }

    public function show(AbTest $abTest)
    {
        $abTest->load(['assignments', 'conversions']);
        $stats = $this->calculateStats($abTest);
        return view('admin.ab-tests.show', ['test' => $abTest, 'stats' => $stats]);
    }

    public function edit(AbTest $abTest)
    {
        return view('admin.ab-tests.edit', ['test' => $abTest]);
    }

    public function update(Request $request, AbTest $abTest)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'variants' => 'required|array|min:2',
            'variants.*.name' => 'required|string',
            'variants.*.content' => 'nullable|string',
            'traffic_percentage' => 'required|integer|min:1|max:100',
            'status' => 'required|in:draft,active,paused,completed',
        ]);

        if ($validated['status'] === 'active' && $abTest->status !== 'active') {
            $validated['started_at'] = now();
        }
        if ($validated['status'] === 'completed' && $abTest->status !== 'completed') {
            $validated['ended_at'] = now();
        }

        $abTest->update($validated);

        return redirect()->route('admin.ab-tests.index')
            ->with('success', 'A/B test updated successfully.');
    }

    public function destroy(AbTest $abTest)
    {
        $abTest->delete();
        return redirect()->route('admin.ab-tests.index')
            ->with('success', 'A/B test deleted.');
    }

    protected function calculateStats(AbTest $abTest): array
    {
        $assignments = $abTest->assignments()->get();
        $conversions = $abTest->conversions()->get();
        $total = $assignments->count();

        $variantStats = [];
        foreach ($abTest->variants ?? [] as $id => $variant) {
            $variantAssignments = $assignments->where('variant_id', $id)->count();
            $variantConversions = $conversions->filter(
                fn ($c) => $c->assignment->variant_id === $id
            )->count();

            $variantStats[$id] = [
                'name' => $variant['name'] ?? "Variant {$id}",
                'assignments' => $variantAssignments,
                'conversions' => $variantConversions,
                'conversion_rate' => $variantAssignments > 0
                    ? round(($variantConversions / $variantAssignments) * 100, 2)
                    : 0,
            ];
        }

        return [
            'total_assignments' => $total,
            'total_conversions' => $conversions->count(),
            'overall_rate' => $total > 0 ? round(($conversions->count() / $total) * 100, 2) : 0,
            'variants' => $variantStats,
        ];
    }
}
