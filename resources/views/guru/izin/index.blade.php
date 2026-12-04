@extends('layouts.guru')

@section('title', 'Izin dan Cuti')
@section('back_url', route('dashboard'))
@section('body_class', 'bg-slate-50 min-h-screen')
@section('title_class', 'text-slate-900')
@section('back_btn_class', 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/guru/izin.css') }}">
@endpush

@section('content')
    <div class="space-y-4 pb-6">
        @include('guru.izin.ringkasan')
        @include('guru.izin.riwayat')
    </div>
    @include('guru.izin.form')
@endsection

@push('scripts')
    <script defer src="{{ asset('assets/guru/izin.js') }}"></script>
@endpush
