<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrScannerTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): self
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_scan_records_attendance_for_today(): void
    {
        $this->actingAsAdmin();

        $person = Person::factory()->create();

        $response = $this->postJson('/qr-scanner/scan', ['qr_code' => $person->qr_code]);

        $response->assertOk()
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('person.name', $person->full_name);

        $this->assertDatabaseHas('attendances', [
            'person_id' => $person->id,
        ]);

        $this->assertTrue(
            \App\Models\Attendance::where('person_id', $person->id)
                ->whereDate('attendance_date', now()->toDateString())
                ->exists()
        );
    }

    public function test_duplicate_scan_same_day_is_not_recorded_twice(): void
    {
        $this->actingAsAdmin();

        $person = Person::factory()->create();

        $this->postJson('/qr-scanner/scan', ['qr_code' => $person->qr_code])->assertOk();

        $response = $this->postJson('/qr-scanner/scan', ['qr_code' => $person->qr_code]);

        $response->assertOk()
            ->assertJson(['status' => 'already']);

        $this->assertDatabaseCount('attendances', 1);
    }

    public function test_invalid_qr_code_returns_error(): void
    {
        $this->actingAsAdmin();

        $this->postJson('/qr-scanner/scan', ['qr_code' => 'not-a-real-code'])
            ->assertStatus(422)
            ->assertJson(['status' => 'invalid']);
    }

    public function test_qr_code_is_required(): void
    {
        $this->actingAsAdmin();

        $this->postJson('/qr-scanner/scan', [])
            ->assertStatus(422);
    }

    public function test_guest_cannot_scan(): void
    {
        $person = Person::factory()->create();

        $this->postJson('/qr-scanner/scan', ['qr_code' => $person->qr_code])
            ->assertUnauthorized();

        $this->assertDatabaseCount('attendances', 0);
    }
}