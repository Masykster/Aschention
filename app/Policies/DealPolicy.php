<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

class DealPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Deal $deal): bool
    {
        if ($user->hasPermissionTo('deals.manage')) return true;
        return $deal->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('deals.create');
    }

    public function update(User $user, Deal $deal): bool
    {
        if ($user->hasPermissionTo('deals.manage')) return true;
        return $deal->owner_id === $user->id;
    }

    public function delete(User $user, Deal $deal): bool
    {
        if ($user->hasPermissionTo('deals.manage')) return true;
        return $deal->owner_id === $user->id;
    }
}
