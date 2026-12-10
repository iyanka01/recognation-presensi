<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <script src="{{ asset('assets/portal/tema.js') }}"></script>
    @php
        $appTitleSiswa = (isset($globalLembaga) && $globalLembaga && $globalLembaga->nama_yayasan)
            ? $globalLembaga->nama_yayasan
            : ((isset($globalLembaga) && $globalLembaga && $globalLembaga->nama_lembaga)
                ? $globalLembaga->nama_lembaga
                : 'Sistem Presensi');
    @endphp
    <title>@yield('title', 'Portal Siswa & Wali Murid') – {{ $appTitleSiswa }}</title>
    @php
        $appFavicon = (isset($globalLembaga) && $globalLembaga->logo) ? Storage::url($globalLembaga->logo) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $appFavicon }}">
    <link rel="shortcut icon" href="{{ $appFavicon }}">
    <link rel="apple-touch-icon" href="{{ $appFavicon }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/siswa/portal.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/portal/shared.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/portal/tema.css') }}">
</head>
<body class="portal-bersama siswa-portal">
    @include('siswa-portal.navigasi.header')

    {{-- ============ MAIN CONTENT ============ --}}
    <main class="max-w-md mx-auto px-4 pt-4 safe-bottom page-content">
        @hasSection('back_url')
        <div class="flex items-center gap-2 mb-3">
            <a href="@yield('back_url')" class="w-8 h-8 rounded-xl siswa-kembali flex items-center justify-center transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <span class="siswa-judul-kembali font-bold text-sm">@yield('title')</span>
        </div>
        @endif

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="mb-4 p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-emerald-800 text-xs sm:text-sm font-semibold shadow-sm animate-fade-in">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="flex-1">{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-4 p-3.5 bg-rose-50 border border-rose-200 rounded-2xl flex items-center gap-3 text-rose-800 text-xs sm:text-sm font-semibold shadow-sm animate-fade-in">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span class="flex-1">{{ session('error') }}</span>
        </div>
        @endif

        @yield('content')
    </main>

    @include('siswa-portal.navigasi.bawah')

    @stack('scripts')
</body>
</html>
