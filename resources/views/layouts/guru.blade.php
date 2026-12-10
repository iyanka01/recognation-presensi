<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <script src="{{ asset('assets/portal/tema.js') }}"></script>
    <title>@yield('title', 'Guru Panel') – Mayantara</title>
    @php
        $appFavicon = !empty($globalLembaga->logo) ? asset('storage/'.$globalLembaga->logo) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $appFavicon }}">
    <link rel="shortcut icon" href="{{ $appFavicon }}">
    <link rel="apple-touch-icon" href="{{ $appFavicon }}">
    {{-- Menggunakan Google Font Plus Jakarta Sans & Inter untuk tipografi yang tajam, tegas & solid --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #064e3b; /* Deep Emerald Green */
            overscroll-behavior: none;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .page-content { animation: fadeUp 0.25s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/guru/portal.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/portal/shared.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/portal/tema.css') }}">
</head>
<body class="portal-bersama guru-portal text-slate-900 antialiased @yield('body_class') selection:bg-emerald-600 selection:text-white" style="@yield('body_style')">

    @include('guru.navigasi.header')

    {{-- ============ MAIN CONTENT ============ --}}
    <main class="max-w-md mx-auto px-4 pt-4 safe-bottom page-content">
        @include('guru.navigasi.kembali')

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-300 rounded-2xl text-xs sm:text-sm text-emerald-900 font-bold flex items-center gap-2.5 shadow-sm animate-fade-in">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        @if(session('error'))
        <div class="mb-4 px-4 py-3 bg-rose-50 border border-rose-300 rounded-2xl text-xs sm:text-sm text-rose-900 font-bold flex items-center gap-2.5 shadow-sm animate-fade-in">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @yield('content')
    </main>

    @include('guru.navigasi.bawah')

    @stack('scripts')
</body>
</html>
