<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TeamController extends Controller
{
    public function index()
    {
        $team = auth()->user()->team;
        $members = $team ? User::where('team_id', $team->id)->with('roles')->get() : collect();
        return Inertia::render('Settings/Team', ['team' => $team, 'members' => $members]);
    }

    public function create() { return redirect()->route('app.teams.index'); }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $team = Team::create($data + ['owner_id' => auth()->id()]);
        auth()->user()->update(['team_id' => $team->id]);
        return back()->with('success', 'Team created.');
    }

    public function show(Team $team) { return redirect()->route('app.teams.index'); }
    public function edit(Team $team) { return redirect()->route('app.teams.index'); }

    public function update(Request $request, Team $team)
    {
        $team->update($request->validate(['name' => 'required|string|max:255']));
        return back()->with('success', 'Team updated.');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('app.teams.index');
    }
}
