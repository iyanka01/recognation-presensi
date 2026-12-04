@extends('layouts.guru')

@section('title', 'Rekap Kehadiran')
@section('body_class', 'bg-slate-50 min-h-screen')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/guru/rekap.css') }}">
@endpush

@section('content')
<div class="guru-rekap">
    <header class="guru-rekap-banner">
        <h1>Rekap Kehadiran</h1>
    </header>
    @include('guru.rekap.filter')
    @include('guru.rekap.ringkasan')
    <a class="guru-rekap-mapel" href="{{ route('rekap-mapel.index') }}">Buka Rekap Absen Mapel <span aria-hidden="true">→</span></a>
</div>
@endsection
