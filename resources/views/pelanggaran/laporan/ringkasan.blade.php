<dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
    @foreach([
        ['Jumlah pelanggaran', $ringkasan->jumlah, 'kejadian', 'ti-clipboard-list'],
        ['Total bobot', $ringkasan->bobot, 'poin', 'ti-chart-bar'],
    ] as [$label, $nilai, $satuan, $ikon])
        <div class="flex items-center gap-4 rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm sm:p-5">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-50 text-xl text-emerald-800" aria-hidden="true">
                <i class="ti {{ $ikon }}"></i>
            </span>
            <div>
                <dt class="text-sm font-semibold text-slate-700">{{ $label }}</dt>
                <dd class="mt-1 flex flex-wrap items-baseline gap-1.5">
                    <span class="text-2xl font-extrabold tabular-nums text-emerald-950">{{ number_format($nilai, 0, ',', '.') }}</span>
                    <span class="text-sm text-slate-600">{{ $satuan }}</span>
                </dd>
            </div>
        </div>
    @endforeach
</dl>
