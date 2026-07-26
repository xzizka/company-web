<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;

class AdminTeamController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $members = TeamMember::query()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderBy('sort_order')
            ->paginate(20);

        return view('admin.team.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'avatar' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'linkedin' => 'nullable|url|max:500',
            'twitter' => 'nullable|url|max:500',
            'email' => 'nullable|email|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->processUploadedImage(
                $request->file('avatar'),
                'team',
                800
            );
        }

        TeamMember::create($validated);

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Team member added successfully.');
    }

    public function show(TeamMember $teamMember)
    {
        return view('admin.team.show', compact('teamMember'));
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.team.edit', compact('teamMember'));
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'avatar' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'linkedin' => 'nullable|url|max:500',
            'twitter' => 'nullable|url|max:500',
            'email' => 'nullable|email|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('avatar')) {
            $this->deleteUploadedImage($teamMember->avatar);
            $validated['avatar'] = $this->processUploadedImage(
                $request->file('avatar'),
                'team',
                800
            );
        }

        $teamMember->update($validated);

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $teamMember)
    {
        $this->deleteUploadedImage($teamMember->avatar);
        $teamMember->delete();

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Team member removed successfully.');
    }
}
