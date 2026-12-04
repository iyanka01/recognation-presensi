@extends('layouts.siswa')

@section('title', 'Pengajuan Izin / Sakit')
@section('back_url', route('siswa.dashboard'))

@section('content')
<div class="space-y-4">
    @include('siswa-portal.izin.header')

    <details class="rounded-3xl border border-emerald-100 bg-white p-4 shadow-sm" @if($errors->any() || session('error')) open @endif>
        <summary class="cursor-pointer rounded-xl bg-emerald-800 px-4 py-3 text-sm font-bold text-white">Ajukan Izin</summary>
        @include('siswa-portal.izin.formulir')
    </details>

    @include('siswa-portal.izin.riwayat')
</div>
@endsection
