@extends('layouts.pawpal')

@section('title', 'Masuk - PAWPAL')

@section('content')
<main class="auth-wrap">
    <div class="auth-card">
        <a class="logo" href="{{ route('home') }}">🐾 PAWPAL</a>
        <h2>Masuk</h2>

        <form class="f" method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autofocus>
            @error('email')
                <div class="err">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password">
            @error('password')
                <div class="err">{{ $message }}</div>
            @enderror

            <label class="check">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>

            <button class="btn" type="submit">Masuk</button>
        </form>

        <p class="n" style="margin-top:14px">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        <p class="n" style="font-size:13px">Admin: admin@pawpal.id / password<br>Shelter: shelter@pawpal.id / password<br>Adopter: rina@example.com / password</p>
    </div>
</main>
@endsection
