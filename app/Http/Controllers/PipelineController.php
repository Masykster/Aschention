<?php

namespace App\Http\Controllers;

use App\Models\Pipeline;
use App\Models\Deal;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PipelineController extends Controller
{
    public function index()
    {
        $pipelines = Pipeline::with(['stages' => fn($q) => $q->orderBy('order')])->get();
        return Inertia::render('Settings/Pipeline', ['pipelines' => $pipelines]);
    }

    public function board(Pipeline $pipeline)
    {
        $pipeline->load(['stages.deals' => fn($q) => $q->with(['contact', 'company', 'owner'])->latest()]);

        return Inertia::render('Deals/Board', [
            'pipeline' => $pipeline,
            'pipelines' => Pipeline::select('id', 'name')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Pipelines/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $pipeline = Pipeline::create($data + ['team_id' => auth()->user()->team_id]);
        return redirect()->route('app.pipelines.index')->with('success', 'Pipeline created.');
    }

    public function show(Pipeline $pipeline)
    {
        return redirect()->route('app.pipelines.board', $pipeline);
    }

    public function edit(Pipeline $pipeline)
    {
        return Inertia::render('Pipelines/Edit', ['pipeline' => $pipeline->load('stages')]);
    }

    public function update(Request $request, Pipeline $pipeline)
    {
        $pipeline->update($request->validate(['name' => 'required|string|max:255']));
        return back()->with('success', 'Pipeline updated.');
    }

    public function destroy(Pipeline $pipeline)
    {
        $pipeline->delete();
        return redirect()->route('app.pipelines.index')->with('success', 'Pipeline deleted.');
    }
}
