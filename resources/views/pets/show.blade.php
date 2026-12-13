@extends('layouts.pawpal')

@section('title', $pet->name.' - PAWPAL')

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

    <div class="det">
        <div class="em">{{ $pet->emoji }}</div>
        <div>
            <h2>{{ $pet->name }} {{ $pet->gender_symbol }}</h2>
            <p class="n">{{ $pet->age_label }} · {{ $pet->category->name }} · Masuk {{ $pet->entered_label }}</p>
            <span class="tag">{{ $pet->status_label }}</span>

            <div class="tabs">
                <button type="button" class="on" onclick="showTab(0)">Deskripsi</button>
                <button type="button" onclick="showTab(1)">Kesehatan</button>
                <button type="button" onclick="showTab(2)">Galeri</button>
            </div>

            <div class="tabpane" id="tab-0">
                <p>{{ $pet->description }}</p>
            </div>

            <div class="tabpane" id="tab-1" hidden>
                @if ($pet->healthRecords->isNotEmpty())
                    <p>
                        ✅ Vaksin lengkap<br>
                        ✅ Steril: {{ $pet->steril ? 'sudah' : 'belum' }}<br>
                        📅 Pemeriksaan terakhir: {{ $pet->healthRecords->first()->checked_label }}
                    </p>
                @else
                    <p>Belum ada catatan kesehatan.</p>
                @endif
            </div>

            <div class="tabpane" id="tab-2" hidden>
                <p class="n">Galeri foto {{ $pet->name }} (3 foto).</p>
            </div>

            @if ($pet->status === 'tersedia')
                <a class="btn" href="{{ route('adoptions.create', ['pet' => $pet->slug]) }}">Adopsi {{ $pet->name }}</a>
            @endif
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    function showTab(i) {
        document.querySelectorAll('.tabpane').forEach((pane, j) => {
            pane.hidden = j !== i;
        });
        document.querySelectorAll('.tabs button').forEach((b, j) => {
            b.classList.toggle('on', j === i);
        });
    }
</script>
@endpush
