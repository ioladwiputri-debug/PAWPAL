@extends('layouts.dashboard')

@section('title', 'Permohonan - Admin PAWPAL')

@section('menu')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.accounts.index') }}">Daftar Akun</a>
    <a href="{{ route('admin.categories.index') }}">Kategori</a>
    <a class="on" href="{{ route('admin.requests.index') }}">Permohonan</a>
    <a href="{{ route('admin.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <div class="page-head">
        <h3>Semua Permohonan</h3>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemohon</th>
                    <th>Hewan</th>
                    <th>Status</th>
                    <th>Diajukan</th>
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
                        <td>{{ $r->created_at->format('d/m/Y') }}</td>
                        <td><a class="btn sm o" href="{{ route('adoptions.show', $r->code) }}">Lihat</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="n">Belum ada permohonan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
