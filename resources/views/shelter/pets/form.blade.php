@extends('layouts.dashboard')

@section('title', ($pet->exists ? 'Ubah' : 'Tambah').' Hewan - Shelter PAWPAL')

@section('menu')
    <a href="{{ route('shelter.dashboard') }}">Dashboard</a>
    <a class="on" href="{{ route('shelter.pets.index') }}">Hewan saya</a>
    <a href="{{ route('shelter.requests.index') }}">Permohonan</a>
    <a href="{{ route('shelter.health.index') }}">Kesehatan</a>
    <a href="{{ route('shelter.schedule.index') }}">Jadwal</a>
    <a href="{{ route('shelter.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <h3>{{ $pet->exists ? 'Ubah' : 'Tambah' }} Hewan</h3>

    <form class="f form-wrap" method="POST"
          action="{{ $pet->exists ? route('shelter.pets.update', $pet) : route('shelter.pets.store') }}">
        @csrf
        @if ($pet->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div>
                <label for="name">Nama hewan</label>
                <input id="name" name="name" value="{{ old('name', $pet->name) }}">
                @error('name') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $pet->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="err">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="age_months">Umur (bulan)</label>
                <input id="age_months" type="number" name="age_months" min="1" value="{{ old('age_months', $pet->age_months) }}">
                @error('age_months') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="male" @selected(old('gender', $pet->gender) === 'male')>Laki-laki</option>
                    <option value="female" @selected(old('gender', $pet->gender) === 'female')>Wanita</option>
                </select>
                @error('gender') <div class="err">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="status">Status</label>
                <select id="status" name="status">
                    @foreach (['tersedia', 'diproses', 'teradopsi'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $pet->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                @error('status') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="emoji">Emoji</label>
                <input id="emoji" name="emoji" value="{{ old('emoji', $pet->emoji) }}" placeholder="🐱">
                @error('emoji') <div class="err">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="entered_at">Tanggal masuk</label>
                <input id="entered_at" type="date" name="entered_at"
                       value="{{ old('entered_at', $pet->entered_at?->format('Y-m-d')) }}">
                @error('entered_at') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="steril">Steril</label>
                <label class="check" style="margin-top:10px">
                    <input type="checkbox" name="steril" value="1" @checked(old('steril', $pet->steril))> Sudah steril
                </label>
            </div>
        </div>

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $pet->description) }}</textarea>
        @error('description') <div class="err">{{ $message }}</div> @enderror

        <div class="actions" style="margin-top:8px">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn o" href="{{ route('shelter.pets.index') }}">Batal</a>
        </div>
    </form>
@endsection
