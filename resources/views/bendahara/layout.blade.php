<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Mayantara Presensi</title>
    <link rel="stylesheet" href="{{ asset('assets/bendahara/panel.css') }}?v=10">
    <script src="{{ asset('assets/bendahara/dialog.js') }}?v=2" defer></script>
</head>
@php
    $akunPanel = request()->routeIs('bendahara.*') && !request()->routeIs('bendahara.login', 'bendahara.spp.kuitansi', 'bendahara.pengeluaran.kuitansi')
        && !($cetak ?? false)
        ? auth('bendahara')->user()
        : null;
    $panelAktif = filled($akunPanel?->password);
@endphp
<body class="{{ $panelAktif ? 'badan-panel' : 'badan-publik' }}">
    @if($panelAktif)
        @include('bendahara.navigasi')
    @endif
    <main class="ruang-panel @yield('width', 'ruang-form')">
        @unless($panelAktif)
            <header class="merek-panel">
                @if($globalLembaga?->logo)
                    <img src="{{ Storage::url($globalLembaga->logo) }}" width="52" height="52" alt="">
                @endif
                <span>{{ $globalLembaga?->nama_yayasan ?: ($globalLembaga?->nama_lembaga ?: 'Mayantara Presensi') }}</span>
            </header>
        @endunless
        @if(session('success'))<p class="pesan-panel" role="status">{{ session('success') }}</p>@endif
        @if(session('error'))<p class="pesan-panel pesan-error" role="alert">{{ session('error') }}</p>@endif
        @if($errors->any())
            <ul class="pesan-panel pesan-error" role="alert">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</body>
</html>
