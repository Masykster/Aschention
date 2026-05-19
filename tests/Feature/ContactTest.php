<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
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

    public function test_admin_can_view_contacts_index(): void
    {
        $contact = Contact::factory()->create([
            'team_id' => $this->team->id,
            'owner_id' => $this->admin->id,
            'company_id' => null,
        ]);

        $response = $this->actingAs($this->admin)->get(route('app.contacts.index'));

        $response->assertOk();
    }

    public function test_admin_can_create_contact(): void
    {
        $response = $this->actingAs($this->admin)->post(route('app.contacts.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contacts', ['email' => 'jane@example.com']);
    }

    public function test_admin_can_delete_contact(): void
    {
        $contact = Contact::factory()->create([
            'team_id' => $this->team->id,
            'owner_id' => $this->admin->id,
            'company_id' => null,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('app.contacts.destroy', $contact));

        $response->assertRedirect();
        $this->assertSoftDeleted('contacts', ['id' => $contact->id]);
    }

    public function test_sales_user_sees_only_own_contacts(): void
    {
        $salesUser = User::factory()->create(['team_id' => $this->team->id]);
        $salesUser->assignRole('sales_user');

        // Contact owned by admin
        Contact::factory()->create([
            'team_id' => $this->team->id,
            'owner_id' => $this->admin->id,
            'company_id' => null,
        ]);

        // Contact owned by sales user
        $ownContact = Contact::factory()->create([
            'team_id' => $this->team->id,
            'owner_id' => $salesUser->id,
            'company_id' => null,
        ]);

        $response = $this->actingAs($salesUser)->get(route('app.contacts.index'));

        $response->assertOk();
        // Sales user should only see their own contact
        $page = $response->original->getData()['page']['props']['contacts'];
        $total = is_array($page) ? $page['total'] : $page->total();
        $this->assertEquals(1, $total);
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get(route('app.contacts.index'));

        $response->assertRedirect(route('login'));
    }
}
