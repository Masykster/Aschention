<?php

namespace App\Policies;

use App\Models\Pipeline;
use App\Models\User;

class PipelinePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('settings.access');
    }

    public function view(User $user, Pipeline $pipeline): bool
    {
        return $user->hasPermissionTo('settings.access');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('settings.pipelines');
    }

    public function update(User $user, Pipeline $pipeline): bool
    {
        return $user->hasPermissionTo('settings.pipelines');
    }

    public function delete(User $user, Pipeline $pipeline): bool
    {
        return $user->hasPermissionTo('settings.pipelines');
    }
}
