@extends('layouts.dashboard')

@section('title', 'Kesehatan - Shelter PAWPAL')

@section('menu')
    <a href="{{ route('shelter.dashboard') }}">Dashboard</a>
    <a href="{{ route('shelter.pets.index') }}">Hewan saya</a>
    <a href="{{ route('shelter.requests.index') }}">Permohonan</a>
    <a class="on" href="{{ route('shelter.health.index') }}">Kesehatan</a>
    <a href="{{ route('shelter.schedule.index') }}">Jadwal</a>
    <a href="{{ route('shelter.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Catatan Kesehatan</h3>
    </div>

    <form class="f form-wrap" method="POST" action="{{ route('shelter.health.store') }}" style="margin-bottom:16px">
        @csrf
        <div class="form-row">
            <div>
                <label for="pet_id">Hewan</label>
                <select id="pet_id" name="pet_id">
                    @foreach ($pets as $pet)
                        <option value="{{ $pet->id }}">{{ $pet->name }}</option>
                    @endforeach
                </select>
                @error('pet_id') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="type">Jenis catatan</label>
                <input id="type" name="type" value="{{ old('type') }}" placeholder="Vaksin / Pemeriksaan">
                @error('type') <div class="err">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="checked_at">Tanggal</label>
                <input id="checked_at" type="date" name="checked_at" value="{{ old('checked_at', now()->toDateString()) }}">
                @error('checked_at') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="notes">Catatan</label>
                <input id="notes" name="notes" value="{{ old('notes') }}">
            </div>
        </div>

        <div><button class="btn" type="submit">Tambah Catatan</button></div>
    </form>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Hewan</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        <td><b>{{ $record->pet->name ?? '-' }}</b></td>
                        <td>{{ $record->type }}</td>
                        <td>{{ $record->checked_label }}</td>
                        <td>{{ $record->notes ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('shelter.health.destroy', $record) }}"
                                  onsubmit="return confirm('Hapus catatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn sm" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="n">Belum ada catatan kesehatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
