<form method="GET" action="{{ route('kegiatan-khusus.index') }}" aria-label="Filter kegiatan"
    class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex sm:flex-wrap sm:items-end sm:p-5">
    <label class="grid min-w-0 gap-1.5 text-sm font-semibold text-slate-800 sm:flex-1">
        Cari kegiatan
        <input type="search" name="search" value="{{ $search }}" placeholder="Nama atau kode kegiatan"
            class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
    </label>
    <label class="grid gap-1.5 text-sm font-semibold text-slate-800">
        Status
        <select name="status" class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
            <option value="">Semua status</option>
            <option value="Aktif" @selected($status === 'Aktif')>Aktif</option>
            <option value="Selesai" @selected($status === 'Selesai')>Selesai</option>
        </select>
    </label>
    <button class="min-h-11 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Tampilkan</button>
    @if(filled($search) || filled($status))
        <a href="{{ route('kegiatan-khusus.index') }}" class="inline-flex min-h-11 items-center px-2 text-sm font-semibold text-blue-800">Reset</a>
    @endif
</form>
