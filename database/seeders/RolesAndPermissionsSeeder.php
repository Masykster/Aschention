<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Contacts
            'contacts.view_own',
            'contacts.view_all',
            'contacts.create',
            'contacts.update_own',
            'contacts.update_all',
            'contacts.delete_own',
            'contacts.delete_all',
            'contacts.export',

            // Companies
            'companies.view',
            'companies.create',
            'companies.update',
            'companies.delete',

            // Deals
            'deals.view_own',
            'deals.view_all',
            'deals.create',
            'deals.update_own',
            'deals.update_all',
            'deals.delete',
            'deals.manage',

            // Activities
            'activities.view_own',
            'activities.view_all',
            'activities.create',
            'activities.update_own',
            'activities.update_all',
            'activities.complete_own',
            'activities.complete_all',
            'activities.delete',

            // Settings
            'settings.access',
            'settings.pipelines',
            'settings.tags',
            'settings.custom_fields',

            // Team
            'team.manage',
            'team.invite',
            'team.remove',
            'team.assign_roles',

            // Reports
            'reports.view',

            // System (super_admin only)
            'system.hard_delete',
            'system.restore',
            'system.audit_logs',
            'system.export_all',
            'system.manage_teams',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // User: own records, read companies, create, basic viewing
        $roleUser = Role::firstOrCreate(['name' => 'user']);
        $roleUser->syncPermissions([
            'contacts.view_own',
            'contacts.create',
            'contacts.update_own',
            'contacts.delete_own',
            'companies.view',
            'companies.create',
            'deals.view_own',
            'deals.create',
            'deals.update_own',
            'activities.view_own',
            'activities.create',
            'activities.update_own',
            'activities.complete_own',
            'reports.view',
        ]);

        // Admin: all team records, settings, team management
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleAdmin->syncPermissions([
            'contacts.view_own', 'contacts.view_all',
            'contacts.create', 'contacts.update_own', 'contacts.update_all',
            'contacts.delete_own', 'contacts.delete_all',
            'contacts.export',
            'companies.view', 'companies.create', 'companies.update', 'companies.delete',
            'deals.view_own', 'deals.view_all',
            'deals.create', 'deals.update_own', 'deals.update_all',
            'deals.delete', 'deals.manage',
            'activities.view_own', 'activities.view_all',
            'activities.create', 'activities.update_own', 'activities.update_all',
            'activities.complete_own', 'activities.complete_all',
            'activities.delete',
            'settings.access', 'settings.pipelines', 'settings.tags', 'settings.custom_fields',
            'team.manage', 'team.invite', 'team.remove', 'team.assign_roles',
            'reports.view',
        ]);

        // Super Admin: everything
        $roleSuperAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $roleSuperAdmin->syncPermissions(Permission::all());

        // Seed users
        $superAdmin = User::firstOrCreate(
            ['email' => 'super@crmify.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('password'), 'role' => 'super_admin']
        );
        $superAdmin->syncRoles('super_admin');

        $admin = User::firstOrCreate(
            ['email' => 'admin@crmify.com'],
            ['name' => 'Admin User', 'password' => bcrypt('password'), 'role' => 'admin']
        );
        $admin->syncRoles('admin');

        $user = User::firstOrCreate(
            ['email' => 'user@crmify.com'],
            ['name' => 'User Account', 'password' => bcrypt('password'), 'role' => 'user']
        );
        $user->syncRoles('user');
    }
}
