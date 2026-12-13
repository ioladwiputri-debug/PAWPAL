<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\AdoptionRequest;
use Illuminate\Support\Facades\Auth;

class ShelterAdoptionController extends Controller
{
    private function shelter()
    {
        return Auth::user()->shelter ?? \App\Models\Shelter::firstOrFail();
    }

    public function index()
    {
        $requests = AdoptionRequest::with(['pet', 'user'])
            ->whereHas('pet', fn ($q) => $q->where('shelter_id', $this->shelter()->id))
            ->orderByRaw("FIELD(status, 'diajukan','diverifikasi','disetujui','meet_greet','selesai','ditolak')")
            ->latest()
            ->get();

        return view('shelter.requests.index', compact('requests'));
    }

    public function approve(AdoptionRequest $adoptionRequest)
    {
        $adoptionRequest->update(['status' => 'disetujui']);
        $adoptionRequest->pet->update(['status' => 'diproses']);

        return back()->with('success', 'Permohonan disetujui.');
    }

    public function reject(AdoptionRequest $adoptionRequest)
    {
        $adoptionRequest->update(['status' => 'ditolak']);
        $adoptionRequest->pet->update(['status' => 'tersedia']);

        return back()->with('success', 'Permohonan ditolak.');
    }

    public function meet(AdoptionRequest $adoptionRequest)
    {
        $adoptionRequest->update(['status' => 'meet_greet']);

        return back()->with('success', 'Status diubah menjadi Meet & Greet.');
    }

    public function complete(AdoptionRequest $adoptionRequest)
    {
        $adoptionRequest->update(['status' => 'selesai']);
        $adoptionRequest->pet->update(['status' => 'teradopsi']);

        Adoption::firstOrCreate(
            ['adoption_request_id' => $adoptionRequest->id],
            ['adopted_at' => now()->toDateString()]
        );

        return back()->with('success', 'Adopsi selesai. Selamat!');
    }
}
