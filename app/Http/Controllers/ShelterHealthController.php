<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShelterHealthController extends Controller
{
    private function shelter()
    {
        return Auth::user()->shelter ?? \App\Models\Shelter::firstOrFail();
    }

    public function index()
    {
        $records = HealthRecord::with('pet')
            ->whereHas('pet', fn ($q) => $q->where('shelter_id', $this->shelter()->id))
            ->orderByDesc('checked_at')
            ->get();

        $pets = $this->shelter()->pets()->orderBy('name')->get();

        return view('shelter.health.index', compact('records', 'pets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'type' => ['required', 'string', 'max:100'],
            'checked_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        HealthRecord::create($data);

        return redirect()->route('shelter.health.index')->with('success', 'Catatan kesehatan ditambahkan.');
    }

    public function destroy(HealthRecord $healthRecord)
    {
        $healthRecord->delete();

        return redirect()->route('shelter.health.index')->with('success', 'Catatan kesehatan dihapus.');
    }
}
