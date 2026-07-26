<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogArticle;
use App\Models\TeamMember;
use App\Models\Service;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalPosts' => BlogArticle::count(),
            'publishedPosts' => BlogArticle::where('status', 'published')->count(),
            'draftPosts' => BlogArticle::where('status', 'draft')->count(),
            'totalTeam' => TeamMember::count(),
            'totalServices' => Service::count(),
            'totalContacts' => ContactMessage::count(),
            'totalCustomers' => Customer::count(),
            'totalTestimonials' => Testimonial::count(),
            'recentPosts' => BlogArticle::latest()->take(5)->get(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
