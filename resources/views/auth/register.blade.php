@extends('layouts.pawpal')

@section('title', 'Daftar Akun - PAWPAL')

@section('content')
<main class="auth-wrap">
    <div class="auth-card">
        <a class="logo" href="{{ route('home') }}">🐾 PAWPAL</a>
        <h2>Daftar Akun</h2>

        <form class="f" method="POST" action="{{ route('register') }}">
            @csrf

            <label for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" autofocus>
            @error('name')
                <div class="err">{{ $message }}</div>
            @enderror

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <div class="err">{{ $message }}</div>
            @enderror

            <label for="password">Password (min. 6 karakter)</label>
            <input id="password" type="password" name="password">
            @error('password')
                <div class="err">{{ $message }}</div>
            @enderror

            <label for="password_confirmation">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation">

            <button class="btn" type="submit">Daftar</button>
        </form>

        <p class="n" style="margin-top:14px">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</main>
@endsection
