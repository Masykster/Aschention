<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        if ($user->hasPermissionTo('tasks.manage')) return true;
        return $task->assigned_to === $user->id || $task->creator_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('tasks.create');
    }

    public function update(User $user, Task $task): bool
    {
        if ($user->hasPermissionTo('tasks.manage')) return true;
        return $task->assigned_to === $user->id || $task->creator_id === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        if ($user->hasPermissionTo('tasks.manage')) return true;
        return $task->assigned_to === $user->id || $task->creator_id === $user->id;
    }
}
