<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogArticle;
use App\Models\TeamMember;
use App\Models\Service;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Testimonial;
use App\Models\PageView;

class DashboardController extends Controller
{
    public function index()
    {
        $totalViewsToday = PageView::whereDate('created_at', today())->count();
        $totalViewsMonth = PageView::where('created_at', '>=', now()->startOfMonth())->count();
        $uniqueVisitorsToday = PageView::whereDate('created_at', today())->where('is_unique', true)->count();

        return view('admin.dashboard', [
            'totalPosts' => BlogArticle::count(),
            'publishedPosts' => BlogArticle::where('is_published', true)->count(),
            'draftPosts' => BlogArticle::where('is_published', false)->count(),
            'totalTeam' => TeamMember::count(),
            'totalServices' => Service::count(),
            'totalContacts' => ContactMessage::count(),
            'totalCustomers' => Customer::count(),
            'totalTestimonials' => Testimonial::count(),
            'recentPosts' => BlogArticle::with(['category', 'author'])->latest()->take(5)->get(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
            'totalViewsToday' => $totalViewsToday,
            'totalViewsMonth' => $totalViewsMonth,
            'uniqueVisitorsToday' => $uniqueVisitorsToday,
        ]);
    }
}
