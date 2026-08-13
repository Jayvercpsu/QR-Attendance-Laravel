<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Models\Person;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function index(Request $request, AttendanceService $service)
    {
        $date = $request->query('date', now()->toDateString());
        $search = trim($request->query('search', ''));
        $status = $request->query('status', 'all');

        try {
            $date = Carbon::parse($date)->toDateString();
        } catch (\Throwable) {
            $date = now()->toDateString();
        }

        $report = $service->reportFor($date);

        if ($status === 'present' || $status === 'absent') {
            $report = $report->where('status', strtoupper($status));
        }

        if ($search !== '') {
            $report = $report->filter(
                fn (array $row) => str_contains(strtolower($row['person']->full_name), strtolower($search))
            );
        }

        $summary = $service->summaryFor($date);

        $paged = $report->forPage($request->integer('page', 1), 15);

        return view('attendance.index', [
            'date' => $date,
            'summary' => $summary,
            'rows' => $paged,
            'totalRows' => $report->count(),
            'search' => $search,
            'status' => $status,
            'paginator' => new \Illuminate\Pagination\LengthAwarePaginator(
                $paged,
                $report->count(),
                15,
                $request->integer('page', 1),
                ['path' => $request->url(), 'query' => $request->query()]
            ),
        ]);
    }

    public function export(Request $request, AttendanceService $service)
    {
        $date = $request->query('date', now()->toDateString());

        try {
            $date = Carbon::parse($date)->toDateString();
        } catch (\Throwable) {
            $date = now()->toDateString();
        }

        $status = $request->query('status', 'all');
        $search = trim($request->query('search', ''));

        $report = $service->reportFor($date);

        if ($status === 'present' || $status === 'absent') {
            $report = $report->where('status', strtoupper($status));
        }

        if ($search !== '') {
            $report = $report->filter(
                fn (array $row) => str_contains(strtolower($row['person']->full_name), strtolower($search))
            );
        }

        $filename = 'attendance-' . $date . '.xlsx';

        return Excel::download(new AttendanceExport($report, $date), $filename);
    }
}
