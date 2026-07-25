<?php

namespace App\Http\Controllers\Api;

use App\Models\BlogArticle;
use Illuminate\Http\JsonResponse;

class BlogController extends Controller
{
    public function index(): JsonResponse
    {
        $articles = BlogArticle::published()
            ->with(['category', 'author'])
            ->latest()
            ->paginate(12);

        return response()->json($articles);
    }

    public function show(string $slug): JsonResponse
    {
        $article = BlogArticle::where('slug', $slug)
            ->published()
            ->with(['category', 'author', 'tags'])
            ->firstOrFail();

        return response()->json($article);
    }
}
