@extends('layouts.guru')

@section('title', 'Pengaturan Akun')
@section('back_url', route('dashboard'))
@section('body_class', 'bg-slate-50 min-h-screen')
@section('title_class', 'text-slate-900')
@section('back_btn_class', 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/guru/akun.css') }}">
@endpush

@section('content')
<div class="guru-akun space-y-4">
    @if ($errors->any())
    <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-xs sm:text-sm text-rose-700 space-y-1.5 shadow-sm">
        <p class="font-bold flex items-center gap-1.5">
            <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Terdapat kesalahan pada input Anda:
        </p>
        <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    @include('guru.akun.identitas')
    @include('guru.akun.menu')
    @include('guru.akun.keluar')
</div>
@endsection

@push('scripts')
    <script defer src="{{ asset('assets/guru/akun.js') }}"></script>
@endpush
