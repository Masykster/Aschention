<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\Company;
use App\Models\Deal;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::with(['contact', 'company', 'deal', 'owner'])
            ->whereIn('type', ['call', 'email', 'meeting'])
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->status === 'completed', fn($q) => $q->whereNotNull('completed_at'))
            ->when($request->status === 'pending', fn($q) => $q->whereNull('completed_at'))
            ->when($request->status === 'overdue', fn($q) => $q->whereNull('completed_at')->where('due_date', '<', now()))
            ->where('owner_id', auth()->id())
            ->orderBy('due_date')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Activities/Index', [
            'activities' => $activities,
            'filters' => $request->only(['type', 'status']),
            'contacts' => Contact::select('id', 'first_name', 'last_name')->get(),
            'deals' => Deal::select('id', 'name')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Activities/Create', [
            'contacts' => Contact::select('id', 'first_name', 'last_name')->get(),
            'companies' => Company::select('id', 'name')->get(),
            'deals' => Deal::select('id', 'name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'       => 'required|in:call,email,meeting',
            'subject'    => 'required|string|max:255',
            'body'       => 'nullable|string',
            'due_date'   => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
            'company_id' => 'nullable|exists:companies,id',
            'deal_id'    => 'nullable|exists:deals,id',
        ]);

        $activity = Activity::create($data + ['owner_id' => auth()->id()]);

        if ($data['type'] === 'email' && !empty($data['contact_id'])) {
            $contact = Contact::find($data['contact_id']);
            if ($contact && $contact->email) {
                \Illuminate\Support\Facades\Mail::to($contact->email)
                    ->send(new \App\Mail\SimpleEmail($data['subject'], $data['body'] ?? ''));
                $activity->update(['completed_at' => now()]); // Auto-complete sent emails
            }
        }

        return back()->with('success', 'Activity logged.');
    }

    public function show(Activity $activity)
    {
        return Inertia::render('Activities/Show', ['activity' => $activity->load(['contact', 'deal', 'owner'])]);
    }

    public function edit(Activity $activity)
    {
        return Inertia::render('Activities/Edit', ['activity' => $activity]);
    }

    public function update(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'type'       => 'required|in:call,email,meeting',
            'subject'    => 'required|string|max:255',
            'body'       => 'nullable|string',
            'due_date'   => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
        ]);

        $activity->update($data);
        return back()->with('success', 'Activity updated.');
    }

    public function complete(Activity $activity)
    {
        $activity->update(['completed_at' => now()]);
        return back()->with('success', 'Activity completed.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return back()->with('success', 'Activity deleted.');
    }
}
