@extends('layouts.app')

@php
    $labelTipe = match ($tipe) {
        'siswa' => 'Siswa',
        'pegawai' => 'Pegawai',
        default => null,
    };
    $judulIzin = $labelTipe ? "Perizinan $labelTipe" : 'Input Perizinan';
    $parameterTipe = $tipe ? ['tipe' => $tipe] : [];
@endphp

@section('title', $judulIzin)

@section('content')
<div class="mx-auto max-w-7xl space-y-5">
    <x-admin.page-header :judul="$judulIzin" :deskripsi="'Catat ketidakhadiran dan tinjau pengajuan izin '.($labelTipe ? strtolower($labelTipe) : 'siswa dan pegawai').'.'" ikon="ti-file-text">
        <button type="button" @click="$dispatch('buka-form-izin-admin')" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 hover:bg-blue-50">
            <i class="ti ti-plus" aria-hidden="true"></i> Catat Izin
        </button>
    </x-admin.page-header>

    @if(session('success') || session('error') || $errors->any())
        <div role="{{ session('error') || $errors->any() ? 'alert' : 'status' }}" class="rounded-xl border bg-white p-4 text-sm font-medium text-slate-800">
            @if(session('success')) <p>{{ session('success') }}</p> @endif
            @if(session('error')) <p>{{ session('error') }}</p> @endif
            @foreach($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('izin.index') }}" method="GET" aria-label="Filter tanggal perizinan"
        class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4">
        @if($tipe) <input type="hidden" name="tipe" value="{{ $tipe }}"> @endif
        <label class="grid gap-1.5 text-sm font-semibold text-slate-800">
            Tanggal izin
            <input type="date" name="tanggal" value="{{ $tanggal }}" required class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
        </label>
        <button class="min-h-11 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Tampilkan</button>
    </form>

    @include('izin.ringkasan')
    @include('izin.tabel')
</div>
@include('izin.form')
@endsection
