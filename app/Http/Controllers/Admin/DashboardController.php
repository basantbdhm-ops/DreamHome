<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminProject;
use App\Models\NewsletterSubscription;
use App\Models\SiteVisitLead;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'projectCount' => AdminProject::count(),
            'activeProjectCount' => AdminProject::where('is_active', true)->count(),
            'visitCount' => SiteVisitLead::count(),
            'newsletterCount' => NewsletterSubscription::count(),
            'recentVisits' => SiteVisitLead::latest()->take(5)->get(),
        ]);
    }
}
