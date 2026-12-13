@extends('layouts.dashboard')

@section('title', ($user->exists ? 'Ubah' : 'Tambah').' Akun - PAWPAL')

@section('menu')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="on" href="{{ route('admin.accounts.index') }}">Daftar Akun</a>
    <a href="{{ route('admin.categories.index') }}">Kategori</a>
    <a href="{{ route('admin.requests.index') }}">Permohonan</a>
    <a href="{{ route('admin.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <h3>{{ $user->exists ? 'Ubah' : 'Tambah' }} Akun</h3>

    <form class="f form-wrap" method="POST"
          action="{{ $user->exists ? route('admin.accounts.update', $user) : route('admin.accounts.store') }}">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <label for="name">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name', $user->name) }}">
        @error('name') <div class="err">{{ $message }}</div> @enderror

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}">
        @error('email') <div class="err">{{ $message }}</div> @enderror

        <label for="role">Role</label>
        <select id="role" name="role">
            @foreach (['admin', 'shelter', 'adopter'] as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
        @error('role') <div class="err">{{ $message }}</div> @enderror

        <label for="password">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input id="password" type="password" name="password">
        @error('password') <div class="err">{{ $message }}</div> @enderror

        <div class="actions" style="margin-top:8px">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn o" href="{{ route('admin.accounts.index') }}">Batal</a>
        </div>
    </form>
@endsection
