<fieldset class="min-w-0 space-y-2.5">
    <legend class="text-sm font-bold text-emerald-950">Pilih siswa</legend>
    <div class="flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-3 focus-within:border-emerald-600 focus-within:ring-2 focus-within:ring-emerald-100">
        <i class="ti ti-search text-slate-500" aria-hidden="true"></i>
        <label for="cari-siswa-pelanggaran" class="sr-only">Cari siswa berdasarkan nama atau NIS</label>
        <input id="cari-siswa-pelanggaran" type="search" x-model="cariSiswa" @keydown.enter.prevent
            placeholder="Cari nama atau NIS" autocomplete="off"
            class="min-h-11 min-w-0 flex-1 border-0 bg-transparent text-sm text-slate-900 focus:outline-none">
    </div>

    <div class="max-h-64 space-y-1 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50 p-1.5" x-ref="daftarSiswa">
        @foreach($siswa as $item)
            <label data-cari="{{ $item->nama_lengkap }} {{ $item->nis }}"
                x-show="$el.dataset.cari.toLowerCase().includes(cariSiswa.trim().toLowerCase()) || $el.querySelector('input').checked"
                class="flex min-h-14 cursor-pointer items-center gap-3 rounded-lg border border-transparent bg-white px-3 py-2 hover:border-emerald-200 hover:bg-emerald-50 has-checked:border-emerald-600 has-checked:bg-emerald-50">
                <input type="radio" name="siswa_id" value="{{ $item->id }}" @checked(old('siswa_id') === $item->id)
                    @invalid="cariSiswa = ''" required class="h-4 w-4 shrink-0 accent-emerald-800">
                <span class="min-w-0">
                    <span class="block break-words text-sm font-bold text-slate-900">{{ $item->nama_lengkap }}</span>
                    <span class="block text-xs text-slate-600">NIS {{ $item->nis }}</span>
                </span>
            </label>
        @endforeach
        <p x-show="cariSiswa.trim() && !Array.from($refs.daftarSiswa.querySelectorAll('[data-cari]')).some(item => item.dataset.cari.toLowerCase().includes(cariSiswa.trim().toLowerCase()))"
            style="display: none;" role="status" class="rounded-lg p-3 text-sm text-slate-700">Siswa tidak ditemukan. Coba nama atau NIS lain.</p>
    </div>
</fieldset>
