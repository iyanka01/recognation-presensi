<section id="form-hari-libur" aria-labelledby="judul-form-hari-libur" class="scroll-mt-24 rounded-2xl border border-blue-200 bg-white p-5">
    <h2 id="judul-form-hari-libur" class="font-bold text-slate-900">Tambah Hari Libur</h2>
    @if($errors->any())
        <ul role="alert" class="mt-3 list-inside list-disc rounded-xl bg-rose-50 p-3 text-sm text-rose-800">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    <form action="{{ route('hari-libur.store') }}" method="POST" x-data="{ tipe: @js(old('tipe') === 'hari' ? 'hari' : 'tanggal') }" class="mt-4 space-y-4">
        @csrf
        @unless($departemenId)
            <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Berlaku untuk
                <select name="departemen_id" class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="">Semua Departemen</option>
                    @foreach($departemens as $departemen)
                        <option value="{{ $departemen->id }}" @selected(old('departemen_id') === $departemen->id)>{{ $departemen->nama_departemen }}</option>
                    @endforeach
                </select>
            </label>
        @endunless
        <div class="grid gap-3 sm:grid-cols-2">
            <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Jenis libur
                <select name="tipe" x-model="tipe" class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="tanggal" @selected(old('tipe') !== 'hari')>Tanggal tertentu</option>
                    <option value="hari" @selected(old('tipe') === 'hari')>Rutin mingguan</option>
                </select>
            </label>
            <label x-show="tipe === 'tanggal'" class="grid gap-1.5 text-sm font-semibold text-slate-800">Tanggal
                <input type="date" name="tanggal" value="{{ old('tanggal') }}" :required="tipe === 'tanggal'" :disabled="tipe !== 'tanggal'" class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
            </label>
            <label x-show="tipe === 'hari'" style="display: none" class="grid gap-1.5 text-sm font-semibold text-slate-800">Hari
                <select name="hari" :required="tipe === 'hari'" :disabled="tipe !== 'hari'" class="min-h-11 rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="">Pilih hari</option>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                        <option value="{{ $hari }}" @selected(old('hari') === $hari)>Setiap {{ $hari }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Keterangan
            <textarea name="keterangan" required maxlength="255" rows="2" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('keterangan') }}</textarea>
        </label>
        <div class="flex flex-wrap items-center gap-3">
            <button class="min-h-11 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Simpan Hari Libur</button>
            <a href="{{ route('hari-libur.index') }}" class="px-2 py-2 text-sm font-semibold text-slate-700">Batal</a>
        </div>
    </form>
</section>
