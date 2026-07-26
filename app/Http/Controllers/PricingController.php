<?php

namespace App\Http\Controllers;

use App\Models\PricingPlan;
use App\Models\Faq;

class PricingController extends Controller
{
    public function index()
    {
        $plans = PricingPlan::active()->orderBy('sort_order')->get();
        $faqs = Faq::active()->orderBy('sort_order')->get()->groupBy('category');

        return view('pricing.index', compact('plans', 'faqs'));
    }
}
