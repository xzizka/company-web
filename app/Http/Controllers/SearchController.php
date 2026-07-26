<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use App\Models\Service;
use App\Models\Product;
use App\Models\PricingPlan;
use App\Models\CaseStudy;
use App\Models\Career;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q', '');
        $results = collect();
        $totalResults = 0;

        if (strlen($query) >= 2) {
            $searchTerm = '%' . $query . '%';

            $blogPosts = BlogArticle::where('is_published', true)
                ->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'like', $searchTerm)
                      ->orWhere('excerpt', 'like', $searchTerm)
                      ->orWhere('content', 'like', $searchTerm);
                })
                ->limit(5)
                ->get()
                ->map(fn ($item) => [
                    'type' => 'Blog Post',
                    'title' => $item->title,
                    'description' => $item->excerpt,
                    'url' => route('blog.show', $item->slug),
                    'icon' => 'document-text',
                ]);

            $services = Service::where('is_active', true)
                ->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', $searchTerm)
                      ->orWhere('short_description', 'like', $searchTerm)
                      ->orWhere('description', 'like', $searchTerm);
                })
                ->limit(3)
                ->get()
                ->map(fn ($item) => [
                    'type' => 'Service',
                    'title' => $item->name,
                    'description' => $item->short_description,
                    'url' => route('services.show', $item->slug),
                    'icon' => 'cube',
                ]);

            $products = Product::where('is_active', true)
                ->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', $searchTerm)
                      ->orWhere('tagline', 'like', $searchTerm)
                      ->orWhere('description', 'like', $searchTerm);
                })
                ->limit(3)
                ->get()
                ->map(fn ($item) => [
                    'type' => 'Product',
                    'title' => $item->name,
                    'description' => $item->tagline,
                    'url' => route('products.show', $item->slug),
                    'icon' => 'chip',
                ]);

            $caseStudies = CaseStudy::where('is_published', true)
                ->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'like', $searchTerm)
                      ->orWhere('excerpt', 'like', $searchTerm)
                      ->orWhere('content', 'like', $searchTerm);
                })
                ->limit(3)
                ->get()
                ->map(fn ($item) => [
                    'type' => 'Case Study',
                    'title' => $item->title,
                    'description' => $item->excerpt,
                    'url' => route('case-studies.show', $item->slug),
                    'icon' => 'academic-cap',
                ]);

            $careers = Career::active()
                ->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'like', $searchTerm)
                      ->orWhere('description', 'like', $searchTerm);
                })
                ->limit(3)
                ->get()
                ->map(fn ($item) => [
                    'type' => 'Career',
                    'title' => $item->title,
                    'description' => $item->location ?? 'Remote',
                    'url' => route('careers.show', $item->slug),
                    'icon' => 'briefcase',
                ]);

            $faqs = Faq::where('is_active', true)
                ->where(function ($q) use ($searchTerm) {
                    $q->where('question', 'like', $searchTerm)
                      ->orWhere('answer', 'like', $searchTerm);
                })
                ->limit(3)
                ->get()
                ->map(fn ($item) => [
                    'type' => 'FAQ',
                    'title' => $item->question,
                    'description' => Str::limit(strip_tags($item->answer), 100),
                    'url' => route('faq.index') . '#faq-' . $item->id,
                    'icon' => 'question-mark-circle',
                ]);

            $results = $blogPosts->concat($services)
                ->concat($products)
                ->concat($caseStudies)
                ->concat($careers)
                ->concat($faqs);

            $totalResults = $results->count();
        }

        if ($request->ajax()) {
            return response()->json([
                'results' => $results->values(),
                'total' => $totalResults,
                'query' => $query,
            ]);
        }

        return view('search.index', [
            'query' => $query,
            'results' => $results,
            'totalResults' => $totalResults,
        ]);
    }
}
