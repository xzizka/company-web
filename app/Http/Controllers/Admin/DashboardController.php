<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogArticle;
use App\Models\Page;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Career;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pages' => Page::count(),
            'blog_posts' => BlogArticle::count(),
            'messages' => ContactMessage::count(),
            'unread_messages' => ContactMessage::unread()->count(),
            'subscribers' => NewsletterSubscriber::count(),
            'open_positions' => Career::active()->count(),
        ];

        $recentMessages = ContactMessage::latest()->limit(5)->get();
        $recentPosts = BlogArticle::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'recentPosts'));
    }
}
