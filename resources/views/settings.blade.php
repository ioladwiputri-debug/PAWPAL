@extends('layouts.dashboard')

@section('title', 'Pengaturan - PAWPAL')

@section('menu')
    <a class="{{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
    <a class="{{ request()->routeIs('profile.*') ? 'on' : '' }}" href="{{ route('profile.edit') }}">Profile</a>
    <a class="{{ request()->routeIs('settings.*') ? 'on' : '' }}" href="{{ route('settings.edit') }}">Pengaturan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Pengaturan</h3>
    </div>

    <div class="wide" style="max-width:640px;padding:20px">
        <form class="f" method="POST" action="{{ route('settings.update') }}">
            @csrf
            @method('PUT')

            <label for="current_password">Password saat ini</label>
            <input id="current_password" type="password" name="current_password">
            @error('current_password')
                <div class="err">{{ $message }}</div>
            @enderror

            <label for="password">Password baru</label>
            <input id="password" type="password" name="password">
            @error('password')
                <div class="err">{{ $message }}</div>
            @enderror

            <label for="password_confirmation">Konfirmasi password baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation">

            <button class="btn" type="submit">Ubah password</button>
        </form>
    </div>
@endsection
