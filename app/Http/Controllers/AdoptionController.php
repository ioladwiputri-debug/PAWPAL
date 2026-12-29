<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Pet;
use Illuminate\Http\Request;

class AdoptionController extends Controller
{
    public function create(Request $request)
    {
        $pet = Pet::where('status', 'tersedia')
            ->when($request->query('pet'), fn ($q, $slug) => $q->where('slug', $slug))
            ->firstOrFail();

        return view('adoptions.create', compact('pet'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'applicant_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9]+$/'],
            'address' => ['required', 'string', 'max:255'],
            'reason' => ['required', 'string', 'min:30'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh angka.',
            'reason.min' => 'Alasan minimal 30 karakter.',
        ]);

        $pet = Pet::findOrFail($data['pet_id']);

        if ($pet->status !== 'tersedia') {
            return back()->withErrors(['pet_id' => 'Hewan ini sudah tidak tersedia untuk diadopsi.'])->withInput();
        }

        $adoptionRequest = AdoptionRequest::create([
            'user_id' => auth()->id(),
            'pet_id' => $pet->id,
            'applicant_name' => $data['applicant_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'reason' => $data['reason'],
            'status' => 'diajukan',
        ]);

        $code = 'APW'.str_pad((string) $adoptionRequest->id, 3, '0', STR_PAD_LEFT);
        $suffix = 0;
        $base = $code;
        while (AdoptionRequest::where('code', $code)->where('id', '!=', $adoptionRequest->id)->exists()) {
            $suffix++;
            $code = $base.'-'.$suffix;
        }
        $adoptionRequest->update(['code' => $code]);

        $pet->update(['status' => 'diproses']);

        return redirect()->route('adoptions.show', $adoptionRequest->code);
    }

    public function show(AdoptionRequest $adoptionRequest)
    {
        $adoptionRequest->load('pet.shelter');
        $user = auth()->user();

        abort_unless(
            $user->role === 'admin'
            || $adoptionRequest->user_id === $user->id
            || ($user->role === 'shelter' && $adoptionRequest->pet->shelter?->user_id === $user->id),
            403
        );

        return view('adoptions.show', ['request' => $adoptionRequest]);
    }
}
