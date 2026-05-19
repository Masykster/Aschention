<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use App\Models\Company;
use App\Models\Deal;
use App\Models\Note;
use App\Models\Task;
use App\Models\Activity;
use App\Models\Team;
use App\Models\Pipeline;
use App\Models\User;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        $team = Team::where('name', 'Acme Corp')->first();
        if (!$team) {
            $this->command->warn('Acme Corp team not found. Run TeamAndUserSeeder first.');
            return;
        }

        $users = User::where('team_id', $team->id)->get();
        $pipeline = Pipeline::where('team_id', $team->id)->first();
        $stages = $pipeline ? $pipeline->stages : collect();

        // 1. Create Companies
        $companies = Company::factory(10)->create([
            'team_id' => $team->id,
            'owner_id' => $users->random()->id,
        ]);

        // 2. Create Contacts and associate with companies
        $contacts = collect();
        foreach ($companies as $company) {
            $companyContacts = Contact::factory(rand(1, 4))->create([
                'team_id' => $team->id,
                'company_id' => $company->id,
                'owner_id' => $users->random()->id,
            ]);
            $contacts = $contacts->merge($companyContacts);
        }

        // Add some standalone contacts
        $standaloneContacts = Contact::factory(5)->create([
            'team_id' => $team->id,
            'company_id' => null,
            'owner_id' => $users->random()->id,
        ]);
        $contacts = $contacts->merge($standaloneContacts);

        // 3. Create Deals
        if ($pipeline && $stages->count() > 0) {
            foreach ($companies->random(7) as $company) {
                Deal::factory(rand(1, 3))->create([
                    'team_id' => $team->id,
                    'company_id' => $company->id,
                    'contact_id' => Contact::where('company_id', $company->id)->inRandomOrder()->first()?->id,
                    'owner_id' => $users->random()->id,
                    'pipeline_id' => $pipeline->id,
                    'stage_id' => $stages->random()->id,
                ]);
            }
        }

        $deals = Deal::where('team_id', $team->id)->get();

        // 4. Create Notes
        // Standalone notes
        Note::factory(4)->create([
            'team_id' => $team->id,
            'owner_id' => $users->random()->id,
        ]);

        // Notes linked to contacts
        foreach ($contacts->random(5) as $contact) {
            Note::factory()->create([
                'team_id' => $team->id,
                'owner_id' => $users->random()->id,
                'contact_id' => $contact->id,
            ]);
        }

        // Notes linked to deals
        foreach ($deals->random(3) as $deal) {
            Note::factory()->create([
                'team_id' => $team->id,
                'owner_id' => $users->random()->id,
                'deal_id' => $deal->id,
            ]);
        }

        // 5. Create Tasks
        // Standalone tasks
        Task::factory(5)->create([
            'team_id' => $team->id,
            'creator_id' => $users->random()->id,
            'assigned_to' => $users->random()->id,
        ]);

        // Tasks linked to contacts
        foreach ($contacts->random(5) as $contact) {
            Task::factory()->create([
                'team_id' => $team->id,
                'creator_id' => $users->random()->id,
                'assigned_to' => $users->random()->id,
                'contact_id' => $contact->id,
            ]);
        }

        // Tasks linked to deals
        foreach ($deals->random(5) as $deal) {
            Task::factory()->create([
                'team_id' => $team->id,
                'creator_id' => $users->random()->id,
                'assigned_to' => $users->random()->id,
                'deal_id' => $deal->id,
            ]);
        }

        // 6. Create Activities

        // Activities linked to contacts
        foreach ($contacts->random(8) as $contact) {
            Activity::factory(rand(1, 3))->create([
                'team_id' => $team->id,
                'owner_id' => $users->random()->id,
                'contact_id' => $contact->id,
            ]);
        }

        // Activities linked to deals
        foreach ($deals->random(5) as $deal) {
            Activity::factory(rand(1, 2))->create([
                'team_id' => $team->id,
                'owner_id' => $users->random()->id,
                'deal_id' => $deal->id,
            ]);
        }
    }
}
