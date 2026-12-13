<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $cat = (string) $request->query('kategori', 'Semua');

        $pets = Pet::with('category')
            ->where('status', 'tersedia')
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->when($cat !== 'Semua', fn ($query) => $query->whereHas(
                'category',
                fn ($c) => $c->where('name', $cat)
            ))
            ->orderBy('id')
            ->get();

        return view('pets.index', compact('pets', 'q', 'cat'));
    }

    public function show(Pet $pet)
    {
        $pet->load(['category', 'shelter', 'healthRecords' => fn ($q) => $q->orderByDesc('checked_at')]);

        return view('pets.show', compact('pet'));
    }
}
