<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;

class ActivityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['activities.view_own', 'activities.view_all']);
    }

    public function view(User $user, Activity $activity): bool
    {
        if ($user->hasPermissionTo('activities.view_all')) return true;
        return $user->hasPermissionTo('activities.view_own') && $activity->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('activities.create');
    }

    public function update(User $user, Activity $activity): bool
    {
        if ($user->hasPermissionTo('activities.update_all')) return true;
        return $user->hasPermissionTo('activities.update_own') && $activity->owner_id === $user->id;
    }

    public function complete(User $user, Activity $activity): bool
    {
        if ($user->hasPermissionTo('activities.complete_all')) return true;
        return $user->hasPermissionTo('activities.complete_own') && $activity->owner_id === $user->id;
    }

    public function delete(User $user, Activity $activity): bool
    {
        return $user->hasPermissionTo('activities.delete');
    }
}
