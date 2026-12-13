@extends('layouts.pawpal')

@section('title', 'Dashboard Shelter - PAWPAL')

@section('content')
<div class="dash">
    <aside class="side">
        <b class="side-logo">🐾 PAWPAL</b>
        <div class="on">Dashboard</div>
        <div>Hewan saya</div>
        <div>Permohonan</div>
        <div>Kesehatan</div>
        <div>Jadwal</div>
        <div>Laporan</div>
    </aside>

    <section class="dm">
        <h3>Halo, {{ $shelter->name ?? 'Shelter Paw' }}!</h3>

        <div class="kpi">
            <div><b>{{ $total }}</b>Total hewan</div>
            <div><b>{{ $available }}</b>Tersedia</div>
            <div><b>{{ $pending }}</b>Permohonan</div>
            <div><b>{{ $adoptedThisMonth }}</b>Adopsi bulan ini</div>
        </div>

        <b>Permohonan masuk</b>

        @if (session('success'))
            <div class="ok" style="margin:10px 0">{{ session('success') }}</div>
        @endif

        @forelse ($requests as $r)
            <div class="row">
                <span>{{ $r->applicant_name }}, untuk {{ $r->pet->name }}</span>
                <span>
                    <form method="POST" action="{{ route('shelter.approve', $r) }}">
                        @csrf
                        <button class="btn" type="submit">Setujui</button>
                    </form>
                    <form method="POST" action="{{ route('shelter.reject', $r) }}">
                        @csrf
                        <button class="btn o" type="submit">Tolak</button>
                    </form>
                </span>
            </div>
        @empty
            <p class="n">Belum ada permohonan masuk.</p>
        @endforelse
    </section>
</div>
@endsection
