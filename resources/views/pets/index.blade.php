@extends('layouts.pawpal')

@section('title', 'Hewan yang mencari rumah - PAWPAL')

@section('content')
<main class="page">
    <div class="top">
        <span class="title">Hewan yang mencari rumah</span>
        <span class="top-links">
            @auth
                <a class="btn o" href="{{ route(auth()->user()->dashboardRoute()) }}">&larr; Kembali ke Dashboard</a>
            @else
                <a class="btn" href="{{ route('login') }}">Masuk</a>
            @endauth
        </span>
    </div>

    <form class="search" method="GET" action="{{ route('pets.index') }}">
        <input name="q" placeholder="Cari nama hewan" value="{{ $q }}">
    </form>

    <div class="chips">
        @foreach (['Semua', 'Anjing', 'Kucing', 'Kelinci'] as $c)
            <a class="{{ $cat === $c ? 'on' : '' }}"
               href="{{ route('pets.index', array_filter(['q' => $q, 'kategori' => $c])) }}">{{ $c }}</a>
        @endforeach
    </div>

    <div class="pets">
        @forelse ($pets as $pet)
            <a class="pet" href="{{ route('pets.show', $pet) }}">
                <div class="em">{{ $pet->emoji }}</div>
                <b>{{ $pet->name }} {{ $pet->gender_symbol }}</b>
                <small>{{ $pet->age_label }} · {{ $pet->category->name }}</small>
            </a>
        @empty
            <p class="n">Belum ada hewan yang cocok. Coba kata kunci atau kategori lain.</p>
        @endforelse
    </div>
</main>
@endsection
