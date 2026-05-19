<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Pipeline;
use App\Models\Contact;
use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Deal::class);

        $deals = Deal::with(['stage', 'contact', 'company', 'owner'])
            ->when(!auth()->user()->can('deals.view_all'), fn($q) => $q->where('owner_id', auth()->id()))
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->owner_id, fn($q) => $q->where('owner_id', $request->owner_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Deals/List', [
            'deals' => $deals,
            'filters' => $request->only(['search', 'status', 'owner_id']),
        ]);
    }

    public function board(Request $request)
    {
        $this->authorize('viewAny', Deal::class);
        
        $pipelineId = $request->pipeline_id ?? Pipeline::first()?->id;
        if (!$pipelineId) {
            return redirect()->route('app.deals.index')->with('error', 'No pipeline found.');
        }

        $pipeline = Pipeline::with(['stages.deals' => function($q) {
            $q->with(['contact', 'company', 'owner'])->orderBy('created_at', 'desc');
        }])->findOrFail($pipelineId);

        return Inertia::render('Deals/Board', [
            'pipeline' => $pipeline,
            'pipelines' => Pipeline::select('id', 'name')->get(),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Deal::class);

        return Inertia::render('Deals/Create', [
            'pipelines' => Pipeline::with('stages')->get(),
            'contacts' => Contact::select('id', 'first_name', 'last_name')->get(),
            'companies' => Company::select('id', 'name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Deal::class);

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'amount'      => 'nullable|numeric',
            'currency'    => 'nullable|string|max:10',
            'close_date'  => 'nullable|date',
            'pipeline_id' => 'nullable|exists:pipelines,id',
            'stage_id'    => 'nullable|exists:pipeline_stages,id',
            'contact_id'  => 'nullable|exists:contacts,id',
            'company_id'  => 'nullable|exists:companies,id',
            'probability' => 'nullable|integer|min:0|max:100',
            'owner_id'    => 'nullable|exists:users,id',
        ]);

        $ownerId = $data['owner_id'] ?? auth()->id();
        $deal = Deal::create(array_merge($data, ['owner_id' => $ownerId, 'status' => 'open']));

        if ($deal->owner_id && $deal->owner_id !== auth()->id()) {
            $assignee = \App\Models\User::find($deal->owner_id);
            if ($assignee) {
                $assignee->notify(new \App\Notifications\RecordAssigned('deal', $deal->id, $deal->name, "/app/deals/{$deal->id}", auth()->user()->name));
            }
        }

        return redirect()->route('app.deals.show', $deal)->with('success', 'Deal created.');
    }

    public function show(Deal $deal)
    {
        $this->authorize('view', $deal);

        $deal->load(['stage', 'pipeline', 'contact', 'company', 'owner', 'activities.owner', 'notes.owner', 'tasks.assignedTo']);

        return Inertia::render('Deals/Show', [
            'deal' => $deal,
            'pipelines' => Pipeline::with('stages')->get(),
            'contacts' => Contact::select('id', 'first_name', 'last_name')->get(),
            'companies' => Company::select('id', 'name')->get(),
            'users' => \App\Models\User::select('id', 'name')->get(),
        ]);
    }

    public function edit(Deal $deal)
    {
        $this->authorize('update', $deal);

        return Inertia::render('Deals/Edit', [
            'deal' => $deal,
            'pipelines' => Pipeline::with('stages')->get(),
        ]);
    }

    public function update(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'amount'      => 'nullable|numeric',
            'currency'    => 'nullable|string|max:10',
            'close_date'  => 'nullable|date',
            'pipeline_id' => 'nullable|exists:pipelines,id',
            'stage_id'    => 'nullable|exists:pipeline_stages,id',
            'contact_id'  => 'nullable|exists:contacts,id',
            'company_id'  => 'nullable|exists:companies,id',
            'probability' => 'nullable|integer|min:0|max:100',
            'status'      => 'nullable|in:open,won,lost',
            'lost_reason' => 'nullable|string',
            'owner_id'    => 'nullable|exists:users,id',
        ]);

        $oldOwnerId = $deal->owner_id;
        $deal->update($data);

        if (isset($data['owner_id']) && $data['owner_id'] != $oldOwnerId && $data['owner_id'] !== auth()->id()) {
            $assignee = \App\Models\User::find($data['owner_id']);
            if ($assignee) {
                $assignee->notify(new \App\Notifications\RecordAssigned('deal', $deal->id, $deal->name, "/app/deals/{$deal->id}", auth()->user()->name));
            }
        }

        return back()->with('success', 'Deal updated.');
    }

    public function updateStage(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);

        $request->validate(['stage_id' => 'required|exists:pipeline_stages,id']);
        $deal->update(['stage_id' => $request->stage_id]);

        return back()->with('success', 'Stage updated.');
    }

    public function destroy(Deal $deal)
    {
        $this->authorize('delete', $deal);

        $deal->delete();
        return redirect()->route('app.deals.index')->with('success', 'Deal deleted.');
    }
}
