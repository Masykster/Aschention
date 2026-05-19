<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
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

    public function test_admin_can_view_notes_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('app.notes.index'));

        $response->assertOk();
    }

    public function test_admin_can_create_note(): void
    {
        $response = $this->actingAs($this->admin)->post(route('app.notes.store'), [
            'title' => 'Test Note',
            'content' => '<p>Hello world</p>',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('notes', ['title' => 'Test Note']);
    }

    public function test_admin_can_delete_note(): void
    {
        $note = Note::factory()->create([
            'team_id' => $this->team->id,
            'owner_id' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('app.notes.destroy', $note));

        $response->assertRedirect();
        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }
}
