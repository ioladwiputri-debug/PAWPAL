@extends('layouts.pawpal')

@section('title', 'Progres misi #'.$request->code.' - PAWPAL')

@section('content')
<main class="page">
    <h2>Progres misi #{{ $request->code }}</h2>

    <div class="steps">
        @foreach (\App\Models\AdoptionRequest::STEPS as $i => $label)
            <div class="st {{ $i < $request->completedSteps() ? 'd' : '' }}">
                <b>{{ $i < $request->completedSteps() ? '✓' : '' }}</b>{{ $label }}
            </div>
        @endforeach
    </div>

    @if ($request->isRejected())
        <div class="ok">Permohonan belum dapat disetujui oleh shelter. Silakan hubungi shelter untuk informasi lebih lanjut.</div>
    @elseif ($request->completedSteps() >= 3)
        <div class="ok">Permohonan disetujui! Silakan atur jadwal pertemuan dengan shelter.</div>
    @else
        <div class="ok">Permohonan kamu sedang diverifikasi shelter.</div>
    @endif
</main>
@endsection
