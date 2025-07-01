<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\House;
use App\Models\Property;
use App\Models\News;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
{
    $stats = [
        'agents' => Agent::count(),
        'houses' => House::count(),
        'news' => News::count(),
        'unreadContacts' => Contact::count(),
    ];

    $recentContacts = Contact::latest()->take(5)->get();
 

    return view('admin.dashboard', compact('stats', 'recentContacts'));
}
}
