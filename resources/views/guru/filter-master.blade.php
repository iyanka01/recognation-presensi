<section aria-label="Filter dan pengelolaan data guru" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
    <label class="grid min-w-0 flex-1 gap-1.5 text-sm font-semibold text-slate-800">
        Cari guru
        <input type="search" x-model="searchQuery" placeholder="Nama, NRY/NIP, atau jabatan"
            class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
    </label>
    @if($isPusat)
        <form method="GET" action="{{ route('guru.index') }}" class="flex min-w-0 flex-1 flex-wrap items-end gap-2">
            <label class="grid min-w-0 flex-1 gap-1.5 text-sm font-semibold text-slate-800">
                Departemen
                <select name="departemen_id" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="">Semua departemen</option>
                    @foreach($departemens as $departemen)
                        <option value="{{ $departemen->id }}" @selected($departemenId === $departemen->id)>{{ $departemen->nama_departemen }}</option>
                    @endforeach
                </select>
            </label>
            <button class="min-h-11 rounded-xl bg-blue-800 px-4 text-sm font-semibold text-white hover:bg-blue-900">Tampilkan</button>
        </form>
    @endif
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" @click="openSyncModal()" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-blue-200 px-3 text-sm font-semibold text-blue-900 hover:bg-blue-50">
            <i class="ti ti-brand-telegram" aria-hidden="true"></i> Sinkronkan Telegram
        </button>
        <button type="button" @click="$dispatch('open-guru-import-modal')" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-blue-200 px-3 text-sm font-semibold text-blue-900 hover:bg-blue-50">
            <i class="ti ti-file-spreadsheet" aria-hidden="true"></i> Import Excel
        </button>
    </div>
</section>
