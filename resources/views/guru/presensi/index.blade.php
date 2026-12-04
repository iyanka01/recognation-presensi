@extends('layouts.guru')

@section('title', 'Presensi Hari Ini')
@section('body_class', 'bg-slate-50 min-h-screen')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/guru/presensi-harian.css') }}">
@endpush

@section('content')
    <div class="guru-presensi-harian">
        @include('guru.presensi.ringkasan')
        @include('guru.presensi.status-hari-ini')
        @include('guru.presensi.riwayat')
    </div>
@endsection
