@extends('layouts.pawpal')

@section('title', 'PAWPAL')

@section('content')
<main class="page">
    <div class="top">
        <a class="logo" href="{{ route('home') }}">🐾 PAWPAL</a>
        <span class="top-links">
            <a class="muted-link" href="{{ route('pets.index') }}">Jelajahi</a>
            @auth
                <a class="btn" href="{{ route(auth()->user()->dashboardRoute()) }}">Dashboard</a>
            @else
                <a class="btn" href="{{ route('login') }}">Masuk</a>
            @endauth
        </span>
    </div>

    <div class="hero">
        <div>
            <h2>Misi hari ini: cari rumah baru!</h2>
            <p>Satu hewan, satu keluarga. Pilih sahabat dari shelter terpercaya, ajukan dari rumah, dan pantau misinya sampai selesai.</p>
            <a class="btn" href="{{ route('pets.index') }}">Mulai misi</a>
            <a class="btn o" href="{{ route('adoptions.show', 'APW001') }}">Cek progres</a>
        </div>
        <div class="blob">🐶</div>
    </div>

    <div class="chips">
        @foreach (['Anjing', 'Kucing', 'Kelinci'] as $c)
            <a href="{{ route('pets.index', ['kategori' => $c]) }}">{{ $c }}</a>
        @endforeach
    </div>
</main>
@endsection
