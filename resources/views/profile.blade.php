@extends('layouts.dashboard')

@section('title', 'Profile - PAWPAL')

@section('menu')
    <a class="{{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
    <a class="{{ request()->routeIs('profile.*') ? 'on' : '' }}" href="{{ route('profile.edit') }}">Profile</a>
    <a class="{{ request()->routeIs('settings.*') ? 'on' : '' }}" href="{{ route('settings.edit') }}">Pengaturan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Profile</h3>
    </div>

    <div class="wide" style="max-width:640px;padding:20px">
        <form class="f" method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}">
            @error('name')
                <div class="err">{{ $message }}</div>
            @enderror

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}">
            @error('email')
                <div class="err">{{ $message }}</div>
            @enderror

            <label for="role">Peran</label>
            <input id="role" type="text" value="{{ ucfirst(auth()->user()->role) }}" disabled>

            <button class="btn" type="submit">Simpan perubahan</button>
        </form>
    </div>
@endsection
