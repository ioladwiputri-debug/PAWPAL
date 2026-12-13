<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AdopterController extends Controller
{
    public function dashboard()
    {
        $requests = Auth::user()
            ->adoptionRequests()
            ->with('pet')
            ->latest()
            ->get();

        return view('dashboard', compact('requests'));
    }
}
