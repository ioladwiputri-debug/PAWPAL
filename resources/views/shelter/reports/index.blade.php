@extends('layouts.dashboard')

@section('title', 'Laporan - Shelter PAWPAL')

@section('menu')
    <a href="{{ route('shelter.dashboard') }}">Dashboard</a>
    <a href="{{ route('shelter.pets.index') }}">Hewan saya</a>
    <a href="{{ route('shelter.requests.index') }}">Permohonan</a>
    <a href="{{ route('shelter.health.index') }}">Kesehatan</a>
    <a href="{{ route('shelter.schedule.index') }}">Jadwal</a>
    <a class="on" href="{{ route('shelter.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <h3>Laporan Shelter</h3>

    <div class="kpi">
        <div><b>{{ $byStatus->sum() }}</b>Total hewan</div>
        <div><b>{{ $byStatus['tersedia'] ?? 0 }}</b>Tersedia</div>
        <div><b>{{ $byStatus['diproses'] ?? 0 }}</b>Diproses</div>
        <div><b>{{ $byStatus['teradopsi'] ?? 0 }}</b>Teradopsi</div>
    </div>

    <div class="wide" style="margin-top:16px">
        <table>
            <thead>
                <tr><th>Bulan</th><th>Adopsi selesai</th></tr>
            </thead>
            <tbody>
                @forelse ($monthly as $bulan => $total)
                    <tr>
                        <td>Bulan ke-{{ $bulan }}</td>
                        <td>{{ $total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="n">Belum ada adopsi tahun ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p style="margin-top:14px"><b>Adopsi bulan ini:</b> {{ $adoptionsThisMonth }}</p>
@endsection
