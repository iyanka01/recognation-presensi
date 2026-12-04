<form method="GET" action="{{ route('guru.pelanggaran.index') }}" class="space-y-2 rounded-2xl border border-emerald-100 bg-white p-4">
    <label for="kelas-pelanggaran" class="block text-sm font-bold text-emerald-950">Kelas</label>
    <div class="flex flex-wrap gap-2">
        <select id="kelas-pelanggaran" name="kelas_id" class="min-h-11 min-w-0 flex-1 rounded-xl border border-slate-300 px-3 text-sm">
            @foreach($kelas as $item)
                <option value="{{ $item->id }}" @selected($kelasDipilih === $item->id)>{{ $item->nama_rombel }}</option>
            @endforeach
        </select>
        <button class="min-h-11 rounded-xl border border-emerald-200 px-3 text-sm font-bold text-emerald-800 hover:bg-emerald-50">Tampilkan Siswa</button>
    </div>
</form>

@if($siswa->isEmpty() || $bentuk->isEmpty())
    <p class="rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-900">
        {{ $siswa->isEmpty() ? 'Belum ada siswa di kelas ini.' : 'Bentuk pelanggaran belum tersedia. Data ini dikelola oleh Admin Pusat.' }}
    </p>
@else
    <form method="POST" action="{{ route('guru.pelanggaran.store') }}"
        x-data="{ cariSiswa: '' }" class="space-y-4 rounded-2xl border border-emerald-100 bg-white p-4">
        @csrf
        @include('guru.pelanggaran.pilih-siswa')
        <label class="grid gap-1.5 text-sm font-bold text-emerald-950">
            Bentuk pelanggaran
            <select name="bentuk_id" required class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm font-medium">
                <option value="">Pilih bentuk pelanggaran</option>
                @foreach($bentuk as $kategori => $daftar)
                    <optgroup label="{{ $kategori }}">
                        @foreach($daftar as $item)
                            <option value="{{ $item->id }}" @selected((int) old('bentuk_id') === $item->id)>{{ $item->nama }} ({{ $item->bobot }} poin)</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </label>
        <label class="grid gap-1.5 text-sm font-bold text-emerald-950">
            Tanggal kejadian
            <input type="date" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" max="{{ today()->toDateString() }}"
                required class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm font-medium">
        </label>
        <button type="submit" class="min-h-11 w-full rounded-xl bg-emerald-800 px-4 text-sm font-bold text-white hover:bg-emerald-900">Simpan Pelanggaran</button>
    </form>
@endif
