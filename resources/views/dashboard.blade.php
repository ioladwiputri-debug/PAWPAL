@extends('layouts.dashboard')

@section('title', 'Dashboard - PAWPAL')

@section('menu')
    <a class="{{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
    <a class="{{ request()->routeIs('profile.*') ? 'on' : '' }}" href="{{ route('profile.edit') }}">Profile</a>
    <a class="{{ request()->routeIs('settings.*') ? 'on' : '' }}" href="{{ route('settings.edit') }}">Pengaturan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Halo, {{ auth()->user()->name }}!</h3>
        <a class="btn" href="{{ route('pets.index') }}">Cari sahabat baru</a>
    </div>

    <div class="kpi">
        <div><b>{{ $requests->count() }}</b>Total permohonan</div>
        <div><b>{{ $requests->whereIn('status', ['diajukan', 'diverifikasi'])->count() }}</b>Diproses</div>
        <div><b>{{ $requests->where('status', 'selesai')->count() }}</b>Selesai</div>
        <div><b>{{ $requests->where('status', 'ditolak')->count() }}</b>Ditolak</div>
    </div>

    <h3 id="permohonan" style="margin:20px 0 10px">Permohonan saya</h3>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Hewan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $r)
                    <tr>
                        <td><b>#{{ $r->code }}</b></td>
                        <td>{{ $r->pet->name ?? '-' }}</td>
                        <td><span class="tag role">{{ str_replace('_', ' ', $r->status) }}</span></td>
                        <td>{{ $r->created_at->format('d/m/Y') }}</td>
                        <td><a class="btn sm o" href="{{ route('adoptions.show', $r->code) }}">Lihat progres</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="n">Belum ada permohonan. Yuk cari sahabat baru!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
