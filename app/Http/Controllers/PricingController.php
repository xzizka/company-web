<?php

namespace App\Http\Controllers;

use App\Models\PricingPlan;
use App\Models\Faq;

class PricingController extends Controller
{
    public function index()
    {
        $plans = PricingPlan::active()->ordered()->get();
        $faqs = Faq::active()->ordered()->get()->groupBy('category');

        return view('pricing.index', compact('plans', 'faqs'));
    }
}
