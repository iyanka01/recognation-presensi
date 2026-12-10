@extends('bendahara.layout')
@section('title', 'Login Bendahara')
@section('content')
<a href="{{ route('admin.index') }}">← Pilihan Panel</a>
<h1>Login Bendahara</h1>
<form method="POST" action="{{ route('bendahara.login.store') }}" class="form-panel">
    @csrf
    <label for="username">Username</label>
    <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required>
    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button type="submit">Masuk ke Keuangan</button>
</form>
<p>Untuk aktivasi pertama, gunakan kata sandi akun Guru yang ditautkan oleh Admin Utama.</p>
@endsection
