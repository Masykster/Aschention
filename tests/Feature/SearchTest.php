<?php

namespace Tests\Feature;

use App\Models\Team;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Team $team;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->team = Team::create(['name' => 'Test Team', 'owner_id' => 1]);
        $this->admin = User::factory()->create(['team_id' => $this->team->id]);
        $this->admin->assignRole('admin');
    }

    public function test_search_requires_at_least_two_characters(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('app.search', ['q' => 'a']));

        $response->assertOk();
        $response->assertJson(['results' => []]);
    }

    public function test_search_returns_results(): void
    {
        \App\Models\Contact::factory()->create([
            'team_id' => $this->team->id,
            'owner_id' => $this->admin->id,
            'company_id' => null,
            'first_name' => 'Zarkov',
            'last_name' => 'Test',
        ]);

        $response = $this->actingAs($this->admin)->getJson(route('app.search', ['q' => 'Zarkov']));

        $response->assertOk();
        $data = $response->json('results');
        $this->assertNotEmpty($data);
        $this->assertEquals('Zarkov Test', $data[0]['title']);
    }

    public function test_search_requires_auth(): void
    {
        $response = $this->getJson(route('app.search', ['q' => 'test']));

        $response->assertUnauthorized();
    }
}
