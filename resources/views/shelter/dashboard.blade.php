@extends('layouts.dashboard')

@section('title', 'Dashboard Shelter - PAWPAL')

@section('menu')
    <a class="on" href="{{ route('shelter.dashboard') }}">Dashboard</a>
    <a href="{{ route('shelter.pets.index') }}">Hewan saya</a>
    <a href="{{ route('shelter.requests.index') }}">Permohonan</a>
    <a href="{{ route('shelter.health.index') }}">Kesehatan</a>
    <a href="{{ route('shelter.schedule.index') }}">Jadwal</a>
    <a href="{{ route('shelter.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <h3>Halo, {{ $shelter->name ?? 'Shelter Paw' }}!</h3>

    <div class="kpi">
        <div><b>{{ $total }}</b>Total hewan</div>
        <div><b>{{ $available }}</b>Tersedia</div>
        <div><b>{{ $pending }}</b>Permohonan</div>
        <div><b>{{ $adoptedThisMonth }}</b>Adopsi bulan ini</div>
    </div>

    <b>Permohonan masuk</b>

    @forelse ($requests as $r)
        <div class="row">
            <span>{{ $r->applicant_name }}, untuk {{ $r->pet->name }}</span>
            <span class="actions">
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
@endsection
