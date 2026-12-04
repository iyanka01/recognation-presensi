@extends('layouts.app')

@section('title', 'Kategori Pelanggaran')

@section('content')
@php
    $kelola = auth()->user()->isPusat();
    $url = route('pelanggaran.master', 'kategori');
@endphp

<div class="tema-pelanggaran mx-auto max-w-6xl space-y-5">
    <header class="flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-emerald-950 p-5 text-white sm:p-7">
        <div class="flex items-start gap-4">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-800 text-xl" aria-hidden="true">
                <i class="ti ti-category"></i>
            </span>
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">Kategori Pelanggaran</h1>
                <p class="mt-1 text-sm text-emerald-100">Kelompokkan bentuk pelanggaran berdasarkan jenisnya.</p>
            </div>
        </div>
        @if($kelola && !$edit)
            <a href="{{ route('pelanggaran.master', ['modul' => 'kategori', 'tambah' => 1]) }}#form-kategori"
                class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-emerald-950 hover:bg-emerald-50">
                <i class="ti ti-plus" aria-hidden="true"></i> Tambah Kategori
            </a>
        @endif
    </header>

    @include('pelanggaran.pesan')

    @if($kelola && ($edit || request()->boolean('tambah') || $errors->has('nama')))
        @include('pelanggaran.kategori.form')
    @endif

    @include('pelanggaran.kategori.daftar')
</div>
@endsection
