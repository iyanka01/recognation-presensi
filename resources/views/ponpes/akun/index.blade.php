@extends('ponpes.layouts.app')
@section('title', 'Ubah Kata Sandi Ponpes')
@section('content')
    <h1>Ubah Kata Sandi</h1>
    <form class="card stack" method="POST" action="{{ route('ponpes.akun.update') }}">
        @csrf
        @method('PUT')
        <label>Kata sandi saat ini <input type="password" name="current_password" autocomplete="current-password" required></label>
        <label>Kata sandi baru <input type="password" name="password" minlength="12" autocomplete="new-password" required></label>
        <label>Ulangi kata sandi baru <input type="password" name="password_confirmation" minlength="12" autocomplete="new-password" required></label>
        <div><button>Simpan kata sandi</button></div>
    </form>
@endsection
