<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogArticle;
use App\Models\Category;
use App\Models\Author;
use App\Models\Tag;
use App\Traits\HandlesImageUploads;
use App\Events\BlogArticlePublished;
use Illuminate\Http\Request;

class AdminBlogController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $articles = BlogArticle::with(['category', 'author'])
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->orderByDesc('created_at')
            ->paginate(20);

        $categories = Category::orderBy('name')->get();

        return view('admin.blog.index', compact('articles', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        $authors = Author::active()->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.blog.create', compact('categories', 'authors', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_articles,slug',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:1000',
            'featured_image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category_id' => 'nullable|exists:categories,id',
            'author_id' => 'nullable|exists:authors,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'reading_time' => 'nullable|integer|min:1',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'status' => 'nullable|string|in:draft,published,scheduled',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $this->processUploadedImage(
                $request->file('featured_image'),
                'blog'
            );
        }

        if ($request->filled('scheduled_at')) {
            $validated['status'] = 'scheduled';
            $validated['scheduled_at'] = $request->scheduled_at;
        } elseif (empty($validated['status'])) {
            $validated['status'] = 'draft';
        }

        $article = BlogArticle::create($validated);

        if (!empty($tags)) {
            $article->tags()->sync($tags);
        }

        if ($article->is_published && $article->published_at) {
            BlogArticlePublished::dispatch($article, 'created');
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog article created successfully.');
    }

    public function show(BlogArticle $article)
    {
        $article->load(['category', 'author', 'tags']);
        return view('admin.blog.show', compact('article'));
    }

    public function edit(BlogArticle $article)
    {
        $article->load('tags');
        $categories = Category::active()->orderBy('name')->get();
        $authors = Author::active()->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $article->tags->pluck('id')->toArray();

        return view('admin.blog.edit', compact('article', 'categories', 'authors', 'tags', 'selectedTags'));
    }

    public function update(Request $request, BlogArticle $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_articles,slug,' . $article->id,
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:1000',
            'featured_image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category_id' => 'nullable|exists:categories,id',
            'author_id' => 'nullable|exists:authors,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'reading_time' => 'nullable|integer|min:1',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'status' => 'nullable|string|in:draft,published,scheduled',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        if ($request->hasFile('featured_image')) {
            $this->deleteUploadedImage($article->featured_image);
            $validated['featured_image'] = $this->processUploadedImage(
                $request->file('featured_image'),
                'blog'
            );
        }

        if ($request->filled('scheduled_at')) {
            $validated['status'] = 'scheduled';
            $validated['scheduled_at'] = $request->scheduled_at;
        } elseif (empty($validated['status'])) {
            $validated['status'] = 'draft';
        }

        $article->update($validated);
        $article->tags()->sync($tags);

        if ($article->is_published && $article->published_at) {
            BlogArticlePublished::dispatch($article, 'updated');
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog article updated successfully.');
    }

    public function destroy(BlogArticle $article)
    {
        $this->deleteUploadedImage($article->featured_image);
        $article->tags()->detach();
        $article->delete();

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog article deleted successfully.');
    }

    public function restore($article)
    {
        $article = BlogArticle::withTrashed()->findOrFail($article);
        $article->restore();
        $article->tags()->restore();

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog article restored successfully.');
    }
}
