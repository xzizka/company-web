<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogArticle;
use App\Models\Page;
use App\Models\Service;
use App\Models\Product;
use App\Models\CaseStudy;
use Illuminate\Http\Request;

class SeoAuditController extends Controller
{
    public function index()
    {
        $audit = $this->runAudit();
        return view('admin.seo-audit.index', ['audit' => $audit]);
    }

    protected function runAudit(): array
    {
        $issues = [];
        $score = 100;

        $pages = Page::all();
        foreach ($pages as $page) {
            if (empty($page->meta_title)) {
                $issues[] = ['severity' => 'high', 'type' => 'missing_meta_title', 'model' => 'Page', 'id' => $page->id, 'title' => $page->title];
                $score -= 5;
            }
            if (empty($page->meta_description)) {
                $issues[] = ['severity' => 'medium', 'type' => 'missing_meta_description', 'model' => 'Page', 'id' => $page->id, 'title' => $page->title];
                $score -= 3;
            }
        }

        $articles = BlogArticle::all();
        foreach ($articles as $article) {
            if (empty($article->meta_title)) {
                $issues[] = ['severity' => 'high', 'type' => 'missing_meta_title', 'model' => 'BlogArticle', 'id' => $article->id, 'title' => $article->title];
                $score -= 5;
            }
            if (empty($article->meta_description)) {
                $issues[] = ['severity' => 'medium', 'type' => 'missing_meta_description', 'model' => 'BlogArticle', 'id' => $article->id, 'title' => $article->title];
                $score -= 3;
            }
            if (empty($article->excerpt)) {
                $issues[] = ['severity' => 'low', 'type' => 'missing_excerpt', 'model' => 'BlogArticle', 'id' => $article->id, 'title' => $article->title];
                $score -= 1;
            }
        }

        $services = Service::all();
        foreach ($services as $service) {
            if (empty($service->meta_title)) {
                $issues[] = ['severity' => 'high', 'type' => 'missing_meta_title', 'model' => 'Service', 'id' => $service->id, 'title' => $service->title];
                $score -= 5;
            }
        }

        $caseStudies = CaseStudy::all();
        foreach ($caseStudies as $cs) {
            if (empty($cs->meta_title)) {
                $issues[] = ['severity' => 'high', 'type' => 'missing_meta_title', 'model' => 'CaseStudy', 'id' => $cs->id, 'title' => $cs->title];
                $score -= 5;
            }
        }

        $summary = [
            'total_issues' => count($issues),
            'high' => count(array_filter($issues, fn ($i) => $i['severity'] === 'high')),
            'medium' => count(array_filter($issues, fn ($i) => $i['severity'] === 'medium')),
            'low' => count(array_filter($issues, fn ($i) => $i['severity'] === 'low')),
        ];

        return [
            'score' => max(0, $score),
            'issues' => $issues,
            'summary' => $summary,
            'checked_at' => now()->toIso8601String(),
        ];
    }
}
