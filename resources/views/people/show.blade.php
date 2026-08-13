@extends('layouts.app')

@section('title', $person->full_name)
@section('subtitle', 'Person details & permanent QR code')
@section('back-url', route('people.index'))

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- QR card --}}
        <div class="lg:col-span-1">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">QR Code</h2>
                </div>
                <div class="flex flex-col items-center px-6 py-8">
                    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-inner ring-1 ring-slate-100 print-card">
                        @include('partials.qr-code', ['person' => $person, 'size' => 260, 'class' => 'block h-auto w-56 rounded-lg sm:w-60'])
                    </div>
                    <p class="mt-5 text-center font-mono text-[11px] text-slate-400">
                        {{ $person->qr_code }}
                    </p>
                    <div class="mt-5 flex w-full flex-col gap-2.5 sm:flex-row">
                        <a href="{{ route('people.qr.download', $person) }}"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-brand-600/30 transition hover:from-brand-500 hover:to-brand-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            Download QR
                        </a>
                        <a href="{{ route('people.qr.print', $person) }}" target="_blank"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Z"/></svg>
                            Print
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Person info + history --}}
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-xl font-bold text-white">
                            {{ strtoupper(substr($person->full_name, 0, 1)) }}
                        </span>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">{{ $person->full_name }}</h2>
                            <p class="text-xs text-slate-400">Registered {{ $person->created_at->format('F d, Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('people.edit', $person) }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Edit Name
                        </a>
                        <form id="delete-person-{{ $person->id }}" method="POST" action="{{ route('people.destroy', $person) }}">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button"
                            data-confirm-form="delete-person-{{ $person->id }}"
                            data-confirm-title="Delete Person?"
                            data-confirm-message="Are you sure you want to delete {{ $person->full_name }}? This action cannot be undone."
                            data-confirm-text="Delete"
                            class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-rose-600/30 transition hover:bg-rose-700">
                            Delete
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 px-6 py-6 sm:grid-cols-3">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-2xl font-extrabold text-slate-900">{{ $person->attendances_count }}</p>
                        <p class="text-xs font-medium text-slate-500">Total scans</p>
                    </div>
                    <div class="rounded-xl bg-emerald-50 p-4">
                        <p class="text-2xl font-extrabold text-emerald-600">{{ $person->attendances()->whereDate('attendance_date', today())->count() }}</p>
                        <p class="text-xs font-medium text-slate-500">Present today</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-2xl font-extrabold text-slate-900">{{ \App\Models\Attendance::where('person_id', $person->id)->distinct('attendance_date')->count('attendance_date') }}</p>
                        <p class="text-xs font-medium text-slate-500">Days attended</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500">Attendance History</h3>
                </div>
                @php
                    $history = $person->attendances()->orderByDesc('attendance_date')->limit(12)->get();
                @endphp
                @if ($history->isEmpty())
                    <div class="flex flex-col items-center px-6 py-14 text-center">
                        <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100">
                            <svg class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700">No attendance recorded yet</p>
                        <p class="mt-1 text-xs text-slate-400">This person will appear as ABSENT until they scan their QR code.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/60 text-xs font-bold uppercase tracking-wider text-slate-400">
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Scan Time</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach ($history as $att)
                                    <tr class="transition hover:bg-slate-50/70">
                                        <td class="px-6 py-3.5 font-medium text-slate-700">{{ $att->attendance_date->format('F d, Y') }}</td>
                                        <td class="px-6 py-3.5 text-slate-500">{{ $att->scanned_at->format('g:i A') }}</td>
                                        <td class="px-6 py-3.5">
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>PRESENT
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection