@extends('layouts.dashboard')

@section('title', 'Permohonan - Shelter PAWPAL')

@section('menu')
    <a href="{{ route('shelter.dashboard') }}">Dashboard</a>
    <a href="{{ route('shelter.pets.index') }}">Hewan saya</a>
    <a class="on" href="{{ route('shelter.requests.index') }}">Permohonan</a>
    <a href="{{ route('shelter.health.index') }}">Kesehatan</a>
    <a href="{{ route('shelter.schedule.index') }}">Jadwal</a>
    <a href="{{ route('shelter.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Permohonan Adopsi</h3>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemohon</th>
                    <th>Hewan</th>
                    <th>Status</th>
                    <th>Jadwal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $r)
                    <tr>
                        <td><b>#{{ $r->code }}</b></td>
                        <td>{{ $r->applicant_name }}</td>
                        <td>{{ $r->pet->name ?? '-' }}</td>
                        <td><span class="tag role">{{ str_replace('_', ' ', $r->status) }}</span></td>
                        <td>{{ $r->scheduled_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>
                            <div class="actions">
                                @if (in_array($r->status, ['diajukan', 'diverifikasi']))
                                    <form method="POST" action="{{ route('shelter.approve', $r) }}">
                                        @csrf
                                        <button class="btn sm" type="submit">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('shelter.reject', $r) }}">
                                        @csrf
                                        <button class="btn sm o" type="submit">Tolak</button>
                                    </form>
                                @elseif ($r->status === 'disetujui')
                                    <form method="POST" action="{{ route('shelter.meet', $r) }}">
                                        @csrf
                                        <button class="btn sm" type="submit">Meet &amp; Greet</button>
                                    </form>
                                    <a class="btn sm o" href="{{ route('shelter.schedule.index') }}">Atur jadwal</a>
                                @elseif ($r->status === 'meet_greet')
                                    <form method="POST" action="{{ route('shelter.complete', $r) }}">
                                        @csrf
                                        <button class="btn sm" type="submit">Selesai</button>
                                    </form>
                                @endif
                                <a class="btn sm o" href="{{ route('adoptions.show', $r->code) }}">Lihat</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="n">Belum ada permohonan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
