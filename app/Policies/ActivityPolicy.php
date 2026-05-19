<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;

class ActivityPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Activity $activity): bool
    {
        if ($user->hasPermissionTo('activities.manage')) return true;
        return $activity->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true; // Implied that everyone can create activities
    }

    public function update(User $user, Activity $activity): bool
    {
        if ($user->hasPermissionTo('activities.manage')) return true;
        return $activity->owner_id === $user->id;
    }

    public function delete(User $user, Activity $activity): bool
    {
        if ($user->hasPermissionTo('activities.manage')) return true;
        return $activity->owner_id === $user->id;
    }
}
