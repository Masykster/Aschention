<?php

namespace App\Http\Controllers;

use App\Models\PipelineStage;
use Illuminate\Http\Request;

class PipelineStageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'pipeline_id' => 'required|exists:pipelines,id',
            'name'        => 'required|string|max:255',
            'probability' => 'nullable|integer|min:0|max:100',
            'color'       => 'nullable|string|max:50',
            'order'       => 'nullable|integer',
        ]);

        PipelineStage::create($data);

        return back()->with('success', 'Stage created.');
    }

    public function update(Request $request, PipelineStage $pipelineStage)
    {
        $pipelineStage->update($request->validate([
            'name'        => 'required|string|max:255',
            'probability' => 'nullable|integer|min:0|max:100',
            'color'       => 'nullable|string|max:50',
            'is_won'      => 'boolean',
            'is_lost'     => 'boolean',
        ]));

        return back()->with('success', 'Stage updated.');
    }

    public function reorder(Request $request, PipelineStage $pipelineStage)
    {
        $direction = $request->validate(['direction' => 'required|in:up,down'])['direction'];

        $siblings = PipelineStage::where('pipeline_id', $pipelineStage->pipeline_id)
            ->orderBy('order')
            ->get();

        $currentIndex = $siblings->search(fn($s) => $s->id === $pipelineStage->id);

        $swapIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;

        if ($swapIndex >= 0 && $swapIndex < $siblings->count()) {
            $swapStage = $siblings[$swapIndex];
            $tempOrder = $pipelineStage->order;
            $pipelineStage->update(['order' => $swapStage->order]);
            $swapStage->update(['order' => $tempOrder]);
        }

        return back();
    }

    public function destroy(PipelineStage $pipelineStage)
    {
        $pipelineStage->delete();
        return back()->with('success', 'Stage deleted.');
    }
}
