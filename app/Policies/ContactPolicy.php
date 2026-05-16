<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['contacts.view_own', 'contacts.view_all']);
    }

    public function view(User $user, Contact $contact): bool
    {
        if ($user->hasPermissionTo('contacts.view_all')) return true;
        return $user->hasPermissionTo('contacts.view_own') && $contact->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('contacts.create');
    }

    public function update(User $user, Contact $contact): bool
    {
        if ($user->hasPermissionTo('contacts.update_all')) return true;
        return $user->hasPermissionTo('contacts.update_own') && $contact->owner_id === $user->id;
    }

    public function delete(User $user, Contact $contact): bool
    {
        if ($user->hasPermissionTo('contacts.delete_all')) return true;
        return $user->hasPermissionTo('contacts.delete_own') && $contact->owner_id === $user->id;
    }

    public function forceDelete(User $user, Contact $contact): bool
    {
        return $user->hasPermissionTo('system.hard_delete');
    }

    public function restore(User $user, Contact $contact): bool
    {
        return $user->hasPermissionTo('system.restore');
    }
}
