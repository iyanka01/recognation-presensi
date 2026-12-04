<section aria-labelledby="judul-template" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
    <h2 id="judul-template" class="font-bold text-slate-900">Template ID Card</h2>
    @if($departemen)
        <details class="rounded-xl border border-blue-200 p-3" @if($errors->hasAny(['gambar', 'nama'])) open @endif
            x-data="{ fileBesar: false }">
            <summary class="cursor-pointer text-sm font-bold text-blue-900">Tambah Template ID Card</summary>
            <form action="{{ route('cetak-kartu.template.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf
                <input type="hidden" name="departemen_id" value="{{ $departemen->id }}">
                <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Nama template
                    <input name="nama" value="{{ old('nama') }}" required maxlength="100" class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
                </label>
                <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Gambar template
                    <input type="file" name="gambar" required accept=".jpg,.jpeg,.png,.webp" aria-describedby="batas-template"
                        @change="fileBesar = ($event.target.files[0]?.size || 0) > 2097152"
                        class="w-full rounded-xl border border-slate-300 p-2 text-sm">
                </label>
                <p id="batas-template" class="text-xs text-slate-600">JPG, PNG, atau WebP. Maksimal 2 MB dan 3.000 × 4.500 piksel. Gunakan gambar potret dengan rasio 54:86.</p>
                <p x-show="fileBesar" style="display: none" role="alert" class="text-sm font-semibold text-rose-800">File melebihi 2 MB. Pilih gambar yang lebih kecil.</p>
                <button type="submit" :disabled="fileBesar" class="min-h-11 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900 disabled:opacity-50">Simpan Template</button>
            </form>
        </details>
        <ul class="space-y-2">
            @forelse($templates as $template)
                <li class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 p-3 text-sm">
                    <span class="font-semibold text-slate-900">{{ $template->nama }}</span>
                    <a href="{{ route('cetak-kartu.template.preview', $template->id) }}" target="_blank" rel="noopener" class="font-semibold text-blue-800 hover:underline">Pratinjau</a>
                </li>
            @empty
                <li class="text-sm text-slate-600">Belum ada template untuk departemen ini.</li>
            @endforelse
        </ul>
    @else
        <p class="text-sm text-slate-600">Pilih departemen untuk menambah template atau melihat tema yang tersedia.</p>
    @endif
</section>
