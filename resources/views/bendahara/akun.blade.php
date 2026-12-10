@extends('bendahara.layout')
@section('title', $akun->password ? 'Akun Bendahara' : 'Aktivasi Akun Bendahara')
@section('content')
<a href="{{ $akun->password ? route('bendahara.dashboard') : route('admin.index') }}">← Kembali</a>
<h1>{{ $akun->password ? 'Akun Bendahara' : 'Aktivasi Akun Bendahara' }}</h1>
<p>Setel username dan kata sandi khusus untuk panel Bendahara.</p>
<form method="POST" action="{{ route('bendahara.akun.update') }}" class="form-panel">
    @csrf @method('PUT')
    <label for="username">Username Bendahara</label>
    <input id="username" name="username" value="{{ old('username', $akun->username) }}" autocomplete="username" required>
    <label for="password-sekarang">{{ $akun->password ? 'Kata sandi Bendahara saat ini' : 'Kata sandi akun Guru' }}</label>
    <input id="password-sekarang" name="password_sekarang" type="password" autocomplete="current-password" required>
    <label for="password">Kata sandi Bendahara baru</label>
    <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" @required(!$akun->password)>
    @if($akun->password)<small>Kosongkan untuk memakai kata sandi yang sekarang.</small>@endif
    <label for="password-confirmation">Ulangi kata sandi baru</label>
    <input id="password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" @required(!$akun->password)>
    <button type="submit">Simpan kredensial</button>
</form>
@unless($akun->password)
<form method="POST" action="{{ route('bendahara.logout') }}" class="form-keluar">
    @csrf
    <button type="submit" class="sekunder">Keluar</button>
</form>
@endunless
@endsection
