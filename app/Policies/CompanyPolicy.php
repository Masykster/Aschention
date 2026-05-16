<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['companies.view', 'companies.create']);
    }

    public function view(User $user, Company $company): bool
    {
        return $user->hasPermissionTo('companies.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('companies.create');
    }

    public function update(User $user, Company $company): bool
    {
        return $user->hasPermissionTo('companies.update');
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->hasPermissionTo('companies.delete');
    }

    public function forceDelete(User $user, Company $company): bool
    {
        return $user->hasPermissionTo('system.hard_delete');
    }

    public function restore(User $user, Company $company): bool
    {
        return $user->hasPermissionTo('system.restore');
    }
}
