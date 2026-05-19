<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create all permissions defined in SPEC.md
        $permissions = [
            'contacts.create',
            'contacts.manage',
            'contacts.delete',
            'contacts.view_all',
            'companies.create',
            'companies.manage',
            'deals.create',
            'deals.manage',
            'deals.view_all',
            'activities.manage',
            'notes.create',
            'notes.manage',
            'tasks.create',
            'tasks.manage',
            'settings.access',
            'team.manage',
            'reports.view',
            'records.hard_delete',
            'users.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // --- Sales User Role ---
        $salesUser = Role::firstOrCreate(['name' => 'sales_user']);
        $salesUser->syncPermissions([
            'contacts.create',
            'companies.create',
            'deals.create',
            'notes.create',
            'tasks.create',
        ]);

        // --- Manager Role ---
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->syncPermissions([
            'contacts.create',
            'contacts.manage',
            'contacts.delete',
            'contacts.view_all',
            'companies.create',
            'companies.manage',
            'deals.create',
            'deals.manage',
            'deals.view_all',
            'activities.manage',
            'notes.create',
            'notes.manage',
            'tasks.create',
            'tasks.manage',
            'settings.access',
            'team.manage',
            'reports.view',
        ]);

        // --- Admin Role ---
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());
    }
}
