<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DealTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Team $team;
    protected Pipeline $pipeline;
    protected PipelineStage $stage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->team = Team::create(['name' => 'Test Team', 'owner_id' => 1]);
        $this->admin = User::factory()->create(['team_id' => $this->team->id]);
        $this->admin->assignRole('admin');

        $this->pipeline = Pipeline::create([
            'team_id' => $this->team->id,
            'name' => 'Default',
        ]);
        $this->stage = PipelineStage::create([
            'pipeline_id' => $this->pipeline->id,
            'name' => 'New',
            'position' => 1,
        ]);
    }

    public function test_admin_can_view_deals_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('app.deals.index'));

        $response->assertOk();
    }

    public function test_admin_can_create_deal(): void
    {
        $response = $this->actingAs($this->admin)->post(route('app.deals.store'), [
            'name' => 'Big Deal',
            'amount' => 50000,
            'pipeline_id' => $this->pipeline->id,
            'stage_id' => $this->stage->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('deals', ['name' => 'Big Deal']);
    }

    public function test_admin_can_view_deal_board(): void
    {
        $response = $this->actingAs($this->admin)->get(route('app.deals.board'));

        $response->assertOk();
    }
}
