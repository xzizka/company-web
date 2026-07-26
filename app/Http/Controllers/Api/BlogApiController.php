<?php

namespace App\Http\Controllers\Api;

use App\Models\BlogArticle;
use Illuminate\Http\JsonResponse;

class BlogApiController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = BlogArticle::published()
            ->with(['category', 'author', 'tags'])
            ->paginate(12);

        return response()->json($posts);
    }

    public function show(BlogArticle $post): JsonResponse
    {
        $post->load(['category', 'author', 'tags']);

        return response()->json($post);
    }
}
