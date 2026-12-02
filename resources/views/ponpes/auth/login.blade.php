<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Panel Ponpes</title>
    <link rel="stylesheet" href="{{ asset('assets/ponpes/login.css') }}">
</head>
<body>
    <main class="login-shell">
        @if($profil?->latar_login)
            <img class="backdrop" src="{{ asset('storage/'.$profil->latar_login) }}" alt="">
        @endif
        <header class="identity">
            <div class="brand">
                @if($profil?->logo)
                    <img src="{{ asset('storage/'.$profil->logo) }}" width="44" height="44" alt="">
                @else
                    <span class="monogram" aria-hidden="true">P</span>
                @endif
                <strong>{{ $profil?->nama ?: 'Panel Ponpes' }}</strong>
            </div>
            <p class="identity-title">Sistem Informasi<br><em>Pesantren</em></p>
            <p class="identity-note">Kelola santri, jadwal mengajar, dan presensi pesantren.</p>
        </header>
        <section class="entry" aria-labelledby="login-title">
            <div class="entry-inner">
                @if($profil?->logo)
                    <img class="entry-logo" src="{{ asset('storage/'.$profil->logo) }}" width="64" height="64" alt="">
                @endif
                <h1 id="login-title">Masuk Panel Ponpes</h1>
                <p class="intro">Gunakan akun administrator pesantren Anda.</p>
                @include('ponpes.layouts.messages')
                <form action="{{ route('ponpes.login.store') }}" method="POST">
                    @csrf
                    <label for="username">Nama pengguna</label>
                    <input id="username" name="username" value="{{ old('username') }}" maxlength="100" required autocomplete="username" autocapitalize="none" spellcheck="false">
                    <label for="password">Kata sandi</label>
                    <div class="password-field">
                        <input id="password" type="password" name="password" maxlength="255" required autocomplete="current-password">
                        <button id="show-password" type="button" hidden aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
                    </div>
                    <button class="submit" type="submit">Masuk <span aria-hidden="true">→</span></button>
                </form>
            </div>
        </section>
    </main>
    <script>
        const toggle = document.getElementById('show-password');
        const password = document.getElementById('password');
        toggle.hidden = false;
        toggle.addEventListener('click', () => {
            const visible = password.type === 'password';
            password.type = visible ? 'text' : 'password';
            toggle.textContent = visible ? 'Tutup' : 'Lihat';
            toggle.setAttribute('aria-pressed', String(visible));
        });
    </script>
</body>
</html>
