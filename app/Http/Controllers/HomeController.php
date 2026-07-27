<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\BlogArticle;
use App\Models\CaseStudy;
use App\Models\Customer;
use App\Models\Career;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->orderBy('sort_order')->limit(6)->get();
        $products = Product::active()->orderBy('sort_order')->limit(3)->get();
        $testimonials = Testimonial::active()->featured()->limit(3)->get();
        $blogPosts = BlogArticle::published()->with(['category', 'author'])->limit(3)->get();
        $caseStudies = CaseStudy::published()->limit(2)->get();
        $customers = Customer::active()->limit(8)->get();
        $openPositions = Career::active()->limit(3)->get();

        return view('home', compact(
            'services', 'products', 'testimonials', 'blogPosts',
            'caseStudies', 'customers', 'openPositions'
        ));
    }
}
