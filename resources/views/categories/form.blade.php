@extends('layouts.dashboard')

@section('title', ($category->exists ? 'Ubah' : 'Tambah').' Kategori - Admin PAWPAL')

@section('menu')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.accounts.index') }}">Daftar Akun</a>
    <a class="on" href="{{ route('admin.categories.index') }}">Kategori</a>
    <a href="{{ route('admin.requests.index') }}">Permohonan</a>
    <a href="{{ route('admin.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>{{ $category->exists ? 'Ubah' : 'Tambah' }} Kategori</h3>
        <div class="actions">
            <a class="btn o" href="{{ route('admin.dashboard') }}">&larr; Dashboard</a>
            <a class="btn o" href="{{ route('admin.categories.index') }}">&larr; Daftar Kategori</a>
        </div>
    </div>

    <div class="wide form-wrap" style="max-width:520px">
        <form method="POST"
              action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <label for="name" style="font-size:14px;font-weight:600;color:var(--mute)">Nama kategori</label>
            <input id="name" name="name" value="{{ old('name', $category->name) }}" class="field">
            @error('name')
                <p class="err">{{ $message }}</p>
            @enderror

            <div class="actions" style="margin-top:16px">
                <button class="btn" type="submit">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn o">Batal</a>
            </div>
        </form>
    </div>
@endsection
