@extends('layouts.dashboard')

@section('title', 'Jadwal - Shelter PAWPAL')

@section('menu')
    <a href="{{ route('shelter.dashboard') }}">Dashboard</a>
    <a href="{{ route('shelter.pets.index') }}">Hewan saya</a>
    <a href="{{ route('shelter.requests.index') }}">Permohonan</a>
    <a href="{{ route('shelter.health.index') }}">Kesehatan</a>
    <a class="on" href="{{ route('shelter.schedule.index') }}">Jadwal</a>
    <a href="{{ route('shelter.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Jadwal Meet &amp; Greet</h3>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Hewan</th>
                    <th>Pemohon</th>
                    <th>Status</th>
                    <th>Jadwal</th>
                    <th>Atur</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $r)
                    <tr>
                        <td><b>{{ $r->pet->name ?? '-' }}</b></td>
                        <td>{{ $r->applicant_name }}</td>
                        <td><span class="tag role">{{ str_replace('_', ' ', $r->status) }}</span></td>
                        <td>{{ $r->scheduled_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('shelter.schedule.store', $r) }}" class="actions">
                                @csrf
                                <input type="datetime-local" name="scheduled_at"
                                       value="{{ $r->scheduled_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i') }}">
                                <button class="btn sm" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="n">Belum ada permohonan yang disetujui.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
