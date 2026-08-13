<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR Code — {{ $person->full_name }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white">
    <div class="no-print flex items-center justify-between border-b border-slate-200 px-6 py-4">
        <p class="text-sm font-semibold text-slate-600">{{ config('app.name', 'QR Attendance') }}</p>
        <button onclick="window.print()" class="rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-700">
            Print QR Code
        </button>
    </div>

    <div class="flex min-h-[calc(100vh-65px)] items-center justify-center p-8 print-area">
        <div class="print-card w-full max-w-md rounded-2xl border border-slate-200 p-8 text-center shadow-sm">
            <p class="mb-1 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">QR Attendance System</p>
            <h1 class="mb-6 text-xl font-extrabold text-slate-900">{{ $person->full_name }}</h1>
            <div class="mx-auto w-fit rounded-xl border border-slate-100 p-3">
                @include('partials.qr-code', ['person' => $person, 'size' => 340, 'class' => 'block h-64 w-64'])
            </div>
            <p class="mt-6 font-mono text-[10px] text-slate-400">{{ $person->qr_code }}</p>
            <p class="mt-2 text-[11px] text-slate-500">Scan this code to record your attendance.</p>
        </div>
    </div>
</body>
</html>