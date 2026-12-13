<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShelterScheduleController extends Controller
{
    private function shelter()
    {
        return Auth::user()->shelter ?? \App\Models\Shelter::firstOrFail();
    }

    public function index()
    {
        $requests = AdoptionRequest::with(['pet', 'user'])
            ->whereHas('pet', fn ($q) => $q->where('shelter_id', $this->shelter()->id))
            ->whereIn('status', ['disetujui', 'meet_greet'])
            ->orderBy('scheduled_at')
            ->get();

        return view('shelter.schedule.index', compact('requests'));
    }

    public function store(Request $request, AdoptionRequest $adoptionRequest)
    {
        $data = $request->validate([
            'scheduled_at' => ['required', 'date'],
        ]);

        $adoptionRequest->update([
            'scheduled_at' => $data['scheduled_at'],
            'status' => 'meet_greet',
        ]);

        return redirect()->route('shelter.schedule.index')->with('success', 'Jadwal meet & greet disimpan.');
    }
}
