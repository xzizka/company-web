<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use App\Models\Customer;

class AboutController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::active()->ordered()->get();
        $customers = Customer::active()->limit(8)->get();

        return view('about', compact('teamMembers', 'customers'));
    }
}
