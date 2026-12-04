@php
    $jumlahStatus = $izins->countBy(fn ($izin) => $izin->status_approval ?? 'approved');
@endphp

<dl class="grid grid-cols-1 gap-3 sm:grid-cols-3">
    @foreach([
        ['Menunggu', 'pending', 'ti-clock', 'bg-amber-50 text-amber-900'],
        ['Disetujui', 'approved', 'ti-circle-check', 'bg-blue-50 text-blue-900'],
        ['Ditolak', 'rejected', 'ti-circle-x', 'bg-rose-50 text-rose-900'],
    ] as [$label, $status, $ikon, $warna])
        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4">
            <span aria-hidden="true" class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-lg {{ $warna }}"><i class="ti {{ $ikon }}"></i></span>
            <div>
                <dt class="text-sm font-semibold text-slate-700">{{ $label }}</dt>
                <dd class="text-xl font-extrabold tabular-nums text-slate-900">{{ $jumlahStatus->get($status, 0) }}</dd>
            </div>
        </div>
    @endforeach
</dl>
