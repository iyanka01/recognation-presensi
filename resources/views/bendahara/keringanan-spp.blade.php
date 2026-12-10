@extends('bendahara.layout')
@section('title', 'Beasiswa & Potongan SPP')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman">
    <div><h1>Beasiswa &amp; Potongan SPP</h1><p>Tetapkan keringanan sebelum tagihan SPP bulan tersebut diterbitkan.</p></div>
    @if($unit)
        <a class="tombol-panel" href="{{ route('bendahara.spp', ['departemen_id' => $unit->id, 'bulan' => $bulan]) }}">Buka SPP Bulanan</a>
    @endif
</header>
@if($unit)
    <form method="GET" action="{{ route('bendahara.keringanan') }}" class="form-panel spp-kartu filter-panel">
        <div>
            <label for="instansi">Instansi</label>
            <select id="instansi" name="departemen_id">
                @foreach($instansi as $item)
                    <option value="{{ $item->id }}" @selected($unit->is($item))>{{ $item->nama_departemen }}</option>
                @endforeach
            </select>
        </div>
        <div><label for="bulan">Bulan SPP</label><input id="bulan" name="bulan" type="month" value="{{ $bulan }}" required></div>
        <button type="submit" class="sekunder">Tampilkan</button>
    </form>

    <div class="spp-grid">
        <section class="spp-kartu">
            <h2>Tetapkan keringanan</h2>
            @include('bendahara.dialog-buka', ['dialog' => 'keringanan-spp-input', 'judul' => 'Tambah keringanan', 'kolom' => 'siswa_id'])
<form class="form-panel" method="POST" action="{{ route('bendahara.keringanan.store') }}">
                @csrf
                <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <label for="nis">NIS siswa</label>
                <input id="nis" name="nis" value="{{ old('nis') }}" maxlength="100" required>
                <label for="jenis-keringanan">Jenis keringanan</label>
                <select id="jenis-keringanan" name="jenis">
                    <option value="potongan" @selected(old('jenis') === 'potongan')>Potongan nominal</option>
                    <option value="bebas" @selected(old('jenis') === 'bebas')>Pembebasan penuh</option>
                </select>
                <label for="potongan">Nominal potongan (Rp)</label>
                <input id="potongan" name="potongan" type="number" min="1" max="1000000000" step="1" value="{{ old('potongan') }}" aria-describedby="petunjuk-potongan">
                <small id="petunjuk-potongan">Kosongkan jika memilih pembebasan penuh.</small>
                <label for="alasan">Alasan atau nama program beasiswa</label>
                <textarea id="alasan" name="alasan" maxlength="250" rows="2" required>{{ old('alasan') }}</textarea>
                <label class="spp-konfirmasi"><input type="checkbox" name="kirim_whatsapp" value="1" @checked(old('kirim_whatsapp'))> Kirim pemberitahuan beasiswa atau potongan lewat WhatsApp</label>
                <button type="submit">Simpan keringanan</button>
            </form>
</dialog>
        </section>

        <section class="spp-kartu spp-tabel" aria-label="Daftar keringanan bulan terpilih">
            <h2>Keringanan · {{ \Carbon\Carbon::parse($bulan.'-01')->locale('id')->isoFormat('MMMM YYYY') }}</h2>
            <table>
                <thead><tr><th scope="col">No.</th><th>Siswa</th><th>Keringanan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($daftar as $item)
                        <tr><td>{{ ($daftar instanceof \Illuminate\Contracts\Pagination\Paginator ? $daftar->firstItem() : 1) + $loop->index }}</td>
                            <td>{{ $item->siswa->nama_lengkap }}<br><small>NIS {{ $item->siswa->nis }}</small></td>
                            <td>{{ $item->bebas ? 'Dibebaskan penuh' : 'Rp'.number_format($item->potongan, 0, ',', '.') }}<br><small>{{ $item->alasan }}</small></td>
                            <td>
                                <form method="POST" action="{{ route('bendahara.keringanan.destroy', $item->id) }}">
                                    @csrf @method('DELETE')
                                    <button class="sekunder" type="submit">Batalkan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada keringanan pada bulan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @include('bendahara.paginasi', ['halaman' => $daftar])
        </section>
    </div>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
@endsection
