@extends('layouts.app')

@section('title', 'Edit Person')
@section('subtitle', 'Update the person\'s full name — the QR code stays the same')
@section('back-url', route('people.index'))

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-base font-bold text-slate-900">Edit Person</h2>
                <p class="mt-0.5 text-xs text-slate-400">Editing the name does not change the person's QR code or attendance history.</p>
            </div>

            <form method="POST" action="{{ route('people.update', $person) }}" class="space-y-5 px-6 py-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="full_name" class="mb-1.5 block text-sm font-semibold text-slate-700">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $person->full_name) }}" required maxlength="255" placeholder="e.g. John Doe"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/15">
                    @error('full_name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white ring-1 ring-slate-200">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5Z"/></svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-700">QR Code stays unchanged</p>
                        <p class="truncate font-mono text-[11px] text-slate-400">{{ $person->qr_code }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('people.show', $person) }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-brand-600/30 transition hover:from-brand-500 hover:to-brand-600 active:scale-[0.98]">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection