<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PipelineSettingsController extends Controller
{
    public function index()
    {
        $pipelines = Pipeline::with('stages')->where('team_id', auth()->user()->team_id)->get();
        return Inertia::render('Settings/Pipeline', ['pipelines' => $pipelines]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'is_default' => 'boolean',
        ]);
        Pipeline::create($data + ['team_id' => auth()->user()->team_id]);
        return back()->with('success', 'Pipeline created.');
    }

    public function update(Request $request, Pipeline $pipeline)
    {
        $pipeline->update($request->validate(['name' => 'required|string|max:255']));
        return back()->with('success', 'Pipeline updated.');
    }

    public function destroy(Pipeline $pipeline)
    {
        $pipeline->delete();
        return back()->with('success', 'Pipeline deleted.');
    }

    public function addStage(Request $request, Pipeline $pipeline)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'probability' => 'nullable|integer|min:0|max:100',
            'color'       => 'nullable|string|max:50',
            'order'       => 'nullable|integer',
        ]);

        $pipeline->stages()->create($data);

        return back()->with('success', 'Stage created.');
    }

    public function deleteStage(PipelineStage $stage)
    {
        $stage->delete();
        return back()->with('success', 'Stage deleted.');
    }

    public function reorderStage(Request $request, PipelineStage $stage)
    {
        $direction = $request->validate(['direction' => 'required|in:up,down'])['direction'];

        $siblings = PipelineStage::where('pipeline_id', $stage->pipeline_id)
            ->orderBy('order')
            ->get();

        $currentIndex = $siblings->search(fn($s) => $s->id === $stage->id);
        $swapIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;

        if ($swapIndex >= 0 && $swapIndex < $siblings->count()) {
            $swapStage = $siblings[$swapIndex];
            $tempOrder = $stage->order;
            $stage->update(['order' => $swapStage->order]);
            $swapStage->update(['order' => $tempOrder]);
        }

        return back();
    }
}
