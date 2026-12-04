@extends('layouts.siswa')

@section('title', 'Jadwal Pelajaran')
@section('back_url', route('siswa.dashboard'))

@section('content')
<div class="space-y-4">
    <div class="rounded-3xl bg-emerald-900 p-5 text-white">
        <h1 class="text-xl font-extrabold">Jadwal Pelajaran</h1>
        <p class="mt-1 text-sm text-emerald-100">
            {{ $siswa->kelas?->nama_rombel ?? 'Kelas belum ditetapkan' }}
        </p>
    </div>

    @include('siswa-portal.jadwal.pilihan-hari')
    @include('siswa-portal.jadwal.daftar')
</div>
@endsection
