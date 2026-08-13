@extends('layouts.app')

@section('title', 'Attendance')
@section('subtitle', 'Daily attendance report — PRESENT and ABSENT for ' . \Carbon\Carbon::parse($date)->format('F d, Y'))

@section('content')
    {{-- Filter bar --}}
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <form method="GET" action="{{ route('attendance.index') }}" class="flex flex-col gap-3 lg:flex-row lg:items-end">
            <div class="flex-1">
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-400">Search by name</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="e.g. John Doe"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/15">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-400">Date</label>
                <input type="date" name="date" value="{{ $date }}"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-700 outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/15">
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-400">Status</label>
                <select name="status"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-700 outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/15">
                    <option value="all" @selected($status === 'all')>All</option>
                    <option value="present" @selected($status === 'present')>Present</option>
                    <option value="absent" @selected($status === 'absent')>Absent</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 lg:flex-none">
                    Apply Filters
                </button>
                <a href="{{ route('attendance.index', ['date' => now()->toDateString()]) }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>

        {{-- Summary strip --}}
        <div class="mt-4 grid grid-cols-3 gap-3 border-t border-slate-100 pt-4 sm:gap-4">
            <div class="rounded-xl bg-slate-50 px-4 py-3 text-center">
                <p class="text-xl font-extrabold text-slate-900 sm:text-2xl">{{ $summary['total'] }}</p>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 sm:text-xs">Total</p>
            </div>
            <div class="rounded-xl bg-emerald-50 px-4 py-3 text-center">
                <p class="text-xl font-extrabold text-emerald-600 sm:text-2xl">{{ $summary['present'] }}</p>
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600/70 sm:text-xs">Present</p>
            </div>
            <div class="rounded-xl bg-rose-50 px-4 py-3 text-center">
                <p class="text-xl font-extrabold text-rose-600 sm:text-2xl">{{ $summary['absent'] }}</p>
                <p class="text-[10px] font-bold uppercase tracking-wider text-rose-600/70 sm:text-xs">Absent</p>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daily Report — {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</h2>
                <p class="text-xs text-slate-400">{{ $totalRows }} {{ Str::plural('result', $totalRows) }} found</p>
            </div>
            <a href="{{ route('attendance.export', ['date' => $date, 'search' => $search, 'status' => $status]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-600/30 transition hover:from-emerald-500 hover:to-teal-500 active:scale-[0.98]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                Export Excel
            </a>
        </div>

        @if ($rows->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">
                    <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                </div>
                <p class="text-sm font-semibold text-slate-700">No records match your filters</p>
                <p class="mt-1 max-w-sm text-xs text-slate-400">Try a different search term, date, or status filter.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-3.5">Full Name</th>
                            <th class="px-5 py-3.5">Date</th>
                            <th class="px-5 py-3.5">Scan Time</th>
                            <th class="px-5 py-3.5">QR Reference</th>
                            <th class="px-5 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($rows as $row)
                            @php
                                $person = $row['person'];
                                $attendance = $row['attendance'];
                                $isPresent = $row['status'] === 'PRESENT';
                            @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white {{ $isPresent ? 'bg-gradient-to-br from-emerald-500 to-teal-600' : 'bg-gradient-to-br from-slate-400 to-slate-500' }}">
                                            {{ strtoupper(substr($person->full_name, 0, 1)) }}
                                        </span>
                                        <a href="{{ route('people.show', $person) }}" class="font-semibold text-slate-800 transition hover:text-brand-600">
                                            {{ $person->full_name }}
                                        </a>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-slate-500">{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</td>
                                <td class="px-5 py-4">
                                    @if ($isPresent)
                                        <span class="font-mono text-xs font-semibold text-slate-600">{{ $attendance->scanned_at->format('H:i:s') }}</span>
                                    @else
                                        <span class="text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-[11px] text-slate-500">
                                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                                        #{{ $person->id }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($isPresent)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            PRESENT
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-100 px-2.5 py-1 text-xs font-bold text-rose-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                            ABSENT
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                {{ $paginator->links() }}
            </div>
        @endif
    </div>
@endsection