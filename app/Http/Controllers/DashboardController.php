<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Deal;
use App\Models\Activity;
use App\Models\Task;
use App\Models\PipelineStage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $thirtyDaysAgo = $now->copy()->subDays(30);
        $sixtyDaysAgo = $now->copy()->subDays(60);

        // Contact stats
        $totalContacts = Contact::count();
        $contactsLast30 = Contact::where('created_at', '>=', $thirtyDaysAgo)->count();
        $contactsPrev30 = Contact::whereBetween('created_at', [$sixtyDaysAgo, $thirtyDaysAgo])->count();
        $contactsChangePct = $contactsPrev30 > 0
            ? round((($contactsLast30 - $contactsPrev30) / $contactsPrev30) * 100, 1)
            : ($contactsLast30 > 0 ? 100 : 0);

        // Deal stats
        $openDeals = Deal::where('status', 'open')->count();
        $totalPipelineValue = Deal::where('status', 'open')->sum('amount');

        // Won this month
        $dealsWonMonth = Deal::where('status', 'won')
            ->where('updated_at', '>=', $startOfMonth)
            ->count();
        $revenueWonMonth = Deal::where('status', 'won')
            ->where('updated_at', '>=', $startOfMonth)
            ->sum('amount');

        // Revenue by month (last 6 months)
        $revenueByMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $value = Deal::where('status', 'won')
                ->whereYear('updated_at', $month->year)
                ->whereMonth('updated_at', $month->month)
                ->sum('amount');
            $revenueByMonth[] = [
                'month' => $month->format('M Y'),
                'value' => (float) $value,
            ];
        }

        // Deals by stage
        $dealsByStage = PipelineStage::withCount(['deals' => fn($q) => $q->where('status', 'open')])
            ->withSum(['deals' => fn($q) => $q->where('status', 'open')], 'amount')
            ->orderBy('order')
            ->get()
            ->map(fn($s) => [
                'stage' => $s->name,
                'count' => $s->deals_count,
                'value' => (float) ($s->deals_sum_amount ?? 0),
            ]);

        // Recent contacts
        $recentContacts = Contact::with('company')
            ->latest()
            ->limit(5)
            ->get();

        // Activities due today
        $activitiesToday = Activity::with(['contact', 'owner'])
            ->whereDate('due_date', $now->toDateString())
            ->whereNull('completed_at')
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        // Tasks due today
        $tasksToday = Task::with(['assignedTo'])
            ->whereDate('due_date', $now->toDateString())
            ->whereIn('status', ['todo', 'backlog', 'in_progress'])
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        // Top deals
        $topDeals = Deal::with(['contact', 'stage'])
            ->where('status', 'open')
            ->orderByDesc('amount')
            ->limit(5)
            ->get();

        return Inertia::render('Dashboard/Index', [
            'stats' => [
                'total_contacts' => $totalContacts,
                'contacts_change_pct' => $contactsChangePct,
                'open_deals' => $openDeals,
                'total_pipeline_value' => (float) $totalPipelineValue,
                'deals_won_month' => $dealsWonMonth,
                'revenue_won_month' => (float) $revenueWonMonth,
            ],
            'revenue_by_month' => $revenueByMonth,
            'deals_by_stage' => $dealsByStage,
            'recent_contacts' => $recentContacts,
            'activities_today' => $activitiesToday,
            'tasks_today' => $tasksToday,
            'top_deals' => $topDeals,
        ]);
    }
}
