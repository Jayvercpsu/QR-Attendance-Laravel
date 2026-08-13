<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Person;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): self
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_report_marks_unscanned_people_as_absent(): void
    {
        $this->actingAsAdmin();

        $john = Person::factory()->create(['full_name' => 'John Doe']);
        $jane = Person::factory()->create(['full_name' => 'Jane Doe']);

        Attendance::create([
            'person_id' => $john->id,
            'attendance_date' => today()->toDateString(),
            'scanned_at' => now(),
        ]);

        $response = $this->get(route('attendance.index', ['date' => today()->toDateString()]));

        $response->assertOk()
            ->assertSee('John Doe')
            ->assertSee('Jane Doe')
            ->assertSee('PRESENT')
            ->assertSee('ABSENT')
            ->assertSee('1')
            ->assertSee('1');
    }

    public function test_report_respects_selected_date(): void
    {
        $this->actingAsAdmin();

        $person = Person::factory()->create();

        Attendance::create([
            'person_id' => $person->id,
            'attendance_date' => '2026-08-12',
            'scanned_at' => '2026-08-12 08:30:00',
        ]);

        $this->get(route('attendance.index', ['date' => '2026-08-12']))
            ->assertSee('PRESENT');

        $this->get(route('attendance.index', ['date' => '2026-08-13']))
            ->assertSee('ABSENT');
    }

    public function test_search_and_status_filters(): void
    {
        $this->actingAsAdmin();

        Person::factory()->create(['full_name' => 'Alice Present']);
        $bob = Person::factory()->create(['full_name' => 'Bob Absent']);

        Attendance::create([
            'person_id' => $bob->id,
            'attendance_date' => today()->toDateString(),
            'scanned_at' => now(),
        ]);

        $this->get(route('attendance.index', ['search' => 'Alice']))
            ->assertSee('Alice Present')
            ->assertDontSee('Bob Absent');

        $this->get(route('attendance.index', ['status' => 'absent']))
            ->assertSee('Alice Present')
            ->assertDontSee('Bob Absent');

        $this->get(route('attendance.index', ['status' => 'present']))
            ->assertSee('Bob Absent')
            ->assertDontSee('Alice Present');
    }

    public function test_dashboard_shows_summary(): void
    {
        $this->actingAsAdmin();

        $person = Person::factory()->create();

        Attendance::create([
            'person_id' => $person->id,
            'attendance_date' => today()->toDateString(),
            'scanned_at' => now(),
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total People')
            ->assertSee('Attendance Rate');
    }

    public function test_excel_export_downloads_file(): void
    {
        $this->actingAsAdmin();

        Person::factory()->create(['full_name' => 'Export Person']);

        $this->get(route('attendance.export', ['date' => today()->toDateString()]))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}