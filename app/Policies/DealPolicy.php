<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

class DealPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['deals.view_own', 'deals.view_all']);
    }

    public function view(User $user, Deal $deal): bool
    {
        if ($user->hasPermissionTo('deals.view_all')) return true;
        return $user->hasPermissionTo('deals.view_own') && $deal->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('deals.create');
    }

    public function update(User $user, Deal $deal): bool
    {
        if ($user->hasPermissionTo('deals.update_all')) return true;
        return $user->hasPermissionTo('deals.update_own') && $deal->owner_id === $user->id;
    }

    public function delete(User $user, Deal $deal): bool
    {
        return $user->hasPermissionTo('deals.delete');
    }

    public function forceDelete(User $user, Deal $deal): bool
    {
        return $user->hasPermissionTo('system.hard_delete');
    }

    public function restore(User $user, Deal $deal): bool
    {
        return $user->hasPermissionTo('system.restore');
    }
}
