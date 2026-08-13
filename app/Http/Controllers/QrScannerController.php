<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Person;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class QrScannerController extends Controller
{
    public function index()
    {
        return view('scanner');
    }

    /**
     * Handle a QR code scan and record attendance for the current date.
     *
     * Returns a JSON response consumed by the scanner page.
     */
    public function scan(Request $request)
    {
        $data = $request->validate([
            'qr_code' => ['required', 'string', 'max:255'],
        ]);

        $person = Person::query()->where('qr_code', $data['qr_code'])->first();

        if (! $person) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Invalid QR code. No person is associated with this code.',
            ], 422);
        }

        $date = now()->toDateString();

        $existing = Attendance::query()
            ->where('person_id', $person->id)
            ->whereDate('attendance_date', $date)
            ->first();

        if ($existing) {
            return response()->json([
                'status' => 'already',
                'message' => $person->full_name . ' has already been marked PRESENT today.',
                'person' => [
                    'name' => $person->full_name,
                    'scanned_at' => $existing->scanned_at->format('g:i A'),
                ],
            ]);
        }

        try {
            $attendance = Attendance::create([
                'person_id' => $person->id,
                'attendance_date' => $date,
                'scanned_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            // Concurrent duplicate scan — the unique index guarded us.
            $existing = Attendance::query()
                ->where('person_id', $person->id)
                ->whereDate('attendance_date', $date)
                ->first();

            return response()->json([
                'status' => 'already',
                'message' => $person->full_name . ' has already been marked PRESENT today.',
                'person' => [
                    'name' => $person->full_name,
                    'scanned_at' => $existing?->scanned_at?->format('g:i A'),
                ],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Attendance Recorded for ' . $person->full_name . '.',
            'person' => [
                'name' => $person->full_name,
                'date' => $attendance->attendance_date->format('F d, Y'),
                'time' => $attendance->scanned_at->format('g:i A'),
            ],
        ]);
    }
}
