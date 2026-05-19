<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class TeamController extends Controller
{
    public function index()
    {
        $team = auth()->user()->team;
        $members = $team
            ? User::where('team_id', $team->id)
                ->with('roles')
                ->get()
                ->map(fn($u) => [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'role' => $u->roles->first()?->name ?? 'sales_user',
                ])
            : collect();

        return Inertia::render('Settings/Team', [
            'team' => $team,
            'members' => $members,
            'currentUserId' => auth()->id(),
            'currentUserRole' => auth()->user()->roles->first()?->name,
        ]);
    }

    public function invite(Request $request)
    {
        $currentRole = auth()->user()->roles->first()?->name;

        $allowedRoles = $currentRole === 'admin'
            ? ['admin', 'manager', 'sales_user']
            : ['sales_user'];

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:' . implode(',', $allowedRoles),
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make('password'), // default password
            'team_id' => auth()->user()->team_id,
        ]);

        $user->assignRole($data['role']);

        return back()->with('success', "Invited {$user->name} as {$data['role']}.");
    }

    public function changeRole(Request $request, User $user)
    {
        $currentRole = auth()->user()->roles->first()?->name;

        // Only admin can change roles
        if ($currentRole !== 'admin') {
            abort(403, 'Only admins can change roles.');
        }

        // Cannot change own admin role
        if ($user->id === auth()->id()) {
            abort(403, 'Cannot change your own role.');
        }

        // Cannot change another admin's role
        if ($user->roles->first()?->name === 'admin') {
            abort(403, 'Cannot change another admin\'s role.');
        }

        $data = $request->validate([
            'role' => 'required|in:admin,manager,sales_user',
        ]);

        $user->syncRoles([$data['role']]);

        return back()->with('success', "Role updated to {$data['role']}.");
    }

    public function remove(User $user)
    {
        $currentRole = auth()->user()->roles->first()?->name;

        if (!in_array($currentRole, ['admin', 'manager'])) {
            abort(403);
        }

        if ($user->id === auth()->id()) {
            abort(403, 'Cannot remove yourself.');
        }

        if ($user->roles->first()?->name === 'admin') {
            abort(403, 'Cannot remove an admin.');
        }

        $user->update(['team_id' => null]);
        $user->syncRoles([]);

        return back()->with('success', "{$user->name} removed from team.");
    }
}
