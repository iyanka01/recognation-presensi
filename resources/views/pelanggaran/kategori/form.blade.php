<section id="form-kategori" aria-labelledby="judul-form-kategori" class="scroll-mt-24 rounded-2xl border border-emerald-200 bg-white p-5">
    <h2 id="judul-form-kategori" class="text-base font-bold text-slate-900">{{ $edit ? 'Edit Kategori' : 'Tambah Kategori' }}</h2>
    <form method="POST" action="{{ $edit ? route('pelanggaran.master.update', ['kategori', $edit->id]) : route('pelanggaran.master.store', 'kategori') }}"
        class="mt-4 flex flex-wrap items-end gap-3">
        @csrf
        @if($edit) @method('PUT') @endif
        <div class="w-full max-w-md">
            <label for="nama-kategori" class="mb-1.5 block text-sm font-semibold text-slate-800">Nama kategori</label>
            <input id="nama-kategori" name="nama" type="text" value="{{ old('nama', $edit->nama ?? '') }}"
                maxlength="150" required autofocus @error('nama') aria-invalid="true" @enderror
                class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        </div>
        <button class="min-h-11 rounded-xl bg-emerald-800 px-4 text-sm font-bold text-white hover:bg-emerald-900">{{ $edit ? 'Simpan Perubahan' : 'Simpan Kategori' }}</button>
        <a href="{{ $url }}" class="inline-flex min-h-11 items-center px-2 text-sm font-semibold text-slate-700">Batal</a>
    </form>
</section>
