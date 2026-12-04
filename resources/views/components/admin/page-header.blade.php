@props(['judul', 'deskripsi', 'ikon'])

<header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-blue-950 p-5 text-white sm:p-7">
    <div class="flex items-start gap-4">
        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-blue-800 text-xl" aria-hidden="true">
            <i class="ti {{ $ikon }}"></i>
        </span>
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight">{{ $judul }}</h1>
            <p class="mt-1 text-sm text-blue-100">{{ $deskripsi }}</p>
        </div>
    </div>
    {{ $slot }}
</header>
