@extends('layouts.guru')

@section('title', ($modePonpes ?? false) ? 'Jadwal Ponpes' : 'Absensi Mata Pelajaran')
@section('back_url', route('dashboard'))
@section('body_class', 'bg-slate-50 min-h-screen')
@section('title_class', 'text-slate-900')
@section('back_btn_class', 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/guru/absen-mapel.css') }}">
@endpush

@section('content')
    <div class="absen-mapel-page">
        @if($modePonpes ?? false)
            @include('guru.jadwal.ponpes-tab')
        @endif
        @if(($tampilanPonpes ?? 'agenda') === 'kalender')
            @include('guru.jadwal.ponpes-kalender')
        @else
            @include('absensi-mapel.filter-tanggal')
            @if($modePonpes ?? false)
                @include('guru.jadwal.ponpes-periode')
            @endif
        @endif
        @if($liburPonpes ?? false)
            <p class="absen-mapel-notice">Hari libur Ponpes.</p>
        @endif
        <section aria-labelledby="absen-mapel-judul">
            <div class="absen-mapel-title">
                <h2 id="absen-mapel-judul">{{ \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}</h2>
                <span>{{ $jadwals->count() }} sesi</span>
            </div>
            <ul class="absen-mapel-list">
                @forelse($jadwals as $sesi)
                    @include('absensi-mapel.kartu-sesi')
                @empty
                    <li class="absen-mapel-empty">{{ ($modePonpes ?? false) ? 'Tidak ada sesi Ponpes yang ditugaskan pada tanggal ini.' : 'Tidak ada jadwal mengajar pada tanggal ini.' }}</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
