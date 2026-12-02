@extends('ponpes.layouts.app')
@section('title', 'Kelas & Santri')
@section('content')
    <header class="module-heading module-emerald">
        <span class="module-heading-icon" aria-hidden="true"><i class="ti ti-users"></i></span>
        <div>
            <h1>Kelas &amp; Santri</h1>
            <p>Pilih kelas tujuan, lalu tambahkan siswa dari departemen dan kelas sekolahnya.</p>
        </div>
    </header>
    @php($kelasAktif = $kelasPonpes->firstWhere('id', $pondok))
    @if ($kelasPonpes->isEmpty())
        <p class="notice">Buat kelas di <a href="{{ route('ponpes.kelas.data') }}">Data Kelas Ponpes</a> untuk mulai menambahkan santri.</p>
    @endif
    <div class="roster-overview">
        <div class="card"><span>Kelas Ponpes</span><strong>{{ $kelasPonpes->count() }}</strong></div>
        <div class="card"><span>Anggota kelas terpilih</span><strong>{{ $jumlahAnggota }}</strong></div>
        <div class="card"><span>Siswa tersedia di kelas asal</span><strong>{{ $kelas ? $siswa->count() : '—' }}</strong></div>
    </div>
    <div class="academic-layout roster-layout">
        <section class="card module-panel">
            <header class="module-panel-heading">
                <h2>Siswa Sekolah</h2>
                @if ($kelas)<span class="module-count">{{ $siswa->count() }} tersedia</span>@endif
            </header>
            <form class="fields module-filters" method="GET" action="{{ route('ponpes.kelas.index') }}">
                <input type="hidden" name="pondok" value="{{ $pondok }}">
                <label>Departemen
                    <select name="departemen" onchange="this.form.elements.kelas.value = ''; this.form.requestSubmit()">
                        <option value="">Pilih departemen</option>
                        @foreach ($departemens as $item)
                            <option value="{{ $item->id }}" @selected($departemen === $item->id)>{{ $item->nama_departemen }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Kelas sekolah
                    <select name="kelas" onchange="this.form.requestSubmit()">
                        <option value="">Pilih kelas sekolah</option>
                        @foreach ($kelasSekolah as $item)
                            <option value="{{ $item->id }}" @selected($kelas === $item->id)>{{ $item->nama_rombel }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="secondary">Tampilkan siswa</button>
            </form>
            @if ($kelasAktif && $siswa->isNotEmpty())
                <form id="pilih-siswa" method="POST" action="{{ route('ponpes.kelas.anggota.bulk', $pondok) }}">
                    @csrf
                    <div class="module-list-row bulk-student-toolbar">
                        <label hidden id="pilih-semua-siswa"><input type="checkbox"> Pilih semua</label>
                        <span id="jumlah-siswa-terpilih" role="status"></span>
                        <button type="submit">Tambahkan yang dipilih</button>
                    </div>
                    <ul class="module-list">
                        @foreach ($siswa as $item)
                            <li><label class="bulk-student-row">
                                <input type="checkbox" name="siswa_ids[]" value="{{ $item->id }}" @checked(in_array($item->id, (array) old('siswa_ids', []), true))>
                                <span><strong>{{ $item->nama_lengkap }}</strong><small>{{ $item->nis }}</small></span>
                            </label></li>
                        @endforeach
                    </ul>
                </form>
                <script>
                    (() => {
                        const form = document.getElementById('pilih-siswa');
                        const masterLabel = document.getElementById('pilih-semua-siswa');
                        const master = masterLabel.querySelector('input');
                        const siswa = Array.from(form.querySelectorAll('input[name="siswa_ids[]"]'));
                        const counter = document.getElementById('jumlah-siswa-terpilih');
                        const submit = form.querySelector('button[type="submit"]');
                        const update = () => {
                            const jumlah = siswa.filter(input => input.checked).length;
                            master.checked = jumlah === siswa.length;
                            master.indeterminate = jumlah > 0 && jumlah < siswa.length;
                            counter.textContent = `${jumlah} dipilih`;
                            submit.disabled = jumlah === 0;
                        };
                        master.addEventListener('change', () => {
                            siswa.forEach(input => input.checked = master.checked);
                            update();
                        });
                        siswa.forEach(input => input.addEventListener('change', update));
                        masterLabel.hidden = false;
                        update();
                    })();
                </script>
            @else
            <ul class="module-list">
                @forelse ($siswa as $item)
                    <li>
                        <div class="module-list-row"><strong>{{ $item->nama_lengkap }}</strong></div>
                    </li>
                @empty
                    <li class="module-empty">{{ $kelas ? 'Tidak ada siswa yang bisa ditambahkan.' : 'Pilih departemen dan kelas sekolah untuk menampilkan siswa.' }}</li>
                @endforelse
            </ul>
            @endif
        </section>
        <section class="card module-panel">
            <header class="module-panel-heading"><h2>Santri Kelas Pesantren</h2><span class="module-count">{{ $jumlahAnggota }} santri</span></header>
            <form class="fields module-filters" method="GET" action="{{ route('ponpes.kelas.index') }}">
                <input type="hidden" name="departemen" value="{{ $departemen }}">
                <input type="hidden" name="kelas" value="{{ $kelas }}">
                <label>Kelas tujuan
                    <select name="pondok" onchange="this.form.elements.cari.value = ''; this.form.requestSubmit()">
                        @if ($kelasPonpes->isEmpty())<option value="">Belum ada kelas</option>@endif
                        @foreach ($kelasPonpes as $item)
                            <option value="{{ $item->id }}" @selected($pondok == $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Cari santri <input name="cari" type="search" value="{{ $cari }}" maxlength="100" placeholder="Nama atau NIS"></label>
                <button class="secondary" @disabled($kelasPonpes->isEmpty())>Tampilkan</button>
                @if ($cari !== '')
                    <a href="{{ route('ponpes.kelas.index', array_filter(compact('pondok', 'departemen', 'kelas'))) }}">Reset</a>
                @endif
            </form>
            <div class="table"><table class="module-table roster-table">
                <thead><tr><th scope="col">Nama / NIS</th><th scope="col">Kelas asal</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                @forelse ($anggota as $item)
                    <tr>
                        <th scope="row"><div class="roster-person"><span class="roster-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($item->nama_lengkap, 0, 1)) }}</span>
                            <span>{{ $item->nama_lengkap }}<small>{{ $item->nis }}</small></span></div>
                        </th>
                        <td><strong>{{ $item->kelas?->nama_rombel ?? '—' }}</strong><small>{{ $item->kelas?->departemen?->nama_departemen }}</small></td>
                        <td><form method="POST" action="{{ route('ponpes.kelas.anggota.destroy', [$pondok, $item->id]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="module-remove" aria-label="Keluarkan {{ $item->nama_lengkap }} dari kelas">Keluarkan</button>
                        </form></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="module-empty">{{ $cari !== '' ? 'Tidak ada santri yang cocok dengan pencarian.' : 'Belum ada santri di kelas ini.' }}</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </section>
    </div>
@endsection
