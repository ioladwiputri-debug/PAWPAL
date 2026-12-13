@extends('layouts.dashboard')

@section('title', 'Kategori - Admin PAWPAL')

@section('menu')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.accounts.index') }}">Daftar Akun</a>
    <a class="on" href="{{ route('admin.categories.index') }}">Kategori</a>
    <a href="{{ route('admin.requests.index') }}">Permohonan</a>
    <a href="{{ route('admin.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Kategori</h3>
        <div class="actions">
            <a class="btn o" href="{{ route('admin.dashboard') }}">&larr; Kembali ke Dashboard</a>
            <a class="btn" href="{{ route('admin.categories.create') }}">Tambah Kategori</a>
        </div>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $c)
                    <tr>
                        <td><b>{{ $c->name }}</b></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.categories.edit', $c) }}" class="btn sm o">Ubah</a>
                                <form action="{{ route('admin.categories.destroy', $c) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="n">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
