<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index()
    {
        $services = Service::active()->orderBy('sort_order')->get();
        return view('services.index', compact('services'));
    }

    public function show(Request $request, string $slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        $relatedServices = Service::active()->where('id', '!=', $service->id)->limit(3)->get();

        return view('services.show', compact('service', 'relatedServices'));
    }
}
