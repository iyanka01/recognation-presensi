@php
    [$label, $warna] = match ($status) {
        'pending' => ['Menunggu', 'bg-amber-100 text-amber-900'],
        'rejected' => ['Ditolak', 'bg-rose-100 text-rose-900'],
        default => ['Disetujui', 'bg-emerald-100 text-emerald-900'],
    };
@endphp

<span class="rounded-full px-3 py-1 text-xs font-bold {{ $warna }}">{{ $label }}</span>
