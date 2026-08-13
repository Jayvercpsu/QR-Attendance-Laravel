@extends('layouts.app')

@section('title', 'People')
@section('subtitle', 'Manage people and their permanent QR codes')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">People Directory</h2>
            <p class="text-xs text-slate-400">{{ $people->total() }} registered {{ Str::plural('person', $people->total()) }} — each with a unique, permanent QR code.</p>
        </div>
        <a href="{{ route('people.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-brand-600/30 transition hover:from-brand-500 hover:to-brand-600 active:scale-[0.98]">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add Person
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if ($people->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-20 text-center">
                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">
                    <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-800">No people yet</h3>
                <p class="mt-1 max-w-sm text-xs text-slate-400">Add your first person to generate their unique QR code for attendance scanning.</p>
                <a href="{{ route('people.create') }}" class="mt-4 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-brand-600/30 transition hover:from-brand-500 hover:to-brand-600">
                    Add your first person
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-3.5">Person</th>
                            <th class="px-5 py-3.5">QR Code</th>
                            <th class="hidden px-5 py-3.5 md:table-cell">Total Scans</th>
                            <th class="hidden px-5 py-3.5 sm:table-cell">Added</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($people as $person)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white">
                                            {{ strtoupper(substr($person->full_name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-800">{{ $person->full_name }}</p>
                                            <p class="truncate text-[11px] text-slate-400">ID #{{ $person->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-[11px] text-slate-500">
                                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                                        {{ substr($person->qr_code, -12) }}…
                                    </span>
                                </td>
                                <td class="hidden px-5 py-4 md:table-cell">
                                    <span class="font-semibold text-slate-600">{{ $person->attendances_count }}</span>
                                    <span class="text-xs text-slate-400"> scans</span>
                                </td>
                                <td class="hidden px-5 py-4 text-slate-500 sm:table-cell">{{ $person->created_at->format('M d, Y') }}</td>
                                <td class="px-5 py-4">
                                    <div id="qr-source-{{ $person->id }}" class="hidden">
                                        @include('partials.qr-code', ['person' => $person, 'size' => 240, 'class' => 'h-52 w-52'])
                                    </div>
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button"
                                            data-qr-button="qr-source-{{ $person->id }}"
                                            data-qr-name="{{ $person->full_name }}"
                                            data-qr-token="{{ $person->qr_code }}"
                                            class="rounded-lg p-2 text-slate-400 transition hover:bg-brand-50 hover:text-brand-600" title="View QR Code">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/></svg>
                                        </button>
                                        <a href="{{ route('people.show', $person) }}" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" title="View Person">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                        </a>
                                        <a href="{{ route('people.edit', $person) }}" class="rounded-lg p-2 text-slate-400 transition hover:bg-amber-50 hover:text-amber-600" title="Edit">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/></svg>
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
                                            class="rounded-lg p-2 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Delete">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                {{ $people->links() }}
            </div>
        @endif
    </div>

    {{-- QR Code modal --}}
    <div id="qr-modal" class="fixed inset-0 z-[95] hidden flex items-center justify-center p-4 print:hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-qr-close></div>
        <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <button type="button" data-qr-close class="absolute right-4 top-4 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" aria-label="Close">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
            <div class="text-center">
                <h3 id="qr-modal-name" class="text-lg font-bold text-slate-900"></h3>
                <p class="mt-1 text-xs text-slate-400">Scan this code to record attendance</p>
                <div class="mx-auto mt-5 w-fit rounded-xl border border-slate-100 p-3">
                    <img id="qr-modal-image" src="" alt="QR code" class="h-52 w-52">
                </div>
                <p id="qr-modal-token" class="mt-4 break-all font-mono text-[10px] text-slate-400"></p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('qr-modal');
            const modalImage = document.getElementById('qr-modal-image');
            const modalName = document.getElementById('qr-modal-name');
            const modalToken = document.getElementById('qr-modal-token');

            document.querySelectorAll('[data-qr-button]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const source = document.getElementById(btn.dataset.qrButton);
                    const sourceImg = source ? source.querySelector('img') : null;
                    if (!sourceImg) return;
                    modalImage.src = sourceImg.src;
                    modalName.textContent = btn.dataset.qrName;
                    modalToken.textContent = btn.dataset.qrToken;
                    modal.classList.remove('hidden');
                });
            });

            document.querySelectorAll('[data-qr-close]').forEach((el) => {
                el.addEventListener('click', () => modal.classList.add('hidden'));
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') modal.classList.add('hidden');
            });
        });
    </script>
@endpush