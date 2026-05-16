<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        // Dummy data for scaffolding UI
        return Inertia::render('Dashboard/Index', [
            'total_contacts' => ['count' => 1250, 'change' => '+12%'],
            'total_deals' => ['count' => 45, 'value' => 150000],
            'deals_won_this_month' => ['count' => 12, 'value' => 45000],
            'activities_due_today' => Activity::with(['contact', 'deal'])->limit(5)->get(),
            'deals_by_stage' => [
                'Lead' => 20, 'Meeting' => 15, 'Proposal' => 7, 'Negotiation' => 3
            ],
            'revenue_by_month' => [
                'Jan' => 10000, 'Feb' => 15000, 'Mar' => 22000, 'Apr' => 18000, 'May' => 30000, 'Jun' => 45000
            ],
            'recent_contacts' => Contact::latest()->limit(5)->get(),
            'top_deals' => Deal::where('status', 'open')->orderByDesc('amount')->limit(5)->get(),
        ]);
    }
}
