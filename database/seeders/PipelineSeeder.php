<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pipeline;
use App\Models\Team;

class PipelineSeeder extends Seeder
{
    public function run()
    {
        $team = Team::where('name', 'Acme Corp')->first();
        if (!$team) {
            $this->command->warn('Acme Corp team not found. Run TeamAndUserSeeder first.');
            return;
        }

        $pipeline = Pipeline::firstOrCreate(
            ['name' => 'Sales Pipeline', 'team_id' => $team->id],
            ['is_default' => true]
        );

        $stages = [
            ['name' => 'Lead', 'probability' => 10, 'color' => 'bg-slate-100 text-slate-700', 'is_won' => false, 'is_lost' => false],
            ['name' => 'Meeting', 'probability' => 20, 'color' => 'bg-blue-100 text-blue-700', 'is_won' => false, 'is_lost' => false],
            ['name' => 'Proposal', 'probability' => 50, 'color' => 'bg-indigo-100 text-indigo-700', 'is_won' => false, 'is_lost' => false],
            ['name' => 'Negotiation', 'probability' => 80, 'color' => 'bg-amber-100 text-amber-700', 'is_won' => false, 'is_lost' => false],
            ['name' => 'Won', 'probability' => 100, 'color' => 'bg-green-100 text-green-700', 'is_won' => true, 'is_lost' => false],
            ['name' => 'Lost', 'probability' => 0, 'color' => 'bg-red-100 text-red-700', 'is_won' => false, 'is_lost' => true],
        ];

        foreach ($stages as $index => $stageData) {
            $pipeline->stages()->firstOrCreate(
                ['name' => $stageData['name']],
                array_merge($stageData, ['order' => $index + 1])
            );
        }
    }
}
