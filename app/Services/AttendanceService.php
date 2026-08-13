<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Person;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AttendanceService
{
    /**
     * Build the attendance report for a given date for ALL people.
     *
     * People without a scan record on that date are marked ABSENT.
     *
     * @return Collection<int, array{person: Person, attendance: Attendance|null, status: string}>
     */
    public function reportFor(string $date): Collection
    {
        $date = Carbon::parse($date)->toDateString();

        $attendances = Attendance::query()
            ->whereDate('attendance_date', $date)
            ->with('person')
            ->get()
            ->keyBy('person_id');

        return Person::query()
            ->orderBy('full_name')
            ->get()
            ->map(fn (Person $person) => [
                'person' => $person,
                'attendance' => $attendances->get($person->id),
                'status' => $attendances->has($person->id) ? 'PRESENT' : 'ABSENT',
            ]);
    }

    /**
     * @return array{total: int, present: int, absent: int, rate: float}
     */
    public function summaryFor(string $date): array
    {
        $report = $this->reportFor($date);

        $total = $report->count();
        $present = $report->where('status', 'PRESENT')->count();
        $absent = $total - $present;

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'rate' => $total > 0 ? round($present / $total * 100, 1) : 0.0,
        ];
    }
}
