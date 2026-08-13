<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Person;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(AttendanceService $service, Request $request)
    {
        $date = $request->query('date', now()->toDateString());

        try {
            $date = Carbon::parse($date)->toDateString();
        } catch (\Throwable) {
            $date = now()->toDateString();
        }

        $summary = $service->summaryFor($date);

        $recent = Attendance::query()
            ->with('person')
            ->orderByDesc('scanned_at')
            ->limit(10)
            ->get();

        return view('dashboard', [
            'date' => $date,
            'summary' => $summary,
            'recent' => $recent,
            'totalPeople' => Person::count(),
        ]);
    }
}
