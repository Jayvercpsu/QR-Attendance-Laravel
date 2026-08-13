@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Attendance overview for ' . \Carbon\Carbon::parse($date)->format('F d, Y'))

@section('content')
    {{-- Date selector --}}
    <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Attendance Overview</h2>
            <p class="mt-0.5 text-xs text-slate-400">Results are calculated from actual QR scans on the selected date.</p>
        </div>
        <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
            <div class="relative">
                <input type="date" name="date" value="{{ $date }}"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-700 outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/15 sm:w-auto">
            </div>
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                View
            </button>
        </form>
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Total people --}}
        <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total People</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $summary['total'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">Registered with QR codes</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 transition group-hover:bg-slate-200">
                    <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Present --}}
        <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Present</p>
                    <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $summary['present'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">Scanned their QR on {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 transition group-hover:bg-emerald-200">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Absent --}}
        <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Absent</p>
                    <p class="mt-2 text-3xl font-extrabold text-rose-600">{{ $summary['absent'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">No scan record for this date</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-100 transition group-hover:bg-rose-200">
                    <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Rate --}}
        <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Attendance Rate</p>
                    <p class="mt-2 text-3xl font-extrabold text-brand-600">{{ $summary['rate'] }}%</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $summary['present'] }} of {{ $summary['total'] }} present</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-100 transition group-hover:bg-brand-200">
                    <svg class="h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Progress bar --}}
    <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-2 flex items-center justify-between text-xs font-semibold">
            <span class="text-slate-500">Present vs Absent on {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</span>
            <span class="text-slate-400">{{ $summary['present'] }} / {{ $summary['total'] }}</span>
        </div>
        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all duration-700" style="width: {{ $summary['rate'] }}%"></div>
        </div>
        <div class="mt-3 flex flex-wrap gap-4 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>{{ $summary['present'] }} present</span>
            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>{{ $summary['absent'] }} absent</span>
        </div>
    </div>

    {{-- Recent attendance --}}
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Recent Scans</h2>
                <p class="text-xs text-slate-400">Latest attendance records across all dates</p>
            </div>
            <a href="{{ route('attendance.index', ['date' => $date]) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-600 transition hover:text-brand-800">
                View all
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        @if ($recent->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">
                    <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </div>
                <p class="text-sm font-semibold text-slate-700">No scans yet</p>
                <p class="mt-1 max-w-sm text-xs text-slate-400">Once people scan their QR codes, their attendance records will appear here.</p>
                <a href="{{ route('scanner.index') }}" class="mt-4 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-brand-600/30 transition hover:from-brand-500 hover:to-brand-600">
                    Open QR Scanner
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-3">Person</th>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-5 py-3">Scan Time</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($recent as $attendance)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-xs font-bold text-white">
                                            {{ strtoupper(substr($attendance->person->full_name, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-slate-800">{{ $attendance->person->full_name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-500">{{ $attendance->attendance_date->format('M d, Y') }}</td>
                                <td class="px-5 py-3.5 text-slate-500">{{ $attendance->scanned_at->format('g:i A') }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        PRESENT
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection