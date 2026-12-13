<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShelterPetController extends Controller
{
    private function shelter()
    {
        return Auth::user()->shelter ?? \App\Models\Shelter::firstOrFail();
    }

    public function index()
    {
        $pets = $this->shelter()->pets()->with('category')->orderBy('id')->get();

        return view('shelter.pets.index', compact('pets'));
    }

    public function create()
    {
        $categories = Category::orderBy('id')->get();

        return view('shelter.pets.form', ['pet' => new Pet, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['steril'] = $request->boolean('steril');
        $data['shelter_id'] = $this->shelter()->id;
        $data['slug'] = Pet::uniqueSlug($data['name']);

        Pet::create($data);

        return redirect()->route('shelter.pets.index')->with('success', 'Hewan berhasil ditambahkan.');
    }

    public function edit(Pet $pet)
    {
        $categories = Category::orderBy('id')->get();

        return view('shelter.pets.form', compact('pet', 'categories'));
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $this->validated($request);
        $data['steril'] = $request->boolean('steril');

        if ($data['name'] !== $pet->name) {
            $data['slug'] = Pet::uniqueSlug($data['name'], $pet->id);
        }

        $pet->update($data);

        return redirect()->route('shelter.pets.index')->with('success', 'Hewan berhasil diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()->route('shelter.pets.index')->with('success', 'Hewan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'age_months' => ['required', 'integer', 'min:1'],
            'gender' => ['required', 'in:male,female'],
            'status' => ['required', 'in:tersedia,diproses,teradopsi'],
            'emoji' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string'],
            'entered_at' => ['nullable', 'date'],
            'steril' => ['nullable', 'boolean'],
        ]);
    }
}
