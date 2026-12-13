@extends('layouts.dashboard')

@section('title', 'Hewan Saya - Shelter PAWPAL')

@section('menu')
    <a href="{{ route('shelter.dashboard') }}">Dashboard</a>
    <a class="on" href="{{ route('shelter.pets.index') }}">Hewan saya</a>
    <a href="{{ route('shelter.requests.index') }}">Permohonan</a>
    <a href="{{ route('shelter.health.index') }}">Kesehatan</a>
    <a href="{{ route('shelter.schedule.index') }}">Jadwal</a>
    <a href="{{ route('shelter.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Hewan Saya</h3>
        <a class="btn" href="{{ route('shelter.pets.create') }}">Tambah Hewan</a>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Hewan</th>
                    <th>Kategori</th>
                    <th>Umur</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pets as $pet)
                    <tr>
                        <td><b>{{ $pet->emoji }} {{ $pet->name }}</b></td>
                        <td>{{ $pet->category->name }}</td>
                        <td>{{ $pet->age_label }}</td>
                        <td>{{ $pet->gender_symbol }}</td>
                        <td><span class="tag role">{{ $pet->status }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn sm o" href="{{ route('shelter.pets.edit', $pet) }}">Ubah</a>
                                <form method="POST" action="{{ route('shelter.pets.destroy', $pet) }}"
                                      onsubmit="return confirm('Hapus {{ $pet->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="n">Belum ada hewan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
