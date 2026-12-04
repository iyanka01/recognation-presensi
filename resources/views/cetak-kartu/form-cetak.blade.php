<section class="rounded-2xl border border-slate-200 bg-white p-5" aria-labelledby="judul-form-cetak">
    <h2 id="judul-form-cetak" class="font-bold text-slate-900">Pilihan cetak</h2>
    <form action="{{ route('cetak-kartu.print') }}" method="POST" target="_blank" x-data="cetakKartu"
        data-siswa-url="{{ route('cetak-kartu.getSiswa', ['kelas_id' => 'KELAS_ID', 'departemen_id' => $departemen?->id]) }}"
        class="mt-4 space-y-4">
        @csrf
        @if($departemen) <input type="hidden" name="departemen_id" value="{{ $departemen->id }}"> @endif

        <div class="grid gap-3 sm:grid-cols-2">
            <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Pemilik kartu
                <select name="type" x-model="tipe" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru / Pegawai</option>
                </select>
            </label>
            <label x-show="tipe === 'siswa'" class="grid gap-1.5 text-sm font-semibold text-slate-800">Mode cetak
                <select name="filter" x-model="modeSiswa" :disabled="tipe !== 'siswa'" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="kelas">Per kelas</option>
                    <option value="individu">Per individu</option>
                </select>
            </label>
            <label x-show="tipe === 'guru'" style="display: none" class="grid gap-1.5 text-sm font-semibold text-slate-800">Mode cetak
                <select name="filter" x-model="modeGuru" disabled :disabled="tipe !== 'guru'" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="semua">Semua guru / pegawai</option>
                    <option value="individu">Per individu</option>
                </select>
            </label>
        </div>

        <label x-show="tipe === 'siswa'" class="grid gap-1.5 text-sm font-semibold text-slate-800">Kelas
            <select name="kelas_id" x-model="kelas" @change="muatSiswa()" :disabled="tipe !== 'siswa'" :required="tipe === 'siswa'"
                class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                <option value="">Pilih kelas</option>
                @foreach($kelasList as $item)
                    <option value="{{ $item->id }}">{{ $item->tingkat }} {{ $item->nama_rombel }}</option>
                @endforeach
            </select>
        </label>

        <div x-show="tipe === 'siswa' && modeSiswa === 'individu'" style="display: none">
            <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Siswa
                <select name="siswa_id" x-model="pilihanSiswa" disabled :disabled="tipe !== 'siswa' || modeSiswa !== 'individu' || memuat || !siswa.length"
                    :required="tipe === 'siswa' && modeSiswa === 'individu'" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="">Pilih siswa</option>
                    <template x-for="item in siswa" :key="item.id">
                        <option :value="item.id" x-text="item.nama_lengkap"></option>
                    </template>
                </select>
            </label>
            <p x-show="memuat" class="mt-1 text-xs text-blue-800" role="status">Memuat siswa…</p>
            <p x-show="pesanSiswa" x-text="pesanSiswa" class="mt-1 text-xs text-slate-600" role="status"></p>
            <button type="button" x-show="gagal" @click="muatSiswa()" class="mt-1 text-xs font-bold text-blue-800">Coba lagi</button>
        </div>

        <label x-show="tipe === 'guru' && modeGuru === 'individu'" style="display: none" class="grid gap-1.5 text-sm font-semibold text-slate-800">Guru / Pegawai
            <select name="guru_id" disabled :disabled="tipe !== 'guru' || modeGuru !== 'individu'"
                :required="tipe === 'guru' && modeGuru === 'individu'" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                <option value="">Pilih guru / pegawai</option>
                @foreach($guruList as $item)
                    <option value="{{ $item->id }}">{{ $item->nama_lengkap }}</option>
                @endforeach
            </select>
        </label>

        <label class="grid gap-1.5 text-sm font-semibold text-slate-800">Tema kartu
            <select name="template_id" x-model="tema" class="min-h-11 w-full rounded-xl border border-slate-300 px-3 text-sm">
                <option value="">Tema standar</option>
                @foreach($templates as $template)
                    <option value="{{ $template->id }}" data-preview="{{ route('cetak-kartu.template.preview', $template->id) }}">{{ $template->nama }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" :disabled="tipe === 'siswa' && modeSiswa === 'individu' && !pilihanSiswa"
                class="min-h-11 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900 disabled:opacity-50">Pratinjau &amp; Cetak</button>
            <a x-show="tema" :href="tema ? $el.closest('form').querySelector('[name=template_id]').selectedOptions[0]?.dataset.preview : '#'"
                style="display: none" target="_blank" rel="noopener" class="text-sm font-bold text-blue-800 hover:underline">Pratinjau tema</a>
        </div>
    </form>
</section>
