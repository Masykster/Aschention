<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Contact $contact): bool
    {
        if ($user->hasPermissionTo('contacts.manage')) return true;
        return $contact->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('contacts.create');
    }

    public function update(User $user, Contact $contact): bool
    {
        if ($user->hasPermissionTo('contacts.manage')) return true;
        return $contact->owner_id === $user->id;
    }

    public function delete(User $user, Contact $contact): bool
    {
        return $user->hasPermissionTo('contacts.delete');
    }
}
