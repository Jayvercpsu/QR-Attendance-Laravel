<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PersonController extends Controller
{
    public function index()
    {
        $people = Person::query()
            ->withCount('attendances')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('people.index', compact('people'));
    }

    public function create()
    {
        return view('people.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
        ]);

        $person = DB::transaction(function () use ($data) {
            return Person::create([
                'full_name' => $data['full_name'],
                'qr_code' => Person::generateUniqueQrCode(),
            ]);
        });

        return redirect()
            ->route('people.show', $person)
            ->with('success', 'Person "' . $person->full_name . '" added and QR code generated.');
    }

    public function show(Person $person)
    {
        $person->loadCount('attendances');

        return view('people.show', compact('person'));
    }

    public function edit(Person $person)
    {
        return view('people.edit', compact('person'));
    }

    public function update(Request $request, Person $person)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
        ]);

        $person->update(['full_name' => $data['full_name']]);

        return redirect()
            ->route('people.show', $person)
            ->with('success', 'Person updated successfully.');
    }

    public function destroy(Request $request, Person $person)
    {
        $name = $person->full_name;
        $person->delete();

        return redirect()
            ->route('people.index')
            ->with('success', 'Person "' . $name . '" deleted successfully.');
    }

    public function downloadQr(Person $person)
    {
        $qrCode = QrCode::format('svg')
            ->size(600)
            ->margin(2)
            ->generate($person->qr_code);

        return response($qrCode, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-' . \Illuminate\Support\Str::slug($person->full_name) . '.svg"',
        ]);
    }

    public function printQr(Person $person)
    {
        return view('people.print', compact('person'));
    }
}
