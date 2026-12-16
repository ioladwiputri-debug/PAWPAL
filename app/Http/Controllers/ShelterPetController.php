<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Pet;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ShelterPetController extends Controller
{
    private function shelter()
    {
        return Auth::user()->shelter ?? Shelter::firstOrFail();
    }

    public function index()
    {
        $pets = $this->shelter()
            ->pets()
            ->with('category')
            ->orderBy('id')
            ->get();

        return view('shelter.pets.index', compact('pets'));
    }

    public function create()
    {
        $categories = Category::orderBy('id')->get();

        return view('shelter.pets.form', [
            'pet' => new Pet(),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['steril'] = $request->boolean('steril');
        $data['shelter_id'] = $this->shelter()->id;
        $data['slug'] = Pet::uniqueSlug($data['name']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('pets', 'public');
        }

        Pet::create($data);

        return redirect()
            ->route('shelter.pets.index')
            ->with('success', 'Hewan berhasil ditambahkan.');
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

        if ($request->hasFile('photo')) {
            if ($pet->photo) {
                Storage::disk('public')->delete($pet->photo);
            }

            $data['photo'] = $request->file('photo')
                ->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()
            ->route('shelter.pets.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        if ($pet->photo) {
            Storage::disk('public')->delete($pet->photo);
        }

        $pet->delete();

        return redirect()
            ->route('shelter.pets.index')
            ->with('success', 'Data hewan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'breed' => ['nullable', 'string', 'max:100'],
            'age_months' => ['required', 'integer', 'min:1'],
            'gender' => ['required', 'in:male,female'],
            'status' => ['required', 'in:tersedia,diproses,teradopsi'],
            'emoji' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string'],
            'entered_at' => ['nullable', 'date'],
            'steril' => ['nullable', 'boolean'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);
    }
}
