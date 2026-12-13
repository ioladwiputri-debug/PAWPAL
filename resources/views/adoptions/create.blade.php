@extends('layouts.pawpal')

@section('title', 'Ajukan adopsi '.$pet->name.' - PAWPAL')

@section('content')
<main class="page">
    <div class="top">
        <a class="logo" href="{{ route('home') }}">🐾 PAWPAL</a>
        <a class="btn o" href="{{ route('pets.show', $pet->slug) }}">&larr; Kembali ke {{ $pet->name }}</a>
    </div>

    <h2>Ajukan adopsi {{ $pet->name }}</h2>

    <form class="f" method="POST" action="{{ route('adoptions.store') }}">
        @csrf
        <input type="hidden" name="pet_id" value="{{ $pet->id }}">

        <label for="applicant_name">Nama lengkap</label>
        <input id="applicant_name" name="applicant_name" value="{{ old('applicant_name') }}">
        @error('applicant_name')
            <div class="err">{{ $message }}</div>
        @enderror

        <label for="phone">No. telepon</label>
        <input id="phone" name="phone" inputmode="numeric" value="{{ old('phone') }}">
        @error('phone')
            <div class="err">{{ $message }}</div>
        @enderror

        <label for="address">Alamat</label>
        <input id="address" name="address" value="{{ old('address') }}">
        @error('address')
            <div class="err">{{ $message }}</div>
        @enderror

        <label for="reason">Alasan ingin mengadopsi (min. 30 karakter)</label>
        <textarea id="reason" name="reason" rows="3">{{ old('reason') }}</textarea>
        @error('reason')
            <div class="err">{{ $message }}</div>
        @enderror

        @error('pet_id')
            <div class="err">{{ $message }}</div>
        @enderror

        <div class="actions">
            <button class="btn" type="submit">Kirim permohonan</button>
            <a class="btn o" href="{{ route('pets.show', $pet->slug) }}">Batal</a>
        </div>
    </form>
</main>
@endsection
