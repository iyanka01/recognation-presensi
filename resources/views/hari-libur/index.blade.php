@extends('layouts.app')
@section('title', 'Hari Libur')

@section('content')
<div class="mx-auto max-w-6xl space-y-5">
    <x-admin.page-header judul="Hari Libur" deskripsi="Atur libur mingguan dan tanggal tertentu untuk Jam Absensi dan Laporan Presensi Harian." ikon="ti-calendar-off">
        <a href="{{ route('hari-libur.index', ['tambah' => 1]) }}#form-hari-libur" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 hover:bg-blue-50">
            <i class="ti ti-plus" aria-hidden="true"></i> Tambah Libur
        </a>
    </x-admin.page-header>

    <p class="rounded-xl border border-blue-100 bg-blue-50 p-3.5 text-sm text-blue-950">
        @if($departemenId)
            Kalender memuat libur departemen Anda dan libur untuk semua departemen.
        @else
            Tetapkan libur untuk satu departemen atau semua departemen. Tinjau cakupan entri lama yang masih berlaku bersama.
        @endif
    </p>

    @if(request()->boolean('tambah') || $errors->any())
        @include('hari-libur.form')
    @endif

    <div class="grid items-start gap-4 lg:grid-cols-2">
        @include('hari-libur.daftar', [
            'judul' => 'Libur Mingguan', 'ikon' => 'ti-repeat', 'rutin' => true,
            'daftar' => $liburs->where('tipe', 'hari'),
        ])
        @include('hari-libur.daftar', [
            'judul' => 'Libur Tanggal Tertentu', 'ikon' => 'ti-calendar-event', 'rutin' => false,
            'daftar' => $liburs->where('tipe', '!=', 'hari'),
        ])
    </div>
</div>
@endsection
