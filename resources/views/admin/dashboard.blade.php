@extends('layouts.dashboard')

@section('title', 'Dashboard Admin - PAWPAL')

@section('menu')
    <a class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="{{ request()->routeIs('admin.accounts.*') ? 'on' : '' }}" href="{{ route('admin.accounts.index') }}">Daftar Akun</a>
    <a class="{{ request()->routeIs('admin.categories.*') ? 'on' : '' }}" href="{{ route('admin.categories.index') }}">Kategori</a>
    <a class="{{ request()->routeIs('admin.requests.*') ? 'on' : '' }}" href="{{ route('admin.requests.index') }}">Permohonan</a>
    <a class="{{ request()->routeIs('admin.reports.*') ? 'on' : '' }}" href="{{ route('admin.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Dashboard Admin</h3>
        <a class="btn" href="{{ route('admin.accounts.create') }}">Tambah Akun</a>
    </div>

    <div class="kpi">
        <div><b>{{ $stats['users'] }}</b>Total akun</div>
        <div><b>{{ $stats['pets'] }}</b>Total hewan</div>
        <div><b>{{ $stats['pending'] }}</b>Permohonan</div>
        <div><b>{{ $stats['adoptions'] }}</b>Total adopsi</div>
    </div>

    <h3 style="margin:20px 0 10px">Akun terbaru</h3>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentUsers as $u)
                    <tr>
                        <td><b>{{ $u->name }}</b></td>
                        <td>{{ $u->email }}</td>
                        <td><span class="tag role">{{ $u->role }}</span></td>
                        <td><a class="btn sm o" href="{{ route('admin.accounts.edit', $u) }}">Ubah</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p style="margin-top:14px"><a class="btn o" href="{{ route('admin.accounts.index') }}">Lihat semua akun</a></p>
@endsection
