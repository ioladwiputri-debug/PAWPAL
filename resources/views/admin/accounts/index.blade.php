@extends('layouts.dashboard')

@section('title', 'Daftar Akun - PAWPAL')

@section('menu')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="on" href="{{ route('admin.accounts.index') }}">Daftar Akun</a>
    <a href="{{ route('admin.categories.index') }}">Kategori</a>
    <a href="{{ route('admin.requests.index') }}">Permohonan</a>
    <a href="{{ route('admin.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Daftar Akun</h3>
        <a class="btn" href="{{ route('admin.accounts.create') }}">Tambah Akun</a>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Permohonan</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td><b>{{ $u->name }}</b></td>
                        <td>{{ $u->email }}</td>
                        <td><span class="tag role">{{ $u->role }}</span></td>
                        <td>{{ $u->adoption_requests_count }}</td>
                        <td>{{ $u->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn sm o" href="{{ route('admin.accounts.edit', $u) }}">Ubah</a>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.accounts.destroy', $u) }}"
                                          onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn sm" type="submit">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="n">Belum ada akun.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
