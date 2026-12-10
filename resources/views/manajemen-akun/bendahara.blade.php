<section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5" aria-labelledby="judul-akun-bendahara">
    <h2 id="judul-akun-bendahara" class="text-lg font-extrabold">Akun Bendahara</h2>
    <details class="rounded-xl border border-slate-200 p-4" @if($bendaharas->isEmpty() || $errors->hasAny(['guru_id', 'cakupan', 'departemen_ids', 'departemen_ids.*'])) open @endif>
        <summary class="cursor-pointer font-bold">Tambah Akun Bendahara</summary>
        <form action="{{ route('manajemen-akun.bendahara.store') }}" method="POST" class="mt-4 space-y-3">
            @csrf
            <label class="grid gap-1 text-sm font-semibold">
                Guru atau staf aktif
                <select name="guru_id" class="rounded-lg border border-slate-300 p-2" required>
                    <option value="">Pilih petugas</option>
                    @foreach($petugasTersedia as $petugas)
                        <option value="{{ $petugas->id }}" @selected(old('guru_id') === $petugas->id)>
                            {{ $petugas->nama_lengkap }} · {{ $petugas->jabatan }} · {{ $petugas->nip }} · {{ $petugas->username }}
                        </option>
                    @endforeach
                </select>
            </label>
            @include('manajemen-akun.cakupan-bendahara', ['pilihanCakupan' => old('cakupan', 'semua'), 'instansiTerpilih' => (array) old('departemen_ids', [])])
            <button type="submit" class="aksi-akun-bendahara">Tetapkan Bendahara</button>
        </form>
    </details>

    @forelse($bendaharas as $akunBendahara)
        <details class="rounded-xl border border-slate-200 p-4">
            <summary class="cursor-pointer text-sm font-semibold">
                {{ $akunBendahara->guru?->nama_lengkap ?? 'Petugas sudah dihapus' }} · {{ $akunBendahara->username }}
                · {{ $akunBendahara->aktif && $akunBendahara->guru?->status === 'Aktif' ? ($akunBendahara->password ? 'Aktif' : 'Menunggu aktivasi') : 'Nonaktif' }}
                · {{ $akunBendahara->semua_instansi ? 'Semua Instansi' : ($akunBendahara->departemens->pluck('nama_departemen')->join(', ') ?: 'Belum ada instansi') }}
            </summary>
            <form action="{{ route('manajemen-akun.bendahara.update', $akunBendahara) }}" method="POST" class="mt-4 space-y-3">
                @csrf @method('PUT')
                @include('manajemen-akun.cakupan-bendahara', [
                    'pilihanCakupan' => $akunBendahara->semua_instansi ? 'semua' : 'terpilih',
                    'instansiTerpilih' => $akunBendahara->departemens->modelKeys(),
                ])
                <label class="grid gap-1 text-sm font-semibold">
                    Status akun
                    <select name="aktif" class="rounded-lg border border-slate-300 p-2">
                        <option value="1" @selected($akunBendahara->aktif)>Aktif</option>
                        <option value="0" @selected(!$akunBendahara->aktif)>Nonaktif</option>
                    </select>
                </label>
                <label class="block text-sm"><input type="checkbox" name="reset_kredensial" value="1"> Wajibkan aktivasi ulang menggunakan akun Guru</label>
                <button type="submit" class="aksi-akun-bendahara">Simpan Akses</button>
            </form>
        </details>
    @empty
        <p class="text-sm text-slate-600">Belum ada akun Bendahara.</p>
    @endforelse
</section>
