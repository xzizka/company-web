<?php

namespace App\Http\Controllers\Api;

use App\Models\TeamMember;
use Illuminate\Http\JsonResponse;

class TeamController extends Controller
{
    public function index(): JsonResponse
    {
        $members = TeamMember::active()
            ->get(['id', 'name', 'role', 'bio', 'avatar', 'linkedin', 'twitter']);

        return response()->json(['data' => $members]);
    }
}
