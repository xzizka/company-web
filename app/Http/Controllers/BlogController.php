<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogArticle::published();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $posts = $query->with(['category', 'author'])->latest()->paginate(9);
        $categories = Category::orderBy('name')->get();
        $authors = Author::all();

        return view('blog.index', compact('posts', 'categories', 'authors'));
    }

    public function show(Request $request, string $slug)
    {
        $post = BlogArticle::where('slug', $slug)->published()->with(['category', 'author', 'tags'])->firstOrFail();
        $post->incrementViews();

        $relatedPosts = BlogArticle::published()
            ->with(['category', 'author'])
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }
}
