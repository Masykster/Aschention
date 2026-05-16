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
            'contacts.create',
            'contacts.delete',
            'deals.manage',
            'settings.access',
            'reports.view',
            'team.manage'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $roleMember = Role::firstOrCreate(['name' => 'member']);
        $roleMember->givePermissionTo(['reports.view']);

        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleAdmin->givePermissionTo([
            'contacts.create',
            'contacts.delete',
            'deals.manage',
            'reports.view',
            'team.manage'
        ]);

        $roleSuperAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $roleSuperAdmin->givePermissionTo(Permission::all());

        $superAdmin = User::firstOrCreate([
            'email' => 'super@crmify.com'
        ], [
            'name' => 'Super Admin',
            'password' => bcrypt('password'),
            'role' => 'super_admin'
        ]);
        $superAdmin->assignRole('super_admin');

        $admin = User::firstOrCreate([
            'email' => 'admin@crmify.com'
        ], [
            'name' => 'Admin User',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);
        $admin->assignRole('admin');

        $member = User::firstOrCreate([
            'email' => 'member@crmify.com'
        ], [
            'name' => 'Member User',
            'password' => bcrypt('password'),
            'role' => 'member'
        ]);
        $member->assignRole('member');
    }
}
