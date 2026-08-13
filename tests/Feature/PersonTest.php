<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): self
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_admin_can_create_person_with_unique_qr_code(): void
    {
        $this->actingAsAdmin();

        $this->post('/people', ['full_name' => 'John Doe'])
            ->assertRedirect();

        $person = Person::where('full_name', 'John Doe')->firstOrFail();

        $this->assertNotNull($person->qr_code);
        $this->assertStringStartsWith('attendance-person:', $person->qr_code);
        $this->assertTrue(Person::where('qr_code', $person->qr_code)->count() === 1);
    }

    public function test_person_full_name_is_required(): void
    {
        $this->actingAsAdmin();

        $this->post('/people', ['full_name' => ''])
            ->assertSessionHasErrors('full_name');
    }

    public function test_person_show_page_displays_qr_code(): void
    {
        $this->actingAsAdmin();

        $person = Person::factory()->create();

        $this->get("/people/{$person->id}")
            ->assertOk()
            ->assertSee($person->full_name)
            ->assertSee('data:image/svg+xml;base64');
    }

    public function test_admin_can_update_person_name(): void
    {
        $this->actingAsAdmin();

        $person = Person::factory()->create();
        $originalQr = $person->qr_code;

        $this->put("/people/{$person->id}", ['full_name' => 'Jane Smith'])
            ->assertRedirect();

        $person->refresh();

        $this->assertEquals('Jane Smith', $person->full_name);
        $this->assertEquals($originalQr, $person->qr_code);
    }

    public function test_admin_can_delete_person(): void
    {
        $this->actingAsAdmin();

        $person = Person::factory()->create();

        $this->delete("/people/{$person->id}")
            ->assertRedirect(route('people.index'));

        $this->assertDatabaseMissing('people', ['id' => $person->id]);
    }

    public function test_guest_cannot_manage_people(): void
    {
        $this->post('/people', ['full_name' => 'Hacker'])
            ->assertRedirect('/login');

        $this->assertDatabaseCount('people', 0);
    }
}