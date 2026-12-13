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

    public function reports()
    {
        $byStatus = Pet::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $monthly = Adoption::selectRaw('MONTH(adopted_at) as bulan, count(*) as total')
            ->whereYear('adopted_at', now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $adoptionsThisMonth = Adoption::whereYear('adopted_at', now()->year)
            ->whereMonth('adopted_at', now()->month)
            ->count();

        return view('shelter.reports.index', compact('byStatus', 'monthly', 'adoptionsThisMonth'));
    }
}
