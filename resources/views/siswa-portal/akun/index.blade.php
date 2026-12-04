@extends('layouts.siswa')

@section('title', 'Pengaturan')
@section('back_url', route('siswa.dashboard'))

@section('content')
<div class="space-y-4">
    @include('siswa-portal.akun.profil')
    @include('siswa-portal.akun.menu')
</div>
@endsection
