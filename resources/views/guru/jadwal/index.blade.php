@extends('layouts.guru')

@section('title', 'Jadwal Mengajar')
@section('back_url', route('dashboard'))
@section('body_class', 'bg-slate-50 min-h-screen')
@section('title_class', 'text-slate-900')
@section('back_btn_class', 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 shadow-sm')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/guru/jadwal.css') }}">
@endpush

@section('content')
    <div class="guru-jadwal">
        @include('guru.jadwal.pilih-tanggal')
        @include('guru.jadwal.pilih-hari')
        @include('guru.jadwal.daftar-sesi')
        <a class="guru-jadwal-ponpes" href="{{ route('absensi-mapel.index', ['mode' => 'ponpes']) }}">
            Jadwal &amp; Absen Ponpes <span aria-hidden="true">→</span>
        </a>
    </div>
@endsection
