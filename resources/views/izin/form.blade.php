<div x-data="{ open: @js(old('tanggal_mulai') !== null) }" @buka-form-izin-admin.window="open = true"
    @keydown.escape.window="open = false" x-show="open" style="display: none" class="fixed inset-0 z-[100] overflow-y-auto">
    <div class="relative flex min-h-full items-center justify-center px-4 py-8">
        <div class="fixed inset-0 bg-slate-950/60" @click="open = false" aria-hidden="true"></div>
        <section role="dialog" aria-modal="true" aria-labelledby="judul-form-izin" class="relative w-full max-w-lg rounded-2xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 id="judul-form-izin" class="font-bold text-slate-900">Catat Izin {{ $labelTipe }}</h2>
                <button type="button" @click="open = false" class="grid h-10 w-10 place-items-center rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Tutup formulir">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>
            <form action="{{ route('izin.store', $parameterTipe) }}" method="POST" class="space-y-4 p-5">
                @csrf
                <label class="grid gap-1.5 text-sm font-semibold text-slate-800">
                    {{ $labelTipe ?? 'Siswa atau pegawai' }}
                    <select name="user_id" required class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                        <option value="">Pilih {{ $labelTipe ? strtolower($labelTipe) : 'pengguna' }}</option>
                        @if($siswas->isNotEmpty())
                            <optgroup label="Siswa">
                                @foreach($siswas as $siswa)
                                    <option value="siswa|{{ $siswa->id }}" @selected(old('user_id') === 'siswa|'.$siswa->id)>{{ $siswa->nama_lengkap }} · {{ $siswa->kelas?->nama_rombel ?? '—' }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if($gurus->isNotEmpty())
                            <optgroup label="Pegawai">
                                @foreach($gurus as $guru)
                                    <option value="guru|{{ $guru->id }}" @selected(old('user_id') === 'guru|'.$guru->id)>{{ $guru->nama_lengkap }} · {{ $guru->nip ?? '—' }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </label>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="grid min-w-0 gap-1.5 text-sm font-semibold text-slate-800">Dari tanggal
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $tanggal) }}" required class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                    </label>
                    <label class="grid min-w-0 gap-1.5 text-sm font-semibold text-slate-800">Sampai tanggal
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $tanggal) }}" required class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                    </label>
                </div>
                <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Kategori
                    <select name="status" required class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
                        @foreach(['Izin', 'Sakit', 'Alpa', 'Dinas Luar', 'Cuti', 'Dispensasi'] as $kategori)
                            <option value="{{ $kategori }}" @selected(old('status', 'Izin') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Keterangan
                    <textarea name="keterangan" maxlength="255" rows="3" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('keterangan') }}</textarea>
                </label>
                <div class="flex flex-wrap justify-end gap-2">
                    <button type="button" @click="open = false" class="min-h-11 rounded-xl px-4 text-sm font-semibold text-slate-700 hover:bg-slate-100">Batal</button>
                    <button class="min-h-11 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Simpan Catatan</button>
                </div>
            </form>
        </section>
    </div>
</div>
