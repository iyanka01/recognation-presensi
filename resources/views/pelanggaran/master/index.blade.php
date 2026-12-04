@extends('layouts.app')

@section('title', 'Bentuk Pelanggaran')

@section('content')
@php
    $kelola = auth()->user()->isPusat();
    $url = route('pelanggaran.master', 'bentuk');
@endphp

<div class="tema-pelanggaran mx-auto max-w-6xl space-y-5">
    <header class="flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-emerald-950 p-5 text-white sm:p-7">
        <div class="flex items-start gap-4">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-800 text-xl" aria-hidden="true"><i class="ti ti-list-details"></i></span>
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">Bentuk Pelanggaran</h1>
                <p class="mt-1 text-sm text-emerald-100">Kelola bentuk pelanggaran dan bobot poinnya per kategori.</p>
            </div>
        </div>
        @if($kelola && !$edit && $kategori->isNotEmpty())
            <a href="{{ route('pelanggaran.master', ['modul' => 'bentuk', 'tambah' => 1, 'kategori_id' => request('kategori_id')]) }}#form-bentuk"
                class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-emerald-950 hover:bg-emerald-50">
                <i class="ti ti-plus" aria-hidden="true"></i> Tambah Bentuk
            </a>
        @endif
    </header>

    @include('pelanggaran.pesan')

    @if($kelola && ($edit || request()->boolean('tambah') || $errors->hasAny(['nama', 'kategori_id', 'bobot'])))
        @include('pelanggaran.master.form')
    @endif

    @include('pelanggaran.master.daftar')
</div>
@endsection
