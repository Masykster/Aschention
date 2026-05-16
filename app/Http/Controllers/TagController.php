<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::where('team_id', auth()->user()->team_id)->orWhereNull('team_id')->get();
        return Inertia::render('Settings/Tags', ['tags' => $tags]);
    }

    public function create() { return redirect()->route('app.tags.index'); }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255', 'color' => 'nullable|string|max:50']);
        Tag::create($data + ['team_id' => auth()->user()->team_id]);
        return back()->with('success', 'Tag created.');
    }

    public function show(Tag $tag) { return redirect()->route('app.tags.index'); }

    public function edit(Tag $tag) { return redirect()->route('app.tags.index'); }

    public function update(Request $request, Tag $tag)
    {
        $tag->update($request->validate(['name' => 'required|string|max:255', 'color' => 'nullable|string|max:50']));
        return back()->with('success', 'Tag updated.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return back()->with('success', 'Tag deleted.');
    }
}
