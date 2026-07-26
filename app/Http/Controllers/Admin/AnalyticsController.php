<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use App\Models\BlogArticle;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $period = (int) $request->get('period', 30);
        $startDate = now()->subDays($period);

        $totalViews = PageView::where('created_at', '>=', $startDate)->count();
        $uniqueViews = PageView::where('created_at', '>=', $startDate)->where('is_unique', true)->count();

        $dailyViews = PageView::where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total, SUM(is_unique) as unique_views')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topPages = PageView::where('created_at', '>=', $startDate)
            ->selectRaw('url, COUNT(*) as views, SUM(is_unique) as unique_views')
            ->groupBy('url')
            ->orderByDesc('views')
            ->limit(10)
            ->get();

        $deviceStats = PageView::where('created_at', '>=', $startDate)
            ->selectRaw('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->orderByDesc('count')
            ->get();

        $referrerStats = PageView::where('created_at', '>=', $startDate)
            ->whereNotNull('referrer')
            ->where('referrer', '!=', '')
            ->selectRaw('referrer, COUNT(*) as count')
            ->groupBy('referrer')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        $recentViews = PageView::with('user')
            ->where('created_at', '>=', $startDate)
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.analytics.index', compact(
            'totalViews',
            'uniqueViews',
            'dailyViews',
            'topPages',
            'deviceStats',
            'referrerStats',
            'recentViews',
            'period',
        ));
    }

    public function export(Request $request)
    {
        $period = (int) $request->get('period', 30);
        $startDate = now()->subDays($period);

        $views = PageView::where('created_at', '>=', $startDate)
            ->orderBy('created_at')
            ->get();

        $csv = "Date,URL,Page Title,IP Address,Device,Unique\n";

        foreach ($views as $view) {
            $csv .= implode(',', [
                $view->created_at->format('Y-m-d H:i:s'),
                '"' . str_replace('"', '""', $view->url) . '"',
                '"' . str_replace('"', '""', $view->page_title ?? '') . '"',
                $view->ip_address ?? '',
                $view->device_type ?? '',
                $view->is_unique ? 'Yes' : 'No',
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="analytics-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }
}
