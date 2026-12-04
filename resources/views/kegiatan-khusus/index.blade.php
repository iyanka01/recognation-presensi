@extends('layouts.app')

@section('title', 'Absen Kegiatan Khusus')

@section('content')
<div class="mx-auto max-w-7xl space-y-5">
    <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-blue-950 p-5 text-white sm:p-7">
        <div class="flex items-start gap-4">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-blue-800 text-xl" aria-hidden="true"><i class="ti ti-calendar-event"></i></span>
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">Absen Kegiatan Khusus</h1>
                <p class="mt-1 text-sm text-blue-100">Kelola agenda, peserta, dan scanner QR kegiatan sekolah.</p>
            </div>
        </div>
        <button type="button" onclick="openModal('modal-tambah')" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 hover:bg-blue-50">
            <i class="ti ti-plus" aria-hidden="true"></i> Tambah Kegiatan
        </button>
    </header>

    @if(session('success') || session('error') || $errors->any())
        <div role="{{ session('error') || $errors->any() ? 'alert' : 'status' }}" class="rounded-xl border bg-white p-4 text-sm font-medium text-slate-800">
            @if(session('success')) <p>{{ session('success') }}</p> @endif
            @if(session('error')) <p>{{ session('error') }}</p> @endif
            @foreach($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    @include('kegiatan-khusus.filter')
    @include('kegiatan-khusus.daftar')
</div>

@include('kegiatan-khusus.modals')
@endsection
