<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscription;
use App\Models\SiteVisitLead;

class LeadController extends Controller
{
    public function visits()
    {
        return view('admin.leads.visits', [
            'leads' => SiteVisitLead::latest()->paginate(20),
        ]);
    }

    public function newsletters()
    {
        return view('admin.leads.newsletters', [
            'subscriptions' => NewsletterSubscription::latest()->paginate(20),
        ]);
    }
}
