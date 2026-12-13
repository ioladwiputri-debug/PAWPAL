<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\AdoptionRequest;
use App\Models\Pet;
use App\Models\Shelter;

class ShelterController extends Controller
{
    public function dashboard()
    {
        $shelter = Shelter::first();

        $total = Pet::count();
        $available = Pet::whereIn('status', ['tersedia', 'diproses'])->count();
        $pending = AdoptionRequest::whereIn('status', ['diajukan', 'diverifikasi'])->count();
        $adoptedThisMonth = Adoption::whereYear('adopted_at', now()->year)
            ->whereMonth('adopted_at', now()->month)
            ->count();

        $requests = AdoptionRequest::with('pet')
            ->whereIn('status', ['diajukan', 'diverifikasi'])
            ->orderBy('id')
            ->get();

        return view('shelter.dashboard', compact(
            'shelter',
            'total',
            'available',
            'pending',
            'adoptedThisMonth',
            'requests'
        ));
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
}
