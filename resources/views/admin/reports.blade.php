@extends('layouts.dashboard')

@section('title', 'Laporan - Admin PAWPAL')

@section('menu')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.accounts.index') }}">Daftar Akun</a>
    <a href="{{ route('admin.categories.index') }}">Kategori</a>
    <a href="{{ route('admin.requests.index') }}">Permohonan</a>
    <a class="on" href="{{ route('admin.reports.index') }}">Laporan</a>
@endsection

@section('content')
    <h3>Laporan Admin</h3>

    <div class="kpi">
        <div><b>{{ $byStatus->sum() }}</b>Total hewan</div>
        <div><b>{{ $byStatus['tersedia'] ?? 0 }}</b>Tersedia</div>
        <div><b>{{ $byStatus['diproses'] ?? 0 }}</b>Diproses</div>
        <div><b>{{ $byStatus['teradopsi'] ?? 0 }}</b>Teradopsi</div>
    </div>

    <div class="wide" style="margin-top:16px">
        <p style="padding:8px 10px"><b>Adopsi bulan ini:</b> {{ $adoptionsThisMonth }}</p>
    </div>
@endsection
