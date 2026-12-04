<form method="GET" action="{{ $filterUrl }}" class="flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4">
    <div x-data="{ departemen: @js($departemenAktif ?? ''), kelas: @js($filter['kelas_id'] ?? ''), siswa: @js($filter['siswa_id'] ?? '') }"
        class="flex flex-wrap items-end gap-3">
        @if(auth()->user()->isPusat())
            <label class="grid gap-1 text-sm font-medium">Departemen
                <select name="departemen_id" x-model="departemen" @change="kelas = ''; siswa = ''" class="max-w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Semua departemen</option>
                    @foreach($departemenOptions as $item)
                        <option value="{{ $item->id }}" @selected($departemenAktif === $item->id)>{{ $item->nama_departemen }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label class="grid gap-1 text-sm font-medium">Kelas
            <select name="kelas_id" x-model="kelas" @change="siswa = ''" class="max-w-full rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Semua kelas</option>
                @foreach($kelas as $item)
                    <option value="{{ $item->id }}" data-departemen="{{ $item->departemen_id }}"
                        :hidden="departemen && departemen !== $el.dataset.departemen"
                        :disabled="departemen && departemen !== $el.dataset.departemen"
                        @selected(($filter['kelas_id'] ?? null) === $item->id)>{{ $item->nama_rombel }}</option>
                @endforeach
            </select>
        </label>
        <label class="grid gap-1 text-sm font-medium">Siswa
            <select name="siswa_id" x-model="siswa" class="max-w-full rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Semua siswa</option>
                @php($kelasById = $kelas->keyBy('id'))
                @foreach($siswa as $item)
                    <option value="{{ $item->id }}" data-kelas="{{ $item->kelas_id }}" data-departemen="{{ $kelasById->get($item->kelas_id)?->departemen_id }}"
                        :hidden="(kelas && kelas !== $el.dataset.kelas) || (departemen && departemen !== $el.dataset.departemen)"
                        :disabled="(kelas && kelas !== $el.dataset.kelas) || (departemen && departemen !== $el.dataset.departemen)"
                        @selected(($filter['siswa_id'] ?? null) === $item->id)>{{ $item->nama_lengkap }} · {{ $item->nis }}</option>
                @endforeach
            </select>
        </label>
    </div>
    <label class="grid gap-1 text-sm font-medium">Dari tanggal
        <input type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" class="rounded-lg border border-slate-300 px-3 py-2">
    </label>
    <label class="grid gap-1 text-sm font-medium">Sampai tanggal
        <input type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="rounded-lg border border-slate-300 px-3 py-2">
    </label>
    <button class="rounded-lg bg-emerald-800 px-4 py-2 text-sm font-semibold text-white">Tampilkan</button>
    <a href="{{ $filterUrl }}" class="px-2 py-2 text-sm font-semibold text-emerald-800">Reset</a>
</form>
