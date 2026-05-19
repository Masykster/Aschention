<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user() ? [
                    'id'          => $request->user()->id,
                    'name'        => $request->user()->name,
                    'email'       => $request->user()->email,
                    'avatar'      => $request->user()->avatar_url ?? null,
                    'role'        => $request->user()->roles->first()?->name,
                    'permissions' => $request->user()->getAllPermissions()->pluck('name'),
                    'team'        => [
                        'id'   => $request->user()->team_id ?? null,
                        'name' => $request->user()->team?->name ?? null,
                    ],
                ] : null,
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error'   => $request->session()->get('error'),
            ],
            'notifications' => $request->user() ? [
                'unread_count' => $request->user()->unreadNotifications()->count(),
                'latest'       => $request->user()
                    ->unreadNotifications()
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(fn ($n) => [
                        'id'         => $n->id,
                        'type'       => $n->type,
                        'data'       => $n->data,
                        'created_at' => $n->created_at->diffForHumans(),
                    ]),
            ] : ['unread_count' => 0, 'latest' => []],
        ]);
    }
}
