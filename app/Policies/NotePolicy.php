<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Note $note): bool
    {
        if ($user->hasPermissionTo('notes.manage')) return true;
        return $note->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('notes.create');
    }

    public function update(User $user, Note $note): bool
    {
        if ($user->hasPermissionTo('notes.manage')) return true;
        return $note->owner_id === $user->id;
    }

    public function delete(User $user, Note $note): bool
    {
        if ($user->hasPermissionTo('notes.manage')) return true;
        return $note->owner_id === $user->id;
    }
}
