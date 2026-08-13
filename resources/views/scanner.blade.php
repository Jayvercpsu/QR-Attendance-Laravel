@extends('layouts.app')

@section('title', 'QR Scanner')
@section('subtitle', 'Scan a person\'s QR code to record today\'s attendance')

@push('styles')
    <style>
        .corner {
            position: absolute;
            width: 44px;
            height: 44px;
            border: 4px solid #338dff;
            pointer-events: none;
        }
        .corner-tl { top: -6px; left: -6px; border-right: 0; border-bottom: 0; border-top-left-radius: 16px; }
        .corner-tr { top: -6px; right: -6px; border-left: 0; border-bottom: 0; border-top-right-radius: 16px; }
        .corner-bl { bottom: -6px; left: -6px; border-right: 0; border-top: 0; border-bottom-left-radius: 16px; }
        .corner-br { bottom: -6px; right: -6px; border-left: 0; border-top: 0; border-bottom-right-radius: 16px; }
    </style>
@endpush

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
        {{-- Scanner --}}
        <div class="lg:col-span-3">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Camera Scanner</h2>
                        <p class="text-xs text-slate-400">Align the QR code inside the frame — attendance is recorded automatically.</p>
                    </div>
                    <span id="scanner-status" class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                        Camera idle
                    </span>
                </div>

                <div class="px-6 py-6">
                    <div id="camera-controls" class="flex flex-col items-center py-10 text-center">
                        <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">
                            <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-800">Camera not started</h3>
                        <p class="mt-1 max-w-sm text-xs text-slate-400">Grant camera access when prompted. Works on phones and computers with a webcam.</p>
                        <button id="start-camera-btn" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-brand-600/30 transition hover:from-brand-500 hover:to-brand-600 active:scale-[0.98]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z"/></svg>
                            Start Camera
                        </button>
                    </div>

                    <div id="scanner-wrap" class="relative mx-auto hidden max-w-md">
                        <div class="scan-frame relative overflow-hidden rounded-2xl bg-slate-950 p-1.5">
                            <div id="qr-reader"></div>
                            <div class="pointer-events-none absolute inset-2">
                                <div class="scanline"></div>
                                <div class="corner corner-tl"></div>
                                <div class="corner corner-tr"></div>
                                <div class="corner corner-bl"></div>
                                <div class="corner corner-br"></div>
                            </div>
                        </div>
                        <p class="mt-3 text-center text-xs font-medium text-slate-400">
                            Hold steady — the frame flashes when a QR code is detected.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Result + info --}}
        <div class="space-y-6 lg:col-span-2">
            <div id="scan-result" class="hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <span data-result-icon class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-emerald-50"></span>
                    <div class="min-w-0 flex-1">
                        <h3 id="result-name" class="truncate text-lg font-bold text-slate-900"></h3>
                        <span id="result-status" class="mt-1 inline-flex"></span>
                    </div>
                </div>
                <p id="result-meta" class="mt-4 rounded-xl bg-slate-50 p-3 text-sm text-slate-600"></p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-slate-500">How it works</h3>
                <ol class="space-y-4">
                    @php
                        $steps = [
                            ['title' => 'Open the camera', 'text' => 'Tap Start Camera and allow access when the browser asks.'],
                            ['title' => 'Scan a QR code', 'text' => 'Hold a person\'s QR code in front of the frame.'],
                            ['title' => 'Attendance recorded', 'text' => 'The person is marked PRESENT for today automatically.'],
                            ['title' => 'Prevents duplicates', 'text' => 'Scanning the same code again on the same day is ignored.'],
                        ];
                    @endphp
                    @foreach ($steps as $i => $step)
                        <li class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">{{ $i + 1 }}</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-700">{{ $step['title'] }}</p>
                                <p class="text-xs text-slate-400">{{ $step['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>
                    <div>
                        <p class="text-sm font-bold text-slate-800">Tip</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            If the camera won't start, allow camera access for this site in your browser settings, then tap <span class="font-semibold">Try Again</span>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/scanner.js')
@endpush