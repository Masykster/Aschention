<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeamAndUserSeeder extends Seeder
{
    public function run()
    {
        // Create admin first so we can assign them as team owner
        $admin = User::firstOrCreate(
            ['email' => 'admin@aschention.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );
        $admin->syncRoles('admin');

        $team = Team::firstOrCreate(
            ['name' => 'Acme Corp'],
            ['owner_id' => $admin->id]
        );

        $admin->update(['team_id' => $team->id]);

        $manager = User::firstOrCreate(
            ['email' => 'manager@aschention.test'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('password'),
                'team_id' => $team->id,
            ]
        );
        $manager->syncRoles('manager');

        $sales1 = User::firstOrCreate(
            ['email' => 'sales@aschention.test'],
            [
                'name' => 'Sales Representative',
                'password' => Hash::make('password'),
                'team_id' => $team->id,
            ]
        );
        $sales1->syncRoles('sales_user');

        $sales2 = User::firstOrCreate(
            ['email' => 'sales2@aschention.test'],
            [
                'name' => 'Sales Junior',
                'password' => Hash::make('password'),
                'team_id' => $team->id,
            ]
        );
        $sales2->syncRoles('sales_user');
    }
}
