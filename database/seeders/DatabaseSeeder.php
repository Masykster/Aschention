<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        $users = \App\Models\User::all();

        // Ensure default pipeline exists
        $pipeline = \App\Models\Pipeline::firstOrCreate(
            ['name' => 'Sales Pipeline']
        );

        $stages = ['Lead', 'Meeting', 'Proposal', 'Negotiation', 'Closed Won'];
        foreach ($stages as $index => $stageName) {
            \App\Models\PipelineStage::firstOrCreate([
                'pipeline_id' => $pipeline->id,
                'name' => $stageName,
            ], [
                'order' => $index,
                'probability' => ($index + 1) * 20,
            ]);
        }
        $stageIds = $pipeline->stages()->pluck('id')->toArray();

        // 20 Companies
        $companies = \App\Models\Company::factory(20)->create();

        // 20 Contacts
        $contacts = \App\Models\Contact::factory(20)->make()->each(function ($contact) use ($companies, $users) {
            $contact->company_id = $companies->random()->id;
            $contact->owner_id = $users->random()->id;
            $contact->save();
        });

        // 20 Deals
        \App\Models\Deal::factory(20)->make()->each(function ($deal) use ($contacts, $companies, $users, $pipeline, $stageIds) {
            $deal->contact_id = $contacts->random()->id;
            $deal->company_id = $companies->random()->id;
            $deal->owner_id = $users->random()->id;
            $deal->pipeline_id = $pipeline->id;
            $deal->stage_id = $stageIds[array_rand($stageIds)];
            $deal->save();
        });

        // 20 Activities
        \App\Models\Activity::factory(20)->make()->each(function ($activity) use ($contacts, $users) {
            $activity->contact_id = $contacts->random()->id;
            $activity->owner_id = $users->random()->id;
            $activity->save();
        });
    }
}
