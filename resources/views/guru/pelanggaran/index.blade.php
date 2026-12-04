@extends('layouts.guru')

@section('title', 'Catat Pelanggaran')
@section('back_url', route('dashboard'))
@section('title_class', 'text-slate-900')

@section('content')
<div class="space-y-4">
    <header class="rounded-3xl bg-emerald-900 p-5 text-white">
        <h1 class="text-xl font-extrabold">Catat Pelanggaran</h1>
        <p class="mt-1 text-sm text-emerald-100">Pilih kelas, siswa, dan bentuk pelanggaran.</p>
    </header>

    @if(session('success'))
        <p role="status" class="rounded-2xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-900">{{ session('success') }}</p>
    @endif
    @if($errors->any())
        <div role="alert" class="rounded-2xl bg-rose-50 p-4 text-sm text-rose-900">
            @foreach($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    @if($kelas->isEmpty())
        <p class="rounded-2xl bg-white p-4 text-sm text-slate-700">Akun Anda belum memiliki kelas mengajar atau kelas perwalian.</p>
    @else
        @include('guru.pelanggaran.form')
    @endif
</div>
@endsection
