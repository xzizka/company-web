<?php

namespace App\Http\Controllers\Api;

use App\Models\TeamMember;
use Illuminate\Http\JsonResponse;

class TeamApiController extends Controller
{
    public function index(): JsonResponse
    {
        $members = TeamMember::active()->get();

        return response()->json($members);
    }

    public function show(TeamMember $teamMember): JsonResponse
    {
        return response()->json($teamMember);
    }
}
