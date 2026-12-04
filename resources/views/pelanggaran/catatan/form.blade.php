<form id="form-pelanggaran" method="POST" enctype="multipart/form-data"
    action="{{ $edit ? route('pelanggaran.catatan.update', [$modul, $edit->id]) : route('pelanggaran.catatan.store', $modul) }}"
    class="scroll-mt-24 space-y-4 rounded-2xl border border-emerald-200 bg-white p-5">
    @csrf
    @if($edit) @method('PUT') @endif
    <h2 class="font-bold text-emerald-950">{{ $edit ? 'Edit' : 'Tambah' }} {{ $judul }}</h2>
    <div class="grid gap-4 md:grid-cols-3">
        @if($edit)
            <p class="text-sm"><strong>{{ $edit->nama_siswa }}</strong><br>{{ $edit->nama_kelas }}</p>
        @else
            <label class="grid gap-1 text-sm font-medium">Siswa
                <select name="siswa_id" required class="min-w-0 rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Pilih siswa</option>
                    @foreach($siswa as $item)
                        <option value="{{ $item->id }}" @selected(old('siswa_id', $filter['siswa_id'] ?? null) === $item->id)>
                            {{ $item->nama_lengkap }} · {{ $item->nis }} · {{ $kelasById->get($item->kelas_id)?->nama_rombel }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endif
        @if($modul === 'siswa')
            <label class="grid gap-1 text-sm font-medium">Bentuk Pelanggaran
                <select name="bentuk_id" required class="min-w-0 rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Pilih bentuk pelanggaran</option>
                    @foreach($bentuk as $item)
                        <option value="{{ $item->id }}" @selected((int) old('bentuk_id', $edit->bentuk_id ?? 0) === (int) $item->id)>
                            {{ $item->nama }} ({{ $item->bobot }} poin)
                        </option>
                    @endforeach
                </select>
                @if($edit)
                    <span class="text-xs text-slate-600">Bobot tercatat {{ $edit->bobot }} poin. Memilih bentuk lain memakai bobot bentuk tersebut.</span>
                @endif
            </label>
        @else
            <label class="grid gap-1 text-sm font-medium">{{ $edit ? 'Ganti surat sanksi' : 'Surat sanksi' }}
                <input type="file" name="surat" accept="application/pdf,.pdf" aria-describedby="format-surat-sanksi" @required(!$edit)
                    class="min-w-0 rounded-lg border border-slate-300 px-3 py-2">
                <span id="format-surat-sanksi" class="text-xs text-slate-600">PDF, maksimal 5 MB.</span>
            </label>
        @endif
        <label class="grid gap-1 text-sm font-medium">Tanggal
            <input type="date" name="tanggal" required value="{{ old('tanggal', $edit->tanggal ?? today()->toDateString()) }}"
                class="min-w-0 rounded-lg border border-slate-300 px-3 py-2">
        </label>
    </div>
    <button class="rounded-lg min-h-11 bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900">Simpan</button>
    <a href="{{ route('pelanggaran.catatan', ['modul' => $modul] + $filterAktif) }}" class="ml-2 text-sm font-semibold text-emerald-800">Batal</a>
</form>
