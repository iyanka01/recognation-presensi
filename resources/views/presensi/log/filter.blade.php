<form action="{{ route('presensi.index') }}" method="GET" aria-label="Filter log presensi"
    class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex sm:flex-wrap sm:items-end sm:p-5">
    @if(auth()->guard('web')->user()?->isPusat())
        <label class="grid min-w-0 gap-1.5 text-sm font-semibold text-slate-800 sm:flex-1" for="log-departemen">
            Departemen
            <select id="log-departemen" name="departemen_id" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                <option value="all">Semua departemen</option>
                @foreach($departemens as $dep)
                    <option value="{{ $dep->id }}" @selected(($departemenId ?? '') === $dep->id)>{{ $dep->kode_departemen }} · {{ $dep->nama_departemen }}</option>
                @endforeach
            </select>
        </label>
    @endif
    <label class="grid min-w-0 gap-1.5 text-sm font-semibold text-slate-800" for="log-tanggal">
        Tanggal presensi
        <input id="log-tanggal" type="date" name="tanggal" value="{{ $tanggal }}" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
    </label>
    <button class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-800 px-4 text-sm font-semibold text-white hover:bg-blue-900">
        <i class="ti ti-filter" aria-hidden="true"></i> Tampilkan
    </button>
</form>
