@extends('layouts.app')

@section('content')
    <h1 style="font-size:32px;font-weight:700;color:var(--g);margin-bottom:16px">
        {{ $category->exists ? 'Ubah' : 'Tambah' }} Kategori
    </h1>

    <div class="wide" style="max-width:520px;padding:20px">
        <form method="POST"
              action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <label style="font-size:14px;font-weight:600;color:var(--mute)">Nama kategori</label>
            <input name="name" value="{{ old('name', $category->name) }}" class="field">
            @error('name')
                <p class="err">{{ $message }}</p>
            @enderror

            <div style="margin-top:16px">
                <button class="btn">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn o" style="margin-left:6px">Batal</a>
            </div>
        </form>
    </div>
@endsection