<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\AdoptionRequest;
use App\Models\Pet;
use App\Models\Shelter;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'shelters' => Shelter::count(),
            'pets' => Pet::count(),
            'pending' => AdoptionRequest::whereIn('status', ['diajukan', 'diverifikasi'])->count(),
            'adoptions' => Adoption::count(),
        ];

        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers'));
    }

    public function requests()
    {
        $requests = AdoptionRequest::with(['pet', 'user'])->latest()->get();

        return view('admin.requests', compact('requests'));
    }

    public function reports()
    {
        $byStatus = Pet::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $adoptionsThisMonth = Adoption::whereYear('adopted_at', now()->year)
            ->whereMonth('adopted_at', now()->month)
            ->count();

        return view('admin.reports', compact('byStatus', 'adoptionsThisMonth'));
    }
}
