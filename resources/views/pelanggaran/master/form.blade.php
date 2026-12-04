<section id="form-bentuk" aria-labelledby="judul-form-bentuk" class="scroll-mt-24 rounded-2xl border border-emerald-200 bg-white p-5">
    <h2 id="judul-form-bentuk" class="font-bold text-slate-900">{{ $edit ? 'Edit Bentuk Pelanggaran' : 'Tambah Bentuk Pelanggaran' }}</h2>
    <form method="POST"
        action="{{ $edit ? route('pelanggaran.master.update', ['bentuk', $edit->id]) : route('pelanggaran.master.store', 'bentuk') }}"
        class="mt-4 space-y-4">
        @csrf
        @if($edit) @method('PUT') @endif
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[2fr_1.5fr_1fr]">
            <label for="nama-bentuk" class="grid content-start gap-1.5 text-sm font-semibold text-slate-800">Nama bentuk pelanggaran
                <input id="nama-bentuk" name="nama" value="{{ old('nama', $edit->nama ?? '') }}" maxlength="150" required autofocus
                    class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
            </label>
            <label for="kategori-bentuk" class="grid content-start gap-1.5 text-sm font-semibold text-slate-800">Kategori pelanggaran
                <select id="kategori-bentuk" name="kategori_id" required class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="">Pilih kategori</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}" @selected((int) old('kategori_id', $edit->kategori_id ?? request('kategori_id')) === (int) $item->id)>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </label>
            <label for="bobot-bentuk" class="grid content-start gap-1.5 text-sm font-semibold text-slate-800">Bobot (poin)
                <input id="bobot-bentuk" type="number" name="bobot" min="0" max="65535" value="{{ old('bobot', $edit->bobot ?? '') }}"
                    required class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
            </label>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button class="min-h-11 rounded-xl bg-emerald-800 px-4 text-sm font-bold text-white hover:bg-emerald-900">{{ $edit ? 'Simpan Perubahan' : 'Simpan Bentuk' }}</button>
            <a href="{{ route('pelanggaran.master', ['modul' => 'bentuk', 'kategori_id' => request('kategori_id')]) }}"
                class="inline-flex min-h-11 items-center px-2 text-sm font-semibold text-slate-700">Batal</a>
        </div>
    </form>
</section>
