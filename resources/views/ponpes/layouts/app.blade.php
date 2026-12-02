<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Panel Ponpes')</title>
    <link rel="stylesheet" href="{{ asset('assets/ponpes/panel.css') }}">
    @stack('styles')
</head>
<body>
    @if(auth('ponpes')->check() && !request()->routeIs('ponpes.login', 'ponpes.login.store'))
        <div class="shell">
            <input type="checkbox" id="ponpes-menu" class="menu-state" aria-label="Tampilkan navigasi Ponpes">
            @include('ponpes.navigation.sidebar')
            <div class="workspace">
                <header class="topbar">
                    <label for="ponpes-menu" class="menu-trigger"><i class="ti ti-menu-2" aria-hidden="true"></i><span>Menu</span></label>
                    <strong>@yield('title', 'Panel Ponpes')</strong>
                    <a class="account-link" href="{{ route('ponpes.akun.index') }}" aria-label="Pengaturan akun Ponpes">
                        <i class="ti ti-user-circle" aria-hidden="true"></i><span>{{ auth('ponpes')->user()->username }}</span>
                    </a>
                </header>
                <main id="konten" class="content">
                    @include('ponpes.layouts.messages')
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <main class="login">
            @include('ponpes.layouts.messages')
            @yield('content')
        </main>
    @endif
</body>
</html>
