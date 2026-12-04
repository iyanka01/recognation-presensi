@extends('layouts.app')

@section('title', 'Log Presensi')

@section('content')
<div class="mx-auto max-w-7xl space-y-5">
    <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-blue-950 p-5 text-white sm:p-7">
        <div class="flex items-start gap-4">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-blue-800 text-xl" aria-hidden="true"><i class="ti ti-clipboard-list"></i></span>
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">Log Presensi Harian</h1>
                <p class="mt-1 text-sm text-blue-100">Pantau jam masuk, jam pulang, dan lokasi presensi siswa serta pegawai.</p>
            </div>
        </div>
        <a href="{{ route('presensi.scan') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 hover:bg-blue-50">
            <i class="ti ti-qrcode" aria-hidden="true"></i> Buka Scanner
        </a>
    </header>

    @if(session('success') || session('error'))
        <p role="status" class="rounded-xl border p-4 text-sm font-semibold {{ session('error') ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-blue-200 bg-blue-50 text-blue-900' }}">
            {{ session('error') ?? session('success') }}
        </p>
    @endif

    @include('presensi.log.filter')
    @include('presensi.log.tabel')
</div>
@endsection
