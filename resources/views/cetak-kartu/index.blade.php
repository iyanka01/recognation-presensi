@extends('layouts.app')

@section('title', 'Cetak Kartu ID')

@section('content')
<div class="mx-auto max-w-7xl space-y-5">
    <x-admin.page-header judul="Cetak Kartu ID" deskripsi="Pilih pemilik kartu dan tema, lalu periksa pratinjau sebelum mencetak." ikon="ti-id">
        @if($departemen)
            <span class="rounded-xl bg-blue-800 px-3.5 py-2 text-sm font-semibold text-white">{{ $departemen->nama_departemen }}</span>
        @endif
    </x-admin.page-header>

    @if(session('error') || $errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
            @if(session('error')) <p>{{ session('error') }}</p> @endif
            @foreach($errors->all() as $pesan) <p>{{ $pesan }}</p> @endforeach
        </div>
    @endif

    @if(auth()->guard('web')->user()->isPusat())
        <form method="GET" action="{{ route('cetak-kartu.index') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4">
            <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Departemen
                <select name="departemen_id" class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="">Semua departemen</option>
                    @foreach($departemenList as $item)
                        <option value="{{ $item->id }}" @selected($departemen?->id === $item->id)>{{ $item->nama_departemen }}</option>
                    @endforeach
                </select>
            </label>
            <button class="min-h-11 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Tampilkan</button>
        </form>
    @endif

    <div class="grid items-start gap-5 lg:grid-cols-[1.2fr_1fr]">
        @include('cetak-kartu.form-cetak')
        @include('cetak-kartu.template')
    </div>
</div>

@include('cetak-kartu.skrip')
@endsection
